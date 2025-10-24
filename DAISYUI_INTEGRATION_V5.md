# DaisyUI 5.3.8 + Tailwind CSS 4.1 Integration Guide

## 📋 Overview

This Laravel 12 starter kit now includes:

- **Tailwind CSS 4.1.16** (Latest version with CSS-based configuration)
- **DaisyUI 5.3.8** (Latest component library)
- **FluxUI** (Premium UI components)
- **Prettier with Tailwind CSS plugin** for code formatting

## 🎯 Key Features

### ✅ What's Integrated

1. **Tailwind CSS v4 CSS-native configuration** - No more `tailwind.config.js`
2. **DaisyUI 5.3.8** with all 33 themes available
3. **FluxUI components** working alongside DaisyUI
4. **Prettier with Tailwind CSS plugin** for automatic class sorting
5. **Dark mode support** for both FluxUI and DaisyUI

### 🔧 Configuration Location

All configuration is now in **CSS files**, following Tailwind CSS v4 best practices:

**File:** `resources/css/app.css`

```css
@import 'tailwindcss';
@import '../../vendor/livewire/flux/dist/flux.css';

/* DaisyUI Plugin Configuration */
@plugin 'daisyui' {
    themes:
        [ 'light',
        'dark',
        ...all 33 themes];
    darktheme: 'dark';
    base: true;
    styled: true;
    utils: true;
    prefix: '';
    logs: true;
    themeroot: ':root';
}
```

## 🚀 Usage

### Using DaisyUI Components

DaisyUI components work out of the box. Here are some examples:

#### Button Examples

```html
<!-- Primary Button -->
<button class="btn btn-primary">Primary Button</button>

<!-- Outline Button -->
<button class="btn btn-outline">Outline Button</button>

<!-- Ghost Button -->
<button class="btn btn-ghost">Ghost Button</button>

<!-- Loading Button -->
<button class="btn btn-primary loading">Loading...</button>
```

#### Card Example

```html
<div class="card bg-base-100 w-96 shadow-xl">
    <figure><img src="/image.jpg" alt="Album" /></figure>
    <div class="card-body">
        <h2 class="card-title">Card Title</h2>
        <p>Card description goes here</p>
        <div class="card-actions justify-end">
            <button class="btn btn-primary">Buy Now</button>
        </div>
    </div>
</div>
```

#### Alert Example

```html
<div role="alert" class="alert alert-info">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-6 w-6 shrink-0 stroke-current">
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        ></path>
    </svg>
    <span>Information message</span>
</div>
```

#### Form Input Example

```html
<label class="form-control w-full max-w-xs">
    <div class="label">
        <span class="label-text">What is your name?</span>
    </div>
    <input type="text" placeholder="Type here" class="input input-bordered w-full max-w-xs" />
    <div class="label">
        <span class="label-text-alt">Alt label</span>
    </div>
</label>
```

### Using with FluxUI

FluxUI components continue to work as expected. You can mix both libraries:

```html
<!-- FluxUI Component -->
<flux:button variant="primary">FluxUI Button</flux:button>

<!-- DaisyUI Component -->
<button class="btn btn-primary">DaisyUI Button</button>
```

### Theme Switching

DaisyUI comes with 33 themes. To use a specific theme:

```html
<!-- Add data-theme attribute to html or any parent element -->
<html data-theme="cupcake"></html>
```

Or switch themes dynamically with JavaScript:

```html
<select class="select select-bordered" onchange="document.documentElement.setAttribute('data-theme', this.value)">
    <option value="light">Light</option>
    <option value="dark">Dark</option>
    <option value="cupcake">Cupcake</option>
    <option value="bumblebee">Bumblebee</option>
    <option value="emerald">Emerald</option>
    <option value="corporate">Corporate</option>
    <option value="synthwave">Synthwave</option>
    <option value="retro">Retro</option>
    <option value="cyberpunk">Cyberpunk</option>
    <!-- ...more themes -->
</select>
```

## 🎨 Customization

### Customizing DaisyUI Themes

You can customize DaisyUI color variables in your CSS:

```css
@theme {
    /* Override DaisyUI primary color */
    --color-primary: oklch(65.69% 0.196 275.75);
    --color-primary-content: oklch(100% 0 0);

    /* Override secondary color */
    --color-secondary: oklch(74.8% 0.26 183.61);
    --color-secondary-content: oklch(100% 0 0);
}
```

### Limiting Themes (Reduce Bundle Size)

To include only specific themes, update `app.css`:

```css
@plugin 'daisyui' {
    themes:
        [ 'light',
        'dark',
        'cupcake']; /* Only include these themes */
    darktheme: 'dark';
    base: true;
    styled: true;
    utils: true;
}
```

### Disabling DaisyUI Base Styles

If you want to use only DaisyUI utilities without base styles:

```css
@plugin 'daisyui' {
    themes: false;
    base: false;
    styled: false;
    utils: true;
}
```

## 📝 Available DaisyUI Components

DaisyUI 5.3.8 includes 50+ components:

### Actions

- Button, Dropdown, Modal, Swap, Theme Controller

### Data Display

- Accordion, Avatar, Badge, Card, Carousel, Chat Bubble, Collapse, Countdown, Diff, Kbd, Stat, Table, Timeline

### Data Input

- Checkbox, File Input, Radio, Range, Rating, Select, Text Input, Textarea, Toggle

### Layout

- Artboard, Divider, Drawer, Footer, Hero, Indicator, Join, Mask, Stack

### Navigation

- Breadcrumbs, Bottom Navigation, Link, Menu, Navbar, Pagination, Steps, Tab

### Feedback

- Alert, Loading, Progress, Radial Progress, Skeleton, Toast, Tooltip

### Mockup

- Browser, Code, Phone, Window

## 🔨 Development Commands

```bash
# Start development server
npm run dev

# Build for production
npm run build

# Format code with Prettier
npx prettier --write resources/**/*.{css,js,blade.php}
```

## 📚 Resources

- [DaisyUI Documentation](https://daisyui.com/docs/)
- [DaisyUI Components](https://daisyui.com/components/)
- [DaisyUI Themes](https://daisyui.com/docs/themes/)
- [Tailwind CSS v4 Documentation](https://tailwindcss.com/docs)
- [FluxUI Documentation](https://flux.laravel.com/docs)

## ⚠️ Important Notes

1. **No tailwind.config.js**: Tailwind CSS v4 uses CSS-based configuration
2. **Plugin configuration**: All plugins including DaisyUI are configured in CSS
3. **Theme compatibility**: Both FluxUI and DaisyUI can coexist
4. **Prefix option**: You can add a prefix to DaisyUI classes if needed to avoid conflicts

## 🐛 Troubleshooting

### DaisyUI classes not working?

1. Make sure you've run `npm install`
2. Restart your dev server: `npm run dev`
3. Clear your browser cache
4. Check that the `@plugin "daisyui"` line is in your `app.css`

### Style conflicts between FluxUI and DaisyUI?

- Use DaisyUI's `prefix` option to namespace components
- Or use FluxUI components in most places and DaisyUI only where needed

### Dark mode not working?

- Ensure the `.dark` class or `data-theme="dark"` is applied to your HTML element
- Check that both FluxUI and DaisyUI dark mode configurations are set

## 🎉 Example Implementation

Check `resources/views/daisyui-demo.blade.php` for a comprehensive example of DaisyUI components in action.

---

**Version Information:**

- Tailwind CSS: 4.1.16
- DaisyUI: 5.3.8
- Laravel: 12
- FluxUI: Integrated
- Last Updated: October 24, 2025
