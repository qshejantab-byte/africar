<?php

/*
| Everything the 360° showroom can show is listed here. docs/SHOWROOM.md explains what to photograph or film,
| and docs/SHOT_LIST.md is the brief for the photographers.
|
| A car has up to five modes. Leave a mode out and the showroom says it has not been captured yet.
|   exterior   A full circle of photos, one or more circles ("rings"). Files: {path}/{width}/00.webp, 01.webp ...
|   interior   Panoramas that cover 360 x 180 degrees (2:1 images). Files: {file}-{width}.webp
|   video      A video filmed with a 360 camera (2:1 picture). An ordinary video does not belong here.
|   model      A 3D model in GLB format.
|   photos     Ordinary photos. They come from the database, so there is nothing to add here.
|
| Spots are the round buttons on the picture. In panoramas they have a direction: yaw (degrees to the right) and
| pitch (degrees up). In the exterior they have a position per photo: photo number => [from left, from top], 0 to 1.
|
| Only AFRICAR's own cars belong here. The demonstration cars that were here before (Land Cruiser 200, Defender,
| F-150, Bronco, Yaris) are not in the AFRICAR fleet and were taken off the website. Their files are kept, outside
| the website, in storage/app/removed-demo-cars.
*/

return [
    /*
    | AFRICAR's own vehicles, by slug. Example:
    |
    | 'prado-2025' => [
    |     'exterior' => [
    |         'widths' => [1000, 1600, 2560], 'count' => 36, 'start' => 0,
    |         'rings' => [['name' => 'Eye level', 'path' => 'assets/showroom/prado-2025/eye']],
    |         'spots' => [],
    |     ],
    |     'interior' => [
    |         'driver' => ['name' => 'Driver', 'file' => 'assets/showroom/prado-2025/driver', 'widths' => [1536, 4096, 6144], 'start' => [0, 0], 'spots' => []],
    |     ],
    | ],
    */
    'vehicles' => [],
];
