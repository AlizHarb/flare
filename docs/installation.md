# Installation

Getting started with Flare is a breeze. Follow these simple steps to integrate beautiful toast notifications into your Laravel application.

## Requirements

| Requirement   | Version           |
| :------------ | :---------------- |
| **PHP**       | `^8.3`             |
| **Laravel**   | `^12.0` or `^13.0` |
| **Livewire**  | `^3.5` or `^4.0`   |
| **Alpine.js** | 3.x               |
| **Tailwind**  | 4.x               |

## Step 1: Install via Composer

Require the package using Composer:

```bash
composer require alizharb/flare
```

## Step 2: Publish Assets

Publish the Flare assets so the required CSS and JavaScript are available to your application:

```bash
php artisan vendor:publish --tag=flare-assets
```

## Step 3: Add to Layout

Add the Flare styles, component, and scripts to your main layout file. This is usually located at `resources/views/components/layouts/app.blade.php`.

Keep Livewire's styles/scripts in place as well.

```html
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- ... -->
        @livewireStyles
        @flareStyles
    </head>
    <body class="font-sans antialiased">
        {{ $slot }}

        <x-flare::toasts />

        @livewireScripts
        @flareScripts
    </body>
</html>
```

> [!TIP]
> If you update the package and assets do not refresh, republish them with `php artisan vendor:publish --tag=flare-assets --force`.

## Troubleshooting

If toasts do not appear:

- Make sure the Flare assets are published: `php artisan vendor:publish --tag=flare-assets`
- Make sure your layout includes `@flareStyles` in the `<head>` and `@flareScripts` before `</body>`
- Make sure `<x-flare::toasts />` is present in your layout
- Make sure Livewire is installed and its `@livewireStyles` / `@livewireScripts` directives are present
- Clear compiled views after changes: `php artisan view:clear`
- If you customized published assets, rebuild them with `npm run build`

## Customizing Styles (Optional)

If you need to customize the default look and feel (and are not using a pre-built theme), you can publish the views and CSS assets.

### 1. Publish Views & CSS

```bash
php artisan vendor:publish --tag=flare-views
```

### 2. Import CSS

Import the Flare CSS in your application's main stylesheet (e.g., `resources/css/app.css`):

```css
@import "tailwindcss";

/* ... other imports ... */

@import "./vendor/flare/flare.css";
```

### 3. Rebuild Assets

Run your build process to compile the new styles:

```bash
npm run build
```
