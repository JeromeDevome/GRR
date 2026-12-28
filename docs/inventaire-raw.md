# Inventaire des sorties Twig non échappées (|raw)

Fichier généré par `php bin/inventaire_raw.php > docs/inventaire-raw.md` : ne pas le modifier à la main.
Règles et marche à suivre : [securite-affichage-twig.md](securite-affichage-twig.md).

Total : **268** sorties.

| Famille | Nombre | Signification |
|---|---|---|
| `JS` | 0 | JavaScript sans json_encode : à corriger (\|json_encode\|raw ou \|e('js')) |
| `EXT` | 0 | HTML venant d'un serveur extérieur : à nettoyer (\|html_sur) |
| `TEXTE` | 35 | Texte saisi par un utilisateur, encodé à la saisie : sûr seulement si TOUS les chemins d'écriture encodent |
| `RICHE` | 0 | HTML saisi volontairement (éditeur, administrateur) encore en \|raw : à passer en \|html_sur |
| `MODULE` | 6 | HTML produit par un module installé : le module est du code, il est de confiance comme lui |
| `MSG` | 21 | Message construit par le code : vérifier que les valeurs insérées sont échappées |
| `CODE` | 112 | HTML, CSS ou URL construit par le code : vérifier le PHP qui le construit |
| `TRAD` | 26 | Traduction (fichiers translations/) : sûr |
| `JSON` | 68 | JavaScript avec json_encode : sûr |

## `TEXTE` : Texte saisi par un utilisateur, encodé à la saisie : sûr seulement si TOUS les chemins d'écriture encodent

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_edit_domaine.twig | 173 | html | `d.nomCrenaux \|raw` |
| admin/templates/admin_groupe.twig | 34 | html | `groupe.3\|raw` |
| admin/templates/admin_log_resa.twig | 98 | html | `log.infos \|raw` |
| admin/templates/admin_user.twig | 46 | html | `utilisateur.3 \|raw` |
| admin/templates/admin_user.twig | 47 | html | `utilisateur.4 \|raw` |
| admin/templates/layout.twig | 67 | html | `d.nomAffichage\|raw` |
| templates/account/mesreservations.twig | 42 | html | `resa.descriptionc \| raw` |
| templates/reservation/annee.twig | 63 | html | `jour.nom\|raw` |
| templates/reservation/annee.twig | 93 | attr | `resa.bulle\|raw` |
| templates/reservation/annee.twig | 95 | attr | `resa.bulle\|raw` |
| templates/reservation/annee_all.twig | 62 | html | `jour.nom\|raw` |
| templates/reservation/annee_all.twig | 92 | attr | `resa.bulle\|raw` |
| templates/reservation/annee_all.twig | 94 | attr | `resa.bulle\|raw` |
| templates/reservation/echangeresa.twig | 33 | html | `resa1.description\|raw` |
| templates/reservation/echangeresa.twig | 45 | html | `resa.description\|raw` |
| templates/reservation/echangeresa.twig | 85 | html | `resa1.description\|raw` |
| templates/reservation/echangeresa.twig | 117 | html | `resa2.description\|raw` |
| templates/reservation/jour.twig | 76 | html | `ressource.ress.10\|raw` |
| templates/reservation/jour.twig | 109 | html | `cellule.descr\|raw` |
| templates/reservation/jour.twig | 112 | html | `cellule.descr\|raw` |
| templates/reservation/mois.twig | 133 | html | `resa.texte\|raw` |
| templates/reservation/mois2_all.twig | 102 | html | `resa.texte\|raw` |
| templates/reservation/mois_all.twig | 107 | html | `resa.texte\|raw` |
| templates/reservation/page.twig | 15 | html | `d.TitrePage\|raw` |
| templates/reservation/resahistorique.twig | 250 | html | `log.infos \|raw` |
| templates/reservation/semaine.twig | 90 | html | `cellule.descr\|raw` |
| templates/reservation/semaine.twig | 108 | html | `cellule.descr\|raw` |
| templates/reservation/semaine.twig | 111 | html | `cellule.descr\|raw` |
| templates/reservation/semaine_all.twig | 126 | html | `resa.texte\|raw` |
| templates/reservation/vuereservation.twig | 29 | html | `resa.description\|raw` |
| templates/reservation/vuereservation.twig | 33 | html | `resa.domaine\|raw` |
| templates/reservation/vuereservation.twig | 37 | html | `resa.ressource\|raw` |
| templates/reservation/vuereservation.twig | 58 | html | `resa.beneficiaire\|raw` |
| templates/reservation/vuereservation.twig | 64 | html | `resa.createur\|raw` |
| templates/reservation/vuereservation.twig | 150 | html | `resa.listeParticipants\|raw` |

