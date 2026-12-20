# Sécurité de l'affichage dans les gabarits Twig

Ce guide s'adresse aux développeurs qui écrivent ou modifient des gabarits Twig (`templates/`, `admin/templates/`) ou le PHP qui leur prépare des données. Il explique quand `|raw` est acceptable, comment GRR traite le texte saisi, et ce qu'il reste à corriger.

L'inventaire complet, fichier par fichier, est dans [inventaire-raw.md](inventaire-raw.md). Il est produit par un script : pour le mettre à jour, lancer depuis la racine du dépôt

```
php bin/inventaire_raw.php > docs/inventaire-raw.md
```

et pour un simple décompte par famille : `php bin/inventaire_raw.php --resume`.

## Le risque

Twig échappe automatiquement tout ce qu'il affiche : `{{ x }}` transforme `<` en `&lt;`, `"` en `&quot;`, etc. Le filtre `|raw` désactive cet échappement. Si la valeur contient un texte saisi par quelqu'un, celui-ci peut y glisser du HTML ou du JavaScript (`<img src=x onerror=...>`), qui s'exécutera dans le navigateur de chaque personne qui affiche la page, y compris un administrateur : c'est une faille XSS.

## Comment GRR traite le texte saisi

GRR **encode le texte au moment de la saisie**, pas à l'affichage :

- `SecuChaine::GetFormVarSecure($nom, 'string')` passe la valeur dans `SecuChaine::CleanInput()`, qui applique `htmlspecialchars()` ;
- la base contient donc du texte déjà encodé (`O&#039;Brien`, `&lt;b&gt;`) ;
- les gabarits l'affichent avec `|raw`, sinon Twig l'encoderait une seconde fois et l'utilisateur verrait `&amp;#039;`.

Conséquence : ces `|raw` ne sont sûrs **que si tous les chemins qui écrivent la donnée l'encodent**. Un seul chemin qui écrit du texte brut (import, synchronisation LDAP/CAS/SAML, API, module, script) suffit à créer une faille, car l'affichage fait confiance à la base. Les chemins à surveiller en priorité :

| Chemin d'écriture | Encodage à vérifier |
|---|---|
| Formulaires (`GetFormVarSecure` type `string`) | encodé |
| API (`src/Devome/Grr/Api/EntryService.php`) | encodé (`CleanInput` sur la description) |
| Création ou mise à jour d'un utilisateur LDAP, CAS, SAML, IMAP (`include/session.inc.php`) | **texte brut** : nom, prénom et email venant de l'annuaire |
| Import CSV (`include/import.class.php`) | à vérifier champ par champ |
| Modules (`personnalisation/modules/`) | à vérifier module par module |

Pour réafficher dans un champ de formulaire une valeur enregistrée encodée, utiliser `SecuChaine::DecodeInput()` : le champ est ensuite échappé normalement par Twig.

## Règles pour le code nouveau

