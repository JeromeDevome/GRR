<?php

namespace Devome\Grr\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Fonctions csrf_champ() et csrf_jeton() pour le Twig de Symfony (hors Symfony, elles sont fournies par TwigGRR).
 *
 * csrf_champ() : champ caché à placer dans chaque formulaire POST ;
 * csrf_jeton() : jeton seul, pour la balise <meta name="csrf-token"> lue par les appels AJAX.
 */
final class CsrfExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('csrf_champ', [$this, 'champ'], ['is_safe' => ['html']]),
            new TwigFunction('csrf_jeton', [$this, 'jeton']),
        ];
    }

    // SecuCsrf (include/securite.class.php) n'est pas autoloadée : elle est chargée par le bootstrap GRR, avant le rendu
    public function champ(): string
    {
        return class_exists('SecuCsrf', false) ? \SecuCsrf::Champ() : '';
    }

    public function jeton(): string
    {
        return class_exists('SecuCsrf', false) ? \SecuCsrf::Jeton() : '';
    }
}