## `MODULE` : HTML produit par un module installé : le module est du code, il est de confiance comme lui

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_edit_ressource.twig | 229 | html | `d.hookEditRoom1\|raw` |
| admin/templates/admin_module.twig | 36 | html | `module.auteur\|raw` |
| admin/templates/admin_module.twig | 37 | html | `module.copyright\|raw` |
| admin/templates/admin_module_config.twig | 12 | html | `d.moduleContenu\|raw` |
| templates/reservation/login1.twig | 63 | html | `d.hookLienConnexion1\|raw` |
| templates/reservation/login2.twig | 90 | html | `d.hookLienConnexion1\|raw` |

## `MSG` : Message construit par le code : vérifier que les valeurs insérées sont échappées

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_infos.twig | 30 | html | `d.maj_bdd \|raw` |
| admin/templates/admin_infos.twig | 31 | html | `d.maj_SiteGRR \|raw` |
| admin/templates/admin_infos.twig | 88 | html | `infosPHP \|raw` |
| admin/templates/admin_infos.twig | 96 | html | `d.infosConfigVar \|raw` |
| admin/templates/admin_mail_serveur.twig | 11 | html | `msgSyst.messageInfo(trad.admin_email_manager, d.message\|raw)` |
| admin/templates/confirmation.twig | 11 | html | `d.messageConfirmation \|raw` |
| admin/templates/confirmation.twig | 13 | html | `d.action1Confirmation \|raw` |
| admin/templates/confirmation.twig | 14 | html | `d.action2Confirmation \|raw` |
| admin/templates/erreur.twig | 13 | html | `d.messageErreur\|raw` |
| admin/templates/messagesysteme.twig | 11 | html | `message \|raw` |
| templates/account/messagesysteme.twig | 11 | html | `message \|raw` |
| templates/reservation/creationcompte.twig | 21 | html | `d.msgErreur\|raw` |
| templates/reservation/creationcompte.twig | 27 | html | `d.msgOk\|raw` |
| templates/reservation/editentreetrt.twig | 51 | html | `d.err_msg\|raw` |
| templates/reservation/editentreetrt.twig | 56 | html | `d.htmlConflit\|raw` |
| templates/reservation/erreur.twig | 13 | html | `d.messageErreur\|raw` |
| templates/reservation/messagesysteme.twig | 4 | html | `message \|raw` |
| templates/reservation/messagesysteme.twig | 11 | html | `message \|raw` |
| templates/reservation/messagesysteme.twig | 18 | html | `message \|raw` |
| templates/reservation/messagesysteme.twig | 25 | html | `message \|raw` |
| templates/reservation/planningerreur.twig | 21 | html | `d.messageErreur\|raw` |

