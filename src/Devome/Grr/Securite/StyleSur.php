<?php

namespace Devome\Grr\Securite;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

/**
 * Contrôle de l'attribut style pour HtmlSur : seules les propriétés de mise en forme sont gardées.
 * Retirés : url(), expression(), image(), @import, javascript:, et les propriétés de positionnement
 * (position, z-index...) qui permettraient de recouvrir la page.
 */
final class StyleSur implements AttributeSanitizerInterface
{
    private const PROPRIETES = [
        'color', 'background-color', 'background',
        'font', 'font-family', 'font-size', 'font-style', 'font-weight', 'font-variant',
        'text-align', 'text-decoration', 'text-indent', 'text-transform', 'letter-spacing', 'word-spacing',
        'line-height', 'vertical-align', 'white-space',
        'width', 'height', 'max-width', 'min-width', 'max-height', 'min-height',
        'margin', 'margin-top', 'margin-right', 'margin-bottom', 'margin-left',
        'padding', 'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
        'border', 'border-top', 'border-right', 'border-bottom', 'border-left',
        'border-color', 'border-style', 'border-width', 'border-radius', 'border-collapse', 'border-spacing',
        'float', 'clear', 'display', 'list-style-type', 'table-layout',
    ];

    public function getSupportedElements(): ?array
    {
        return null;
    }

    public function getSupportedAttributes(): ?array
    {
        return ['style'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        $gardees = [];
        foreach (explode(';', $value) as $declaration) {
            $morceaux = explode(':', $declaration, 2);
            if (count($morceaux) !== 2)
                continue;
            $propriete = strtolower(trim($morceaux[0]));
            $valeur = trim($morceaux[1]);
            if ($valeur === '' || !in_array($propriete, self::PROPRIETES, true))
                continue;
            // Caractères et fonctions qui permettent de charger une ressource ou d'exécuter du code
            if (preg_match('/[\\\\<>{}"`]|url\s*\(|expression\s*\(|image\s*\(|image-set\s*\(|@import|javascript:|behavior|-moz-binding/i', $valeur))
                continue;
            if (!preg_match('/^[a-z0-9#%.,()\s\'+-]+$/i', $valeur))
                continue;
            $gardees[] = $propriete.': '.$valeur;
        }
        return $gardees ? implode('; ', $gardees) : null;
    }
}
