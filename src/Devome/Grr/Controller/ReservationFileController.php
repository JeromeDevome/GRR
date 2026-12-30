<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\GrrApplicationContext;
use Import;
use RuntimeException;
use SecuAccess;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ReservationFileController
{
    /** Types acceptés à l'envoi (Import::DocumentResa) */
    private const MIME_TYPES = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif',
        'webp' => 'image/webp', 'pdf' => 'application/pdf',
    ];

    public function __construct(
        private readonly GrrApplicationContext $applicationContext,
    ) {
    }

    public function manage(Request $request): Response
    {
        $bootstrap = $this->applicationContext->boot();
        \SecuCsrf::ActiverGarde('app/gestionfichier'); // écriture en GET : jeton exigé (lien ?csrf_jeton=… ou en-tête AJAX)
        $context = $bootstrap['context'];
        foreach ($context as $name => $value) {
            $GLOBALS[$name] = $value;
        }

        $action = $request->query->getInt('action', $request->request->getInt('action'));
        $fileId = $request->query->getInt('id', $request->request->getInt('id', -1));
        $entryId = $request->query->getInt('resa', $request->request->getInt('resa', -1));

        if (!in_array($action, [1, 2, 3], true)) {
            throw new BadRequestHttpException('Une action valide est requise.');
        }
        if ($entryId < 1 || ($action !== 1 && $fileId < 1)) {
            throw new BadRequestHttpException('Les identifiants de réservation et de fichier sont requis.');
        }

        if ($action === 3) {
            return $this->download($bootstrap, $fileId, $entryId);
        }

        $entry = mrbsGetEntryInfo($entryId);
        if (!$entry) {
            throw new NotFoundHttpException('La réservation est introuvable.');
        }
        // Gérer les fichiers : pouvoir modifier la réservation et avoir le droit de téléverser du domaine
        if (!SecuAccess::IsAllowedToModifyResa(getUserName(), $entryId) || !$this->canAccessFiles((string) getUserName(), $entryId, true)) {
            throw new AccessDeniedHttpException();
        }

        if ($action === 1) {
            $this->populateLegacyUploads($request);
            $upload = $_FILES['myFiles']['name'] ?? null;
            if ($upload !== null) {
                $documentDirectory = $context['gc_DossierDoc'] ?? '';
                if (!is_string($documentDirectory) || $documentDirectory === '' || basename($documentDirectory) !== $documentDirectory) {
                    throw new \RuntimeException('Le répertoire des documents de réservation est invalide.');
                }
                $uploadDirectory = dirname(__DIR__, 4).'/personnalisation/'.$documentDirectory;
                foreach ((array) $upload as $filename) {
                    if ($filename === '') {
                        continue;
                    }
                    if (
                        !is_string($filename)
                        || basename($filename) !== $filename
                        || str_contains($filename, "\0")
                        || str_contains($filename, '/')
                        || str_contains($filename, '\\')
                    ) {
                        throw new BadRequestHttpException('Le nom du fichier téléversé est invalide.');
                    }
                    if (file_exists($uploadDirectory.'/'.$filename)) {
                        throw new BadRequestHttpException('Un fichier portant ce nom existe déjà.');
                    }

                }
            }

            require_once dirname(__DIR__, 4).'/include/import.class.php';

            // DocumentResa() écrit une redirection vers le planning (header) : on revient plutôt sur la fiche, avec le résultat
            ob_start();
            try {
                [$message, $saved] = Import::DocumentResa($entryId) + ['', false];
            } finally {
                ob_end_clean();
                header_remove('Location');
                http_response_code(Response::HTTP_OK);
            }
            $message = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $message)), ENT_QUOTES, 'UTF-8');

            return $this->backToEntry($bootstrap, $entryId, $message, (bool) $saved);
        }

        $result = grr_sql_query(
            'SELECT file_name, id_entry FROM '.TABLE_PREFIX.'_files WHERE id=?', 'i', [(int) $fileId]
        );
        if (!$result) {
            throw new \RuntimeException('Erreur de lecture en base de données.');
        }
        $file = grr_sql_row_keyed($result, 0);
        grr_sql_free($result);
        if (!$file || (int) $file['id_entry'] !== $entryId) {
            throw new NotFoundHttpException('Le fichier est introuvable pour cette réservation.');
        }

        $filename = (string) $file['file_name'];
        if ($filename === '' || basename($filename) !== $filename || str_contains($filename, "\0")) {
            throw new \RuntimeException('Le nom du fichier associé est invalide.');
        }

        $projectDir = dirname(__DIR__, 4);
        $documentDirectory = $context['gc_DossierDoc'] ?? '';
        if (!is_string($documentDirectory) || $documentDirectory === '' || basename($documentDirectory) !== $documentDirectory) {
            throw new \RuntimeException('Le répertoire des documents de réservation est invalide.');
        }
        $uploadDirectory = realpath($projectDir.'/personnalisation/'.$documentDirectory);
        if ($uploadDirectory === false) {
            throw new \RuntimeException('Le répertoire des documents de réservation est introuvable.');
        }
        $filePath = $uploadDirectory.DIRECTORY_SEPARATOR.$filename;
        $resolvedFilePath = realpath($filePath);
        $isWithinUploadDirectory = $resolvedFilePath !== false
            && str_starts_with($resolvedFilePath, $uploadDirectory.DIRECTORY_SEPARATOR);
        $message = '';

        // Jeton CSRF contrôlé avant d'effacer le fichier : la garde n'agirait sinon qu'à la requête SQL, une fois le fichier perdu
        \SecuCsrf::ControlerEcriture('DELETE FROM '.TABLE_PREFIX.'_files');

        if ($resolvedFilePath !== false && $isWithinUploadDirectory && is_file($resolvedFilePath)) {
            if (!unlink($resolvedFilePath)) {
                $message = "Erreur, le fichier n'a pu être supprimé.";
            }
        } elseif ($resolvedFilePath === false) {
            $message = 'Le fichier n’existe pas, mise à jour de la base de données. ';
        } else {
            throw new \RuntimeException('Le chemin du fichier sort du répertoire autorisé.');
        }

        if ($message === '' || $resolvedFilePath === false) {
            $deleteResult = grr_sql_command(
                'DELETE FROM '.TABLE_PREFIX.'_files WHERE id=? AND id_entry=?', 'ii', [(int) $fileId, (int) $entryId]
            );
            if ($deleteResult < 0) {
                $message .= 'Erreur de suppression dans la base de données.';
            } elseif ($resolvedFilePath !== false) {
                $message = 'Fichier supprimé.';
            } else {
                $message .= 'La base de données a été corrigée avec succès.';
            }
        }

        return $this->backToEntry($bootstrap, $entryId, $message, $message === 'Fichier supprimé.');
    }

    /**
     * Télécharge un fichier joint (action=3). Le dossier des documents n'est pas accessible directement (.htaccess) :
     * il faut être connecté et avoir accès à la fiche de la réservation, avec les mêmes règles que ReservationViewController,
     * et avoir le droit de consulter les fichiers joints du domaine.
     *
     * @param array{context: array<string, mixed>, headers: array<string, list<string>>, status: int} $bootstrap
     */
    private function download(array $bootstrap, int $fileId, int $entryId): Response
    {
        if (!grr_resumeSession() || getUserName() === '') {
            return new RedirectResponse('login', Response::HTTP_FOUND, $bootstrap['headers']);
        }
        if (!$this->canAccessFiles((string) getUserName(), $entryId)) {
            throw new AccessDeniedHttpException();
        }

        $result = grr_sql_query(
            'SELECT file_name, public_name FROM '.TABLE_PREFIX.'_files WHERE id=? AND id_entry=?', 'ii', [$fileId, $entryId]
        );
        $file = $result ? grr_sql_row_keyed($result, 0) : null;
        $filename = $file ? (string) $file['file_name'] : '';
        $documentDirectory = $bootstrap['context']['gc_DossierDoc'] ?? '';
        if ($filename === '' || basename($filename) !== $filename || str_contains($filename, "\0")
            || !is_string($documentDirectory) || $documentDirectory === '' || basename($documentDirectory) !== $documentDirectory
        ) {
            throw new NotFoundHttpException('Le fichier est introuvable pour cette réservation.');
        }

        $uploadDirectory = realpath(dirname(__DIR__, 4).'/personnalisation/'.$documentDirectory);
        $path = $uploadDirectory === false ? false : realpath($uploadDirectory.DIRECTORY_SEPARATOR.$filename);
        if ($path === false || !str_starts_with($path, $uploadDirectory.DIRECTORY_SEPARATOR) || !is_file($path)) {
            throw new NotFoundHttpException('Le fichier est introuvable pour cette réservation.');
        }

        // Nom affiché : celui d'origine, sans les caractères interdits dans l'en-tête Content-Disposition
        $publicName = trim((string) preg_replace('~[\x00-\x1F\x7F/\\\\]~', '_', (string) $file['public_name']));
        if ($publicName === '') {
            $publicName = $filename;
        }
        $fallback = (string) preg_replace('/[^A-Za-z0-9._ -]/', '_', $publicName);

        $headers = array_filter(
            $bootstrap['headers'],
            static fn ($name): bool => !in_array(strtolower((string) $name), ['content-type', 'content-length', 'cache-control', 'pragma', 'expires'], true),
            ARRAY_FILTER_USE_KEY
        );
        $response = new BinaryFileResponse($path, Response::HTTP_OK, $headers, false);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $publicName, $fallback);
        $response->headers->set('Content-Type', self::MIME_TYPES[strtolower(pathinfo($filename, PATHINFO_EXTENSION))] ?? 'application/octet-stream');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    /**
     * Retour sur la fiche de la réservation, qui affiche le message une seule fois.
     *
     * @param array{context: array<string, mixed>, headers: array<string, list<string>>, status: int} $bootstrap
     */
    private function backToEntry(array $bootstrap, int $entryId, string $message, bool $success): Response
    {
        $_SESSION['grr_fichier_message'] = ['texte' => trim((string) preg_replace('/\s+/u', ' ', $message)), 'succes' => $success];

        return new RedirectResponse('vuereservation?id='.$entryId.'&mode=page', Response::HTTP_FOUND, $bootstrap['headers']);
    }

    /** Droit de consulter les fichiers joints d'une réservation, ou de les gérer ($manage : droit de téléverser du domaine). */
    private function canAccessFiles(string $user, int $entryId, bool $manage = false): bool
    {
        // Réservation en cours, ou refusée / supprimée après modération (_entry_moderate), dont la fiche reste consultable
        $entry = null;
        foreach (['_entry', '_entry_moderate'] as $table) {
            $result = grr_sql_query(
                'SELECT e.room_id, e.create_by, e.beneficiaire, r.confidentiel_resa, r.area_id, a.access_file, a.user_right, a.upload_file
                FROM '.TABLE_PREFIX.$table.' e
                JOIN '.TABLE_PREFIX.'_room r ON r.id = e.room_id
                JOIN '.TABLE_PREFIX.'_area a ON a.id = r.area_id
                WHERE e.id = ?', 'i', [$entryId]
            );
            $entry = $result ? grr_sql_row_keyed($result, 0) : null;
            if ($entry) {
                break;
            }
        }
        if (!$entry || (int) $entry['access_file'] !== 1) {
            return false;
        }

        $level = (int) SecuAccess::UserLevel($user, $entry['room_id']);

        return (SecuAccess::UserSheetReservation($user, $entry['room_id']) || $user === (string) $entry['create_by'])
            && ((int) $entry['confidentiel_resa'] !== 1 || $user === (string) $entry['beneficiaire'] || $level >= 3)
            && SecuAccess::UserArea($user, $entry['area_id']) == 1
            && $level >= (int) $entry['user_right']
            && (!$manage || $level >= (int) $entry['upload_file']);
    }

    private function populateLegacyUploads(Request $request): void
    {
        if (isset($_FILES['myFiles'])) {
            return;
        }

        $uploads = $request->files->get('myFiles');
        if ($uploads === null) {
            return;
        }

        $uploads = is_array($uploads) ? array_values($uploads) : [$uploads];
        $uploads = array_values(array_filter($uploads, static fn ($upload): bool => $upload instanceof UploadedFile));
        if ($uploads === []) {
            return;
        }

        $_FILES['myFiles'] = [
            'name' => array_map(static fn (UploadedFile $upload): string => $upload->getClientOriginalName(), $uploads),
            'type' => array_map(static fn (UploadedFile $upload): string => $upload->getClientMimeType() ?? '', $uploads),
            'tmp_name' => array_map(static fn (UploadedFile $upload): string => $upload->getPathname(), $uploads),
            'error' => array_map(static fn (UploadedFile $upload): int => $upload->getError(), $uploads),
            'size' => array_map(static fn (UploadedFile $upload): int => $upload->getSize() ?? 0, $uploads),
        ];
    }
}
