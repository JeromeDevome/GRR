<?php

namespace Devome\Grr\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Conversion d'une page HTML en PDF (Dompdf).
 *
 * Le HTML doit être autonome : styles dans une balise <style>, images intégrées avec imageDataUri().
 * Dompdf ne peut lire ni fichier du serveur ni adresse distante, même si une saisie parvenait jusqu'au HTML.
 */
final class PdfRenderer
{
    public function __construct(
        #[Autowire('%kernel.cache_dir%')]
        private readonly string $cacheDir,
    ) {
    }

    public function render(string $html, string $title): string
    {
        // Cache des polices hors de vendor/, qui peut être en lecture seule
        $fontCache = $this->cacheDir.'/dompdf';
        if (!is_dir($fontCache) && !@mkdir($fontCache, 0775, true) && !is_dir($fontCache)) {
            throw new \RuntimeException(sprintf('Unable to create the directory "%s".', $fontCache));
        }

        $options = new Options();
        $options->setAllowedProtocols(['data://']);
        $options->setIsRemoteEnabled(false);
        $options->setIsPhpEnabled(false);
        $options->setIsJavascriptEnabled(false);
        $options->setChroot($fontCache);
        $options->setFontCache($fontCache);
        $options->setDefaultFont('DejaVu Sans'); // accents, grec et polonais compris
        $options->setDefaultPaperSize('a4');

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();
        $pdf->addInfo('Title', $title);
        $pdf->addInfo('Creator', 'GRR');

        return (string) $pdf->output();
    }

    /** Image à placer dans l'attribut src, '' si le fichier n'est pas une image lisible. */
    public static function imageDataUri(string $file): string
    {
        $mime = is_file($file) ? (string) mime_content_type($file) : '';
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/gif', 'image/webp', 'image/svg+xml'], true)) {
            return '';
        }

        return 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($file));
    }
}