## `CODE` : HTML, CSS ou URL construit par le code : vérifier le PHP qui le construit

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_calend_feries.twig | 23 | html | `d.liste_annees \|raw` |
| admin/templates/admin_calend_feries.twig | 37 | html | `d.calendrier \|raw` |
| admin/templates/admin_calend_ignore.twig | 62 | html | `d.liste_annees \|raw` |
| admin/templates/admin_calend_ignore.twig | 72 | html | `d.calendrier \|raw` |
| admin/templates/admin_calend_vacances.twig | 19 | html | `d.liste_annees \|raw` |
| admin/templates/admin_calend_vacances.twig | 34 | html | `d.calendrier \|raw` |
| admin/templates/admin_user_modify.twig | 170 | html | `d.optionSite \| raw` |
| admin/templates/admin_user_modify.twig | 185 | html | `d.optionTheme \| raw` |
| admin/templates/admin_user_modify.twig | 195 | html | `d.optionLangue \| raw` |
| admin/templates/admin_user_modify.twig | 222 | html | `d.AdministrateurSite \|raw` |
| admin/templates/admin_user_modify.twig | 223 | html | `d.AdministrateurDomaine \|raw` |
| admin/templates/admin_user_modify.twig | 224 | html | `d.ressoureceRestreinte \|raw` |
| admin/templates/admin_user_modify.twig | 225 | html | `d.AdministrateurOuRien \|raw` |
| admin/templates/layout.twig | 70 | attr | `d.lienCompte\|raw` |
| templates/account/doubleauth.twig | 51 | html | `contenuModules\|raw` |
| templates/account/layout.twig | 18 | html | `d.sheetcssperso\|raw` |
| templates/account/layout.twig | 21 | html | `d.sheetcsspersocss\|raw` |
| templates/account/layout.twig | 39 | attr | `d.pageAccueil\|raw` |
| templates/account/moncompte.twig | 174 | html | `domainOptions\|raw` |
| templates/account/moncompte.twig | 175 | html | `resourceOptions\|raw` |
| templates/reservation/_header.twig | 12 | attr | `d.pageAccueil\|raw` |
| templates/reservation/_header.twig | 15 | attr | `d.pageAccueil\|raw` |
| templates/reservation/_header.twig | 26 | attr | `d.paramUrlAccueil\|default('')\|raw` |
| templates/reservation/_header.twig | 59 | attr | `d.lienAdmin\|raw` |
| templates/reservation/_header.twig | 72 | html | `d.liensPerso1\|raw` |
| templates/reservation/_header.twig | 86 | html | `d.lienDeconnexion\|raw` |
| templates/reservation/_header.twig | 91 | html | `d.lienDeconnexion\|raw` |
| templates/reservation/_header.twig | 94 | html | `d.lienConnexion\|raw` |
| templates/reservation/annee.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/annee.twig | 18 | html | `d.listeSiteHtml\|raw` |
| templates/reservation/annee.twig | 19 | html | `d.listeDomaineHtml\|raw` |
| templates/reservation/annee.twig | 29 | html | `d.dateDebutHtml\|raw` |
| templates/reservation/annee.twig | 33 | html | `d.dateFintHtml\|raw` |
| templates/reservation/annee.twig | 98 | html | `resa.lien\|raw` |
| templates/reservation/annee.twig | 131 | html | `d.legende\|raw` |
| templates/reservation/annee.twig | 144 | html | `d.legendeIcones\|raw` |
| templates/reservation/annee_all.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/annee_all.twig | 27 | html | `d.dateDebutHtml\|raw` |
| templates/reservation/annee_all.twig | 31 | html | `d.dateFintHtml\|raw` |
| templates/reservation/annee_all.twig | 97 | html | `resa.lien\|raw` |
| templates/reservation/annee_all.twig | 130 | html | `d.legende\|raw` |
| templates/reservation/annee_all.twig | 143 | html | `d.legendeIcones\|raw` |
| templates/reservation/contactresa.twig | 88 | html | `d.jQuery_DatePicker \|raw` |
| templates/reservation/echangeresa.twig | 6 | html | `d.cssTypeResa \|raw` |
| templates/reservation/editentree.twig | 101 | html | `d.selectBeneficiare\|raw` |
| templates/reservation/editentree.twig | 143 | html | `d.selectionDateDebut \|raw` |
| templates/reservation/editentree.twig | 148 | html | `d.optionHeureDebut \|raw` |
| templates/reservation/editentree.twig | 152 | html | `d.jQuery_TimePickerStart \|raw` |
| templates/reservation/editentree.twig | 164 | html | `d.option_unite_temps \|raw` |
| templates/reservation/editentree.twig | 183 | html | `d.selectionDateFin \|raw` |
| templates/reservation/editentree.twig | 188 | html | `d.optionHeureFin \|raw` |
| templates/reservation/editentree.twig | 192 | html | `d.jQuery_TimePickerEnd \|raw` |
| templates/reservation/editentree.twig | 203 | html | `d.optionsDomaine \|raw` |
| templates/reservation/editentree.twig | 212 | html | `d.optionsRessource \|raw` |
| templates/reservation/editentree.twig | 226 | html | `d.optionsResaAconfirmer \|raw` |
| templates/reservation/editentree.twig | 416 | html | `d.jQuery_DatePickerRepEnd\|raw` |
| templates/reservation/editentree.twig | 427 | html | `d.repHTML\|raw` |
| templates/reservation/editentree.twig | 691 | js | `d.complementJSchangeRooms \|raw` |
| templates/reservation/editentreetrt.twig | 47 | html | `d.hiddenInputs\|raw` |
| templates/reservation/editentreetrt.twig | 63 | html | `d.hiddenInputs\|raw` |
| templates/reservation/editentreetrt.twig | 69 | html | `d.hiddenInputs\|raw` |
| templates/reservation/jour.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/jour.twig | 80 | html | `ressource.ressourceEmpruntee\|raw` |
| templates/reservation/layout.twig | 19 | html | `d.sheetcssperso\|raw` |
| templates/reservation/layout.twig | 21 | html | `d.sheetcsspersocss\|raw` |
| templates/reservation/layoutsimple.twig | 17 | html | `d.sheetcssperso\|raw` |
| templates/reservation/layoutsimple.twig | 19 | html | `d.sheetcsspersocss\|raw` |
| templates/reservation/login1.twig | 17 | html | `d.sheetcssperso\|raw` |
| templates/reservation/login1.twig | 28 | html | `d.sheetcsspersocss\|raw` |
| templates/reservation/login1.twig | 48 | html | `d.messageLogin\|raw` |
| templates/reservation/login1.twig | 128 | html | `d.liensPerso2\|raw` |
| templates/reservation/login1.twig | 129 | html | `d.contactAdmin\|raw` |
| templates/reservation/login2.twig | 17 | html | `d.sheetcssperso\|raw` |
| templates/reservation/login2.twig | 61 | html | `d.sheetcsspersocss\|raw` |
| templates/reservation/login2.twig | 87 | html | `d.messageLogin\|raw` |
| templates/reservation/login2.twig | 135 | html | `d.liensPerso2\|raw` |
| templates/reservation/login2.twig | 136 | html | `d.contactAdmin\|raw` |
| templates/reservation/menu.twig | 6 | html | `selecteurSDR\|raw` |
| templates/reservation/menu.twig | 52 | html | `miniCalentrier\|raw` |
| templates/reservation/menu.twig | 58 | html | `selecteurSDR\|raw` |
| templates/reservation/mois.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/mois.twig | 81 | html | `d.ressourceEmpruntee\|raw` |
| templates/reservation/mois.twig | 124 | html | `resa.td\|raw` |
| templates/reservation/mois2_all.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/mois_all.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/mois_all.twig | 98 | html | `resa.td\|raw` |
| templates/reservation/planning.twig | 6 | html | `selecteur\|raw` |
| templates/reservation/planning.twig | 16 | html | `selectionDateDirecte\|raw` |
| templates/reservation/planning.twig | 25 | html | `miniCalentrier\|raw` |
| templates/reservation/planning.twig | 33 | html | `legende\|raw` |
| templates/reservation/planning.twig | 41 | html | `legendeIcones\|raw` |
| templates/reservation/planning.twig | 59 | html | `selectionDateDirecte\|raw` |
| templates/reservation/planning.twig | 69 | html | `miniCalentrier\|raw` |
| templates/reservation/planning.twig | 75 | html | `selecteur\|raw` |
| templates/reservation/planning.twig | 83 | html | `legende\|raw` |
| templates/reservation/planning.twig | 91 | html | `legendeIcones\|raw` |
| templates/reservation/planningerreur.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/report.twig | 138 | html | `datePickerStart\|raw` |
| templates/reservation/report.twig | 141 | html | `datePickerEnd\|raw` |
| templates/reservation/report.twig | 244 | html | `entry.descriptionHtml\|raw` |
| templates/reservation/semaine.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/semaine.twig | 68 | html | `d.ressourceEmpruntee\|raw` |
| templates/reservation/semaine_all.twig | 8 | html | `d.cssTypeResa \|raw` |
| templates/reservation/vuereservation.twig | 20 | attr | `d.back\|raw` |
| templates/reservation/vuereservation.twig | 226 | attr | `d.lienModifier\|raw` |
| templates/reservation/vuereservation.twig | 229 | attr | `d.lienCopier\|raw` |
| templates/reservation/vuereservation.twig | 233 | attr | `d.lienEchanger\|raw` |
| templates/reservation/vuereservation.twig | 237 | attr | `d.lienSupprimer\|raw` |
| templates/reservation/vuereservation.twig | 282 | attr | `d.lienPeriodeModifier\|raw` |
| templates/reservation/vuereservation.twig | 289 | attr | `d.lienPeriodeSupprimerPosterieure\|raw` |
| templates/reservation/vuereservation.twig | 294 | attr | `d.lienPeriodeSupprimer\|raw` |
| templates/reservation/vuereservation.twig | 335 | html | `d.ressourceEmpruntee\|raw` |

