<?php

namespace Devome\Grr\Service;

use Settings;

final class ResourcePicture
{
    public static function url(array $resource, ?string $directory): ?string
    {
        $filename = $resource['picture_room'] ?? '';
        if (!$directory || !$filename || basename($filename) !== $filename) {
            return null;
        }

        $id = (int) $resource['id'];
        $key = hash('ripemd128', $id.Settings::get('tokenprivee'));
        $path = './personnalisation/'.$directory.'/ressources/'.$id.'-'.$key.'/';

        return is_file(dirname(__DIR__, 4).'/'.$path.$filename) ? $path.rawurlencode($filename) : null;
    }
}
