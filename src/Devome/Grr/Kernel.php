<?php

namespace Devome\Grr;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * Racine de GRR. Par défaut Symfony la déduit de l'emplacement de composer.json, absent des archives
     * de version (export-ignore dans .gitattributes) : il prendrait alors src/Devome/Grr.
     */
    public function getProjectDir(): string
    {
        return dirname(__DIR__, 3);
    }
}
