# AFRICAR website

Plain HTML, CSS and JavaScript pages, served by Laravel 12 with a MySQL/MariaDB database. There is no npm install and no build step. The only JavaScript library is Three.js, for the 360° showroom, and it is already in `public/vendor/`.

## Start the preview

1. Start MySQL in the XAMPP Control Panel.
2. Open a terminal in this folder and run:

   ```
   C:\xampp\php\php.exe artisan serve --port=8010
   ```
3. Open http://127.0.0.1:8010

First time on another computer: create empty databases named `africar` and `africar_test`, then run `composer setup`.

## Where things are

| To change | Open |
|---|---|
| Colours, type, buttons, search form | `public/css/base.css` |
| Homepage, inner page and showroom styles | `public/css/home.css`, `public/css/inner.css`, `public/css/showroom.css` |
| Booking pages and booking desk | [docs/BOOKING.md](docs/BOOKING.md), `public/css/book.css`, `public/css/staff.css` |
| Extras and their prices | `config/extras.php` |
| Menu, header and search form on every page | `public/js/site.js` |
| Homepage fleet row | `public/js/home.js` |
| 360° showroom | `config/showroom.php`, and [docs/SHOWROOM.md](docs/SHOWROOM.md) for adding a vehicle |
| Page content | `resources/views/` |
| Photos, descriptions and licences | `config/photos.php` |
| Phone, address, services, clients and VAT | `config/africar.php` |
| Prices and number of cars | The booking desk: http://127.0.0.1:8010/staff |
| Other vehicle data | `database/seeders/DatabaseSeeder.php`, then run `php artisan db:seed`. It never overwrites prices changed at the desk |
| Search rules | `app/Support/Trip.php` |

## Test

`C:\xampp\php\php.exe artisan test` uses the separate `africar_test` database.

Project documents are in `docs/`. This preview takes booking requests on this computer only. It takes no payments and is not connected to africar.rw.
