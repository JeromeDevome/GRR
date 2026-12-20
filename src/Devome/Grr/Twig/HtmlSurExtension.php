<?php

namespace Devome\Grr\Twig;

use Devome\Grr\Securite\HtmlSur;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Filtres html_sur et html_texte (Twig de Symfony et Twig de l'administration, via TwigGRR).
 *
 * {{ valeur|html_sur }}   : HTML saisi volontairement, nettoyé par liste blanche, à la place de |raw ;
 * {{ valeur|html_texte }} : texte seul tiré de ce HTML, échappé ensuite par Twig (balise <title>, attribut alt ou title).
 */
final class HtmlSurExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('html_sur', [HtmlSur::class, 'nettoyer'], ['is_safe' => ['html']]),
            new TwigFilter('html_texte', [HtmlSur::class, 'texte']),
        ];
    }
}
