<?php

namespace App\Support;

use App\Models\Vehicle;

/** Turns config/showroom.php into what the showroom page needs. */
class Showroom
{
    public const MODES = [
        'exterior' => 'Exterior 360°',
        'interior' => 'Interior 360°',
        'video' => '360° video',
        'model' => '3D view',
        'photos' => 'Photos',
    ];

    /** The modes captured so far for an AFRICAR vehicle. */
    public static function media(Vehicle $vehicle): array
    {
        $photos = array_map(function (string $name) {
            $photo = config("photos.$name");

            return [
                'name' => $photo['alt'],
                'file' => $photo['file'],
                'widths' => $photo['widths'],
                'notice' => $photo['temporary'] ? 'Representative photo, not the actual car' : $photo['caption'] ?? null,
            ];
        }, $vehicle->photos ?? []);

        return array_filter(['name' => $vehicle->name, 'photos' => $photos] + config("showroom.vehicles.{$vehicle->slug}", []));
    }

    /** The modes of an AFRICAR vehicle that can be opened now, by name. */
    public static function ready(Vehicle $vehicle): array
    {
        return array_values(array_intersect_key(self::MODES, self::media($vehicle)));
    }
}
