<?php

namespace Devome\Grr\Service;

use Settings;

/**
 * Photos d'une ressource, sans champ supplémentaire en base :
 * toutes les images sont rangées dans le dossier propre à la ressource
 * (personnalisation/<dossier images>/ressources/<id>-<clé>/), picture_room
 * ne contient que le nom de la photo principale.
 */
final class ResourcePicture
{
    public const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /** Sous-dossier de la ressource, relatif au dossier personnalisation/<dossier images>/ */
    public static function folder(int $id): string
    {
        return 'ressources/'.$id.'-'.hash('ripemd128', $id.Settings::get('tokenprivee')).'/';
    }

    /** Nom de fichier accepté comme photo d'une ressource (img_<id>.ext ou img_<id>_<suffixe>.ext) */
    public static function isPictureFilename(string $filename): bool
    {
        return basename($filename) === $filename
            && preg_match('/^img_\d+(_[A-Za-z0-9]+)?\.('.implode('|', self::EXTENSIONS).')$/i', $filename) === 1;
    }

    /**
     * Photos présentes dans le dossier $path (chemin disque se terminant par /), la principale en premier
     *
     * @return list<string>
     */
    public static function filenames(string $path, string $main = ''): array
    {
        $files = [];
        if (is_dir($path)) {
            foreach (scandir($path) ?: [] as $file) {
                if (self::isPictureFilename($file) && is_file($path.$file)) {
                    $files[] = $file;
                }
            }
        }
        sort($files, SORT_STRING); // les suffixes horodatés donnent l'ordre d'ajout

        if ($main !== '' && basename($main) === $main && is_file($path.$main)) {
            // la photo principale peut porter un nom hérité d'une ancienne version
            $files = array_diff($files, [$main]);
            array_unshift($files, $main);
        }

        return array_values($files);
    }

    /** URL de la photo principale (à défaut la première trouvée), null s'il n'y en a pas */
    public static function url(array $resource, ?string $directory): ?string
    {
        return self::urls($resource, $directory)[0] ?? null;
    }

    /**
     * URL de toutes les photos de la ressource, la principale en premier
     *
     * @return list<string>
     */
    public static function urls(array $resource, ?string $directory): array
    {
        $id = (int) ($resource['id'] ?? 0);
        if (!$directory || $id < 1) {
            return [];
        }

        $path = './personnalisation/'.$directory.'/'.self::folder($id);
        $files = self::filenames(dirname(__DIR__, 4).'/'.$path, (string) ($resource['picture_room'] ?? ''));

        return array_map(static fn (string $file): string => $path.rawurlencode($file), $files);
    }
}