## `TRAD` : Traduction (fichiers translations/) : sûr

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_application_interne.twig | 48 | html | `trad.Explications_suppression_automatique_des_reservations\|raw` |
| admin/templates/admin_application_interne.twig | 67 | html | `trad.execution_automatique_backup_explications\|raw` |
| admin/templates/admin_calend_ignore.twig | 14 | html | `trad.les_journees_cochees_sont_ignorees \|raw` |
| admin/templates/admin_config_sso.twig | 176 | html | `trad.explain_champs_recherche \|raw` |
| admin/templates/admin_couleurs.twig | 33 | html | `trad.admin_couleurs_explications \|raw` |
| admin/templates/admin_edit_domaine.twig | 73 | html | `trad.cocher_jours_a_afficher \|raw` |
| admin/templates/admin_edit_domaine.twig | 212 | html | `trad.ajout_fichier_joint_explain\|raw` |
| admin/templates/admin_edit_domaine.twig | 258 | html | `trad.ip_adr_explain \|raw` |
| admin/templates/admin_email_manager.twig | 12 | html | `trad.attention_mail_desactive\|raw` |
| admin/templates/admin_email_manager.twig | 15 | html | `trad.attention_mail_automatique_desactive\|raw` |
| admin/templates/admin_email_manager.twig | 25 | html | `trad.explain_automatic_mail3\|raw` |
| admin/templates/admin_email_manager.twig | 46 | html | `trad.explain_automatic_mail2\|raw` |
| admin/templates/admin_import.twig | 139 | html | `trad.admin_import_fichier_apercu\|replace({'%fichier%': '<strong>' ~ d.nomFichierApercu\|e ~ '</strong>'})\|raw` |
| admin/templates/admin_import.twig | 235 | html | `trad.admin_import_periode_rappel\|replace({'%periode%': '<strong>' ~ d.periodeUdt\|e ~ '</strong>'})\|raw` |
| admin/templates/admin_import.twig | 237 | html | `attribute(trad, d.ligneCorrespondanceIgnoree ? 'admin_import_total_hors_entete' : 'admin_import_total')\|replace({'%n%': '<strong>' ~ d.nombreTotalLignes ~ '</strong>'})\|raw` |
| admin/templates/admin_page_reservation.twig | 311 | html | `trad.display_level_email_msg2\|raw` |
| admin/templates/admin_purge_accounts.twig | 32 | html | `trad.admin_clean_accounts_desc\|raw` |
| templates/reservation/echangeresa.twig | 12 | html | `'swap_entry_choose'\|trans\|raw` |
| templates/reservation/editentree.twig | 291 | html | `'required'\|trans\|e\|replace({'*': '<span class="text-danger">*</span>'})\|raw` |
| templates/reservation/login1.twig | 133 | html | `'msg_login1'\|trans\|raw` |
| templates/reservation/login2.twig | 140 | html | `'msg_login1'\|trans\|raw` |
| templates/reservation/ressourcefiche.twig | 57 | html | `'delais_max_resa_room_2'\|trans \| raw` |
| templates/reservation/ressourcefiche.twig | 61 | html | `'delais_min_resa_room_2'\|trans \| raw` |
| templates/reservation/vuereservation.twig | 334 | html | `'explications_signaler_reservation_en_cours'\|trans \| raw` |
| templates/reservation/vuereservation.twig | 336 | html | `'signaler_reservation_en_cours_option_0'\|trans \| raw` |
| installation/templates/installation.twig | 411 | html | `'termine_connexion'\|trans\|e\|replace({'%identifiant%': '<b>ADMINISTRATEUR</b>'})\|raw` |