1. **Pas de `|raw` par défaut.** Laisser Twig échapper. Pour garder les retours à la ligne d'un texte : `{{ texte|nl2br }}` (Twig échappe d'abord, puis ajoute les `<br>`).
2. **Texte encodé à la saisie** (description, nom, commentaire) : `|raw` reste toléré tant que la convention ci-dessus n'a pas été remplacée, mais tout nouveau chemin d'écriture doit encoder avec `SecuChaine::CleanInput()`.
3. **HTML construit en PHP** (cellule de planning, liste d'options, lien) : chaque valeur insérée dans le HTML passe par `htmlspecialchars()` au moment où le PHP le construit. Mieux encore : passer les données au gabarit et y écrire le HTML, échappé par Twig.
4. **HTML saisi volontairement** (éditeur Summernote, message d'accueil, CGU, description de ressource, mail enregistré, flux extérieur) : jamais `|raw`, toujours `{{ valeur|html_sur }}`. Dans une balise `<title>` ou un attribut (`alt`, `title`), utiliser `{{ valeur|html_texte }}`, qui garde le texte seul. Voir [Le filtre html_sur](#le-filtre-html_sur).
5. **Dans un bloc `<script>`** : toujours `{{ valeur|json_encode|raw }}`, **sans guillemets autour**. `json_encode` produit une chaîne JavaScript valide et neutralise `</script>`. Jamais `"{{ valeur|raw }}"` : un guillemet ou un retour à la ligne dans la valeur sort de la chaîne.

   ```twig
   {# à éviter #}
   toastr.warning("{{ d.message|raw }}")
   {# correct #}
   toastr.warning({{ d.message|json_encode|raw }})
   ```

   Attention : `json_encode` empêche seulement de sortir de la chaîne JavaScript. Les notifications `toastr` affichent leur message **comme du HTML** : une valeur saisie insérée dans un message (nom, adresse, saisie refusée) doit être échappée avec `htmlspecialchars()` dans le PHP qui construit le message.

   Pour du code JavaScript construit en PHP, encoder chaque valeur avec `json_encode($valeur, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)`.

6. **Dans un attribut** (`title="..."`, `href="..."`) : laisser Twig échapper (`{{ x }}` ou `{{ x|e('html_attr') }}`). Pour un lien, vérifier aussi que l'adresse commence par `http://`, `https://` ou `/`, jamais `javascript:`.
7. **Traductions** (`trad.xxx|raw`, `'xxx'|trans|raw`) : acceptées, le contenu vient des fichiers `translations/`. Si on y insère une valeur avec `replace`, échapper cette valeur : `trad.x|replace({'%nom%': d.nom|e})|raw`.

## Le filtre html_sur

Les filtres `html_sur` et `html_texte` s'appuient sur `symfony/html-sanitizer`, configuré dans `src/Devome/Grr/Securite/HtmlSur.php`. Ils sont disponibles dans les trois environnements Twig : Symfony (`src/Devome/Grr/Twig/HtmlSurExtension.php`), l'administration et le démarrage legacy (`include/twiggrr.class.php`).

| Filtre | Résultat | Usage |
|---|---|---|
| `\|html_sur` | HTML nettoyé, affiché tel quel | contenu d'une page |
| `\|html_texte` | texte seul, sans balise, échappé par Twig | `<title>`, attribut `alt` ou `title` |

En PHP : `\Devome\Grr\Securite\HtmlSur::nettoyer($html)` et `HtmlSur::texte($html)`.

**Gardé** : titres, paragraphes, `div`, `span`, gras, italique, souligné, barré, `font` (couleur, police, taille), listes, tableaux (`colspan`, `rowspan`, alignement), citations, `pre`, `code`, liens `http`, `https`, `mailto`, `tel` et relatifs (avec `rel="noopener noreferrer"` ajouté), images `http`, `https`, `data:` (images intégrées par Summernote) et relatives, attributs `class`, `title`, `style`.

**Retiré** : `<script>`, `<style>`, `<iframe>`, `<object>`, `<embed>`, `<form>` et leur contenu, `svg`, tous les attributs `on*`, les liens `javascript:`. Dans `style`, seules les propriétés de mise en forme sont gardées (couleur, police, alignement, marges, bordures, tailles) ; `url()`, `expression()`, `position`, `z-index` sont retirés (`src/Devome/Grr/Securite/StyleSur.php`).

**Conséquences visibles** : une vidéo ou une carte intégrée par `<iframe>` dans une page (CGU, page d'information) n'est plus affichée ; une mise en page qui reposait sur `position` est aplatie. Pour autoriser une balise ou une propriété, l'ajouter dans `HtmlSur` ou `StyleSur`, en vérifiant qu'elle ne permet ni d'exécuter du code ni de recouvrir la page.

Le nettoyage se fait à l'affichage : les valeurs déjà enregistrées en base sont protégées sans migration. Un même texte affiché plusieurs fois dans une page n'est nettoyé qu'une fois (cache de la requête).

Sorties passées en `|html_sur` : nom de l'établissement (`settings.company`), message d'accueil, titre et message de la page de connexion, commentaire de ressource (fiche et planning mensuel), pages d'information et CGU (`d.CtnPage`), mails enregistrés (`admin_view_emails`), actualités du tableau de bord. Le nom de l'établissement est en `|html_texte` dans les balises `<title>` et l'attribut `alt` du logo.

## Familles de l'inventaire

Le script classe chaque `|raw` dans une famille, d'après son expression et son contexte (HTML, attribut ou JavaScript). Le classement se fait par règles : une sortie mal classée se corrige en ajustant les règles en tête de `bin/inventaire_raw.php`.

| Famille | Signification | Action |
|---|---|---|
| `JS` | valeur dans du JavaScript, sans `json_encode` | corriger : `\|json_encode\|raw` sans guillemets |
| `EXT` | HTML reçu d'un serveur extérieur | nettoyer avec `\|html_sur` |
| `TEXTE` | texte saisi par un utilisateur, encodé à la saisie | vérifier les chemins d'écriture ; à terme, encoder à l'affichage |
| `RICHE` | HTML saisi volontairement encore en `\|raw` | passer en `\|html_sur` |
| `MODULE` | HTML produit par un module installé | de confiance comme le module (c'est du code) |
| `MSG` | message construit par le code (erreur, confirmation) | vérifier que les valeurs insérées sont échappées |
| `CODE` | HTML, CSS ou URL construit par le code | vérifier le PHP qui le construit |
| `TRAD` | traduction | sûr |
| `JSON` | JavaScript avec `json_encode` | sûr |

## Points relevés lors de l'inventaire

- **Actualités du tableau de bord (corrigé)** (`admin/templates/tdb/actualites.twig`) : le HTML lu sur `grr.devome.com` (`AdminTableauBord::donneesActualites()`) était affiché tel quel dans l'administration de chaque installation ; il passe maintenant par `|html_sur`.
- **Noms des utilisateurs externes** (famille `TEXTE`) : `affiche_nom_prenom_email()` renvoie le nom et le prénom lus en base sans échappement, et ils sont affichés en `|raw` (vue de réservation, plannings). Pour un compte LDAP, CAS ou SAML, ces valeurs viennent de l'annuaire en texte brut.
- **Famille `JS` (corrigée)** : les messages d'enregistrement (`d.enregistrement`, `d.msgToast`, `result[1]` dans `admin/templates/layout.twig`) et le bénéficiaire du formulaire de réservation étaient insérés entre guillemets dans du JavaScript ; ils passent maintenant par `|json_encode|raw`. La liste des ressources par domaine du formulaire de réservation (`complementJSchangeRooms`, construite dans `ReservationEditController`) encode ses valeurs avec `json_encode()`.

## Plan de correction

1. ~~Famille `JS` : passer à `|json_encode|raw` sans guillemets (20 sorties).~~ Fait.
2. ~~Ajouter `symfony/html-sanitizer` et un filtre Twig `|html_sur` (liste blanche adaptée à Summernote), puis l'appliquer aux familles `EXT` et `RICHE`.~~ Fait.
3. Famille `TEXTE` : encoder les noms venant des annuaires externes et vérifier l'import CSV ; à terme, cesser d'encoder à la saisie et laisser Twig échapper à l'affichage (migration des données existantes avec `DecodeInput`).
4. Familles `MSG` et `CODE` : relire le PHP qui construit chaque valeur, au fil des modifications.
5. Ensuite seulement : politique CSP `script-src` en défense supplémentaire, une fois les scripts écrits dans les pages réduits.
