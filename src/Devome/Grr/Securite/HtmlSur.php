<?php

namespace Devome\Grr\Securite;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Nettoyage du HTML saisi volontairement (éditeur Summernote, message d'accueil, CGU, description de ressource,
 * flux d'actualités...) avant de l'afficher : liste blanche de balises, d'attributs et d'adresses.
 *
 * Gardé : mise en forme (titres, paragraphes, gras, couleurs, alignement), listes, tableaux, liens, images.
 * Retiré : <script>, <style>, <iframe>, <object>, <form>, attributs on*, liens javascript:, propriétés CSS dangereuses.
 *
 * Dans Twig : {{ valeur|html_sur }} à la place de {{ valeur|raw }} ; {{ valeur|html_texte }} pour le texte seul
 * (balise <title>, attribut alt ou title). Voir docs/securite-affichage-twig.md.
 */
final class HtmlSur
{
    /** Taille maximale traitée, en octets (au-delà, le texte est tronqué par le nettoyeur) */
    public const TAILLE_MAX = 2000000;

    /** Nombre de résultats gardés en mémoire pendant la requête (une même valeur est souvent affichée plusieurs fois) */
    private const CACHE_MAX = 50;

    private static ?HtmlSanitizer $nettoyeur = null;
    /** @var array<string, string> */
    private static array $cache = [];

    /** HTML nettoyé, à afficher tel quel */
    public static function nettoyer(mixed $html): string
    {
        $html = (string) ($html ?? '');
        if ($html === '')
            return '';
        $cle = md5($html);
        if (isset(self::$cache[$cle]))
            return self::$cache[$cle];
        if (count(self::$cache) >= self::CACHE_MAX)
            self::$cache = [];
        return self::$cache[$cle] = self::nettoyeur()->sanitize($html);
    }

    /** Texte seul, sans balise ni entité HTML : Twig l'échappe ensuite normalement */
    public static function texte(mixed $html): string
    {
        $texte = strip_tags(self::nettoyer($html));
        return trim(html_entity_decode($texte, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private static function nettoyeur(): HtmlSanitizer
    {
        if (self::$nettoyeur !== null)
            return self::$nettoyeur;

        $communs = ['class', 'style', 'title', 'dir', 'lang'];
        $config = (new HtmlSanitizerConfig())
            ->withMaxInputLength(self::TAILLE_MAX)
            // Adresses : liens web, courriel et téléphone ; images web ou intégrées (data:, utilisées par Summernote)
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->allowMediaSchemes(['http', 'https', 'data'])
            ->allowRelativeMedias()
            ->withAttributeSanitizer(new StyleSur());

        foreach (['p', 'div', 'span', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code',
                  'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'del', 'ins', 'sub', 'sup', 'small', 'mark', 'abbr',
                  'ul', 'ol', 'li', 'dl', 'dt', 'dd', 'center', 'caption', 'figure', 'figcaption'] as $balise)
            $config = $config->allowElement($balise, $communs);

        $config = $config
            ->allowElement('font', array_merge($communs, ['color', 'face', 'size']))
            ->allowElement('a', array_merge($communs, ['href', 'target', 'name']))
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->allowElement('img', array_merge($communs, ['src', 'alt', 'width', 'height']))
            ->allowElement('table', array_merge($communs, ['border', 'cellpadding', 'cellspacing', 'width', 'align']))
            ->allowElement('colgroup', $communs)
            ->allowElement('col', array_merge($communs, ['span', 'width']))
            ->allowElement('thead', $communs)
            ->allowElement('tbody', $communs)
            ->allowElement('tfoot', $communs)
            ->allowElement('tr', array_merge($communs, ['align', 'valign']))
            ->allowElement('td', array_merge($communs, ['colspan', 'rowspan', 'align', 'valign', 'width', 'height']))
            ->allowElement('th', array_merge($communs, ['colspan', 'rowspan', 'align', 'valign', 'width', 'height', 'scope']))
            // Contenu supprimé avec la balise (et non seulement la balise)
            ->dropElement('script')
            ->dropElement('style')
            ->dropElement('iframe')
            ->dropElement('object')
            ->dropElement('embed')
            ->dropElement('form')
            ->dropElement('noscript')
            ->dropElement('template');

        return self::$nettoyeur = new HtmlSanitizer($config);
    }
}