## `JSON` : JavaScript avec json_encode : sûr

| Fichier | Ligne | Contexte | Expression |
|---|---|---|---|
| admin/templates/admin_accueil.twig | 112 | js | `d.largeurs\|json_encode\|raw` |
| admin/templates/admin_calend_feries.twig | 58 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_feries.twig | 60 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_ignore.twig | 93 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_ignore.twig | 95 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_jour_cycle1.twig | 62 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_jour_cycle2.twig | 65 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_calend_jour_cycle2.twig | 67 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_jour_cycle3.twig | 75 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_calend_jour_cycle3.twig | 77 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_vacances.twig | 54 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_calend_vacances.twig | 56 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_cgu.twig | 44 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_corresp_statut.twig | 111 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_corresp_statut.twig | 113 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_delete_entry.twig | 137 | js | `d.langueUser\|slice(0, 2)\|json_encode\|raw` |
| admin/templates/admin_delete_entry.twig | 159 | js | `d.erreur\|json_encode\|raw` |
| admin/templates/admin_delete_entry.twig | 161 | js | `trad.admin_delete_entry_resultat\|replace({'%nb%': d.nbSupprimees})\|json_encode\|raw` |
| admin/templates/admin_edit_domaine.twig | 299 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_edit_ressource.twig | 278 | js | `trad.select_fichier\|json_encode\|raw` |
| admin/templates/admin_edit_ressource.twig | 282 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_edit_ressource.twig | 284 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_email_manager.twig | 164 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_email_manager.twig | 166 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_email_manager.twig | 170 | js | `d.msgToast\|json_encode\|raw` |
| admin/templates/admin_import.twig | 448 | js | `d.langueUser\|default('fr')\|slice(0, 2)\|json_encode\|raw` |
| admin/templates/admin_mail_serveur.twig | 144 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_mails.twig | 89 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_mails.twig | 91 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_module_config.twig | 24 | js | `d.moduleMessage\|json_encode\|raw` |
| admin/templates/admin_module_config.twig | 26 | js | `d.moduleMessage\|json_encode\|raw` |
| admin/templates/admin_nettoyage_bdd.twig | 230 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_nettoyage_bdd.twig | 232 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_overload.twig | 159 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_overload.twig | 161 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_page.twig | 113 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_page.twig | 115 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_page_connexion.twig | 341 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 350 | js | `settings.default_area\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 351 | js | `d.nomUtilisateur\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 352 | js | `settings.module_multisite\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 371 | js | `settings.default_room\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 415 | js | `d.langueUser\|slice(0, 2)\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 420 | js | `trad.OK\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 421 | js | `trad.cancel\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 427 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_page_reservation.twig | 429 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_reservation_bloc.twig | 274 | js | `d.erreur\|json_encode\|raw` |
| admin/templates/admin_reservation_bloc.twig | 276 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_right.twig | 129 | js | `d.msgToast\|json_encode\|raw` |
| admin/templates/admin_right.twig | 131 | js | `d.msgToast\|json_encode\|raw` |
| admin/templates/admin_room.twig | 171 | js | `d.msgToast\|json_encode\|raw` |
| admin/templates/admin_room.twig | 173 | js | `d.msgToast\|json_encode\|raw` |
| admin/templates/admin_user_demandes.twig | 94 | js | `trad.message_records\|json_encode\|raw` |
| admin/templates/admin_user_demandes.twig | 96 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_user_modify.twig | 342 | js | `d.enregistrement\|json_encode\|raw` |
| admin/templates/admin_user_modify.twig | 347 | js | `d.mailCreation.message\|json_encode\|raw` |
| admin/templates/admin_user_modify.twig | 349 | js | `d.mailCreation.message\|json_encode\|raw` |
| admin/templates/champs.twig | 78 | js | `options.config\|default('{}')\|raw` |
| admin/templates/layout.twig | 254 | js | `rechercheAdmin\|default([])\|json_encode\|raw` |
| admin/templates/layout.twig | 360 | js | `result[1]\|json_encode\|raw` |
| admin/templates/layout.twig | 362 | js | `result[1]\|json_encode\|raw` |
| admin/templates/layout.twig | 364 | js | `result[1]\|json_encode\|raw` |
| templates/reservation/champs.twig | 40 | js | `options.config\|default('{}')\|raw` |
| templates/reservation/editentree.twig | 879 | js | `d.beneficiaire\|default('')\|json_encode\|raw` |
| templates/reservation/planning.twig | 147 | js | `sessionMessageErreur\|e\|nl2br\|json_encode\|raw` |
| templates/reservation/planning.twig | 147 | js | `'technical_contact'\|trans\|e\|json_encode\|raw` |
| templates/reservation/planning.twig | 147 | js | `'title_automatic_mail'\|trans\|json_encode\|raw` |
