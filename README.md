### Toggle Switch Field for Laravel Nova 5

For Toggle Switch Field for Nova 3 go to
https://github.com/naifalshaye/toggle-switch

## Features:
 - Set custom color using hex color code.
 - Toggle in Index and details to update value instead of icons. Default (true).
 - Allow multiple toggles in same resource.
 - Allow Disabled toggle (readonly) with Gray color.

### Requirements
- PHP 8.2 or higher
- Laravel 12 or 13
- Laravel Nova 5

For Nova 4 use the 2.x releases (2.0.1 or later).

## Installation

You can install the package into a Laravel app that uses Nova via composer:

```bash
composer require naif/toggle-switch-field
```

## Upgrading from 2.x

- 3.0 needs PHP 8.2 or higher, Laravel 12 or 13 and Nova 5. Nova 4 apps stay on 2.x.
- Since 2.0.1 a toggle only saves when the user may update the resource (the `update` method of its policy).
  The index and detail toggles are shown disabled when the policy says no. Toggles nested in third-party tab
  packages can get a 403 when the policy denies the update. Nova's own panels and tabs work.

## Usage

Table column migration
```
$table->boolean('toggle')->default(true);
```

#### * Make toggle fields mass assignable in Model ($fillable, or not in $guarded)

Add the field to Nova Resource
```
  public function fields(NovaRequest $request)
    {
        return [
           ToggleSwitchField::make('Toggle','toggle')
                ->color('#3AB95A')
                ->indexToggle(false)
                ->detailToggle(false),
        ];
    }
```

The index and detail toggles save right away through Nova's API middleware, so the user must be logged in
to Nova. They only change a `ToggleSwitchField` the user can see that is not `readonly()`.

## Screenshots
#### Custom hex color code
<img src="screenshots/img.png" width="150"><br>
<img src="screenshots/index.png" width="400"><br>
<img src="screenshots/index-dark.png" width="400"><br>
<img src="screenshots/details-form.png" width="400"><br>
<img src="screenshots/index-dark.png" width="400"><br>

## Building the assets

```bash
composer install   # installs laravel/nova-devtool, needs your Nova credentials
npm install
npm run prod
```

## Support:
naif@naif.io

https://naif.io

Bug Tracker:

https://github.com/naifalshaye/toggle-switch-field/issues

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
