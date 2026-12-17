# The 360° showroom

Every vehicle in the fleet has a showroom at `/fleet/{car}/showroom`. It shows AFRICAR's own cars only. A vehicle gets a mode as soon as its files are listed in `config/showroom.php`. Until then the showroom says the view is not photographed yet and offers the photos. `/showroom` leads to the showroom section of the homepage.

The brief for the photographers is [SHOT_LIST.md](SHOT_LIST.md).

## What to capture for each AFRICAR vehicle

Start with **Interior 360°**. It is the cheapest to make, takes about 15 minutes per car and shows what visitors cannot see in ordinary photos.

| Mode | What to make | Equipment | Deliver |
|---|---|---|---|
| **Exterior 360°** | 36 to 60 photos in a full circle, at equal steps. Best on a turntable with a fixed camera. A second, higher circle is optional | Camera on a tripod, 50 to 85 mm lens, turntable or marks on the ground | JPG or RAW, at least 2400 px wide, numbered in order, photo 1 from the front |
| **Interior 360°** | One panorama per seat that matters: driver, front passenger, rear, luggage space | 360° camera (for example Ricoh Theta, Insta360) on a small stand at eye height | Equirectangular JPG, exactly 2:1, at least 6144 × 3072 |
| **360° video** | 15 to 60 seconds from the driver's or a passenger's seat, on a smooth road | 360° camera fixed to the car, stabilised | Equirectangular MP4, exactly 2:1, at least 3840 × 1920, 24 to 30 pictures per second |
| **3D view** | A model with interior, made from this exact vehicle version | 3D artist or a licensed model | GLB under 3 MB, metres, wheels on height 0, front facing +Z, with a licence for commercial web use |
| **Photos** | Front three-quarter, side, rear, dashboard, rear seats, luggage space | Any good camera | JPG, at least 2560 px wide |

**For every shoot:** wash the car, remove personal items and papers, use even light (shade or overcast, no direct sun inside), keep the same background, height and distance for all cars, and cover number plates if AFRICAR prefers that. For the exterior circle, do not change zoom, focus, exposure or height between photos.

**What does not count.** An ordinary wide photo is not a panorama. An ordinary video is not a 360° video. The test suite checks that every panorama is exactly 2:1, but it cannot see whether a real 360° camera was used.

## Adding the files

1. Convert the pictures to WebP in the sizes below and put them in `public/assets/showroom/{vehicle}/`.

   | Mode | Files |
   |---|---|
   | Exterior | `eye/1000/00.webp`, `01.webp` and so on, and the same numbers in `eye/1600/` and `eye/2560/`. The largest size is only loaded for the picture on which the car stops |
   | Interior | `driver-1536.webp`, `driver-4096.webp`, `driver-6144.webp` |
   | Video | Two sizes, for example `drive-1920.mp4` and `drive-3072.mp4` (H.264, no sound needed), and the first picture as `drive-poster.webp` |
   | 3D | `car.glb`. `light` and `shadow` are optional |

2. List them in `config/showroom.php` under `vehicles`, with the vehicle's slug. The comment in that file shows an example.
3. Ordinary photos go in `config/photos.php` and the vehicle's `photos` field, not here.
4. Run the tests. They check that every listed file exists.

A useful command for the video:

```
ffmpeg -i original.mp4 -vf scale=3072:1536 -c:v libx264 -crf 23 -pix_fmt yuv420p -movflags +faststart -an drive-3072.mp4
```

**Hotspots.** In a panorama a spot needs a direction: `yaw` (degrees to the right of the middle of the picture) and `pitch` (degrees up). In the exterior circle it needs its position in a few photos, and the showroom works out the photos in between. A spot either explains something (`text`) or leads to another viewpoint (`view`).

## The demonstration cars were removed

Until 17 December 2026 the showroom and the homepage film showed five demonstration cars: Toyota Land Cruiser 200, Land Rover Defender 110, Ford F-150, Ford Bronco and Toyota Yaris. AFRICAR does not rent them, so on request they were taken off the website, with the white Land Cruiser film on the homepage. Their files are kept outside the website in `storage/app/removed-demo-cars`, with their old settings and licences in `old-config-showroom.php.txt`. Do not put them back: the showroom shows only cars a customer can rent.

## How it works

| File | Job |
|---|---|
| `config/showroom.php` | All media, viewpoints and hotspots |
| `app/Support/Showroom.php` | Finds the media of one vehicle and the modes it has |
| `resources/views/showroom.blade.php`, `public/css/showroom.css` | The room |
| `public/js/showroom.js` | Modes, buttons, keys, dragging, pinching, errors |
| `public/js/showroom/flat.js` | Exterior circle and photos. Needs no 3D support |
| `public/js/showroom/deep.js` | Panoramas, 360° video and the 3D model |
| `public/js/frames.js` | Loads numbered pictures, a few spread over the whole circle first. |

The only library is Three.js (MIT licence), in `public/vendor/three.min.js`. It contains just the parts used here and loads only when a visitor opens a panorama, the video or the 3D view. It is needed because drawing a panorama, a 360° film or a model correctly requires WebGL.

To update it, on any computer with Node.js, put this in `entry.js`:

```js
export { WebGLRenderer, Scene, PerspectiveCamera, Mesh, SphereGeometry, PlaneGeometry, MeshBasicMaterial, TextureLoader, VideoTexture, PMREMGenerator, Vector3, Quaternion, Euler, SRGBColorSpace, LinearFilter, EquirectangularReflectionMapping, NoToneMapping, ACESFilmicToneMapping, MathUtils } from "three";
export { GLTFLoader } from "three/addons/loaders/GLTFLoader.js";
export { HDRLoader } from "three/addons/loaders/HDRLoader.js";
export { MeshoptDecoder } from "three/addons/libs/meshopt_decoder.module.js";
```

```
npm install three esbuild
npx esbuild entry.js --bundle --minify --format=esm --outfile=three.min.js
```

**Keys:** arrows turn, `+` and `-` zoom, `0` resets, `F` opens full screen, `Esc` closes a note.
