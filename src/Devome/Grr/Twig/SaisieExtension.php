<?php

namespace Devome\Grr\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Filtre decode_saisie pour le Twig de Symfony (hors Symfony, il est fourni par TwigGRR).
 *
 * Les textes sont enregistrés encodés en HTML (SecuChaine::CleanInput) : réaffichés tels quels dans un
 * champ de formulaire, Twig les échappe une seconde fois (&#039; visible, puis réencodé à chaque enregistrement).
 * Le résultat n'est pas marqué sûr : l'échappement automatique de Twig s'applique ensuite.
 */
final class SaisieExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('decode_saisie', [$this, 'decodeSaisie']),
        ];
    }

    // SecuChaine (include/securite.class.php) n'est pas autoloadée : elle n'est appelée qu'au rendu, une fois le bootstrap GRR chargé
    public function decodeSaisie($valeur): string
    {
        return \SecuChaine::DecodeInput($valeur);
    }
}
