# 🚀 DaisyUI 5.3.8 Quick Start Guide

## ✅ Installation Complete!

Your Laravel 12 project now has:

- ✅ **Tailwind CSS 4.1.16**
- ✅ **DaisyUI 5.3.8**
- ✅ **FluxUI** (existing)
- ✅ **Prettier with Tailwind CSS plugin**

## 🎯 View the Demo

Visit the demo page to see DaisyUI in action:

```bash
npm run dev
```

Then open: **http://localhost:8000/daisyui-demo** or **http://127.0.0.1:8000/daisyui-demo**

## 📦 What Changed?

### 1. **package.json**

- Updated `tailwindcss` to v4.1.16
- Added `daisyui` v5.3.8
- Added `prettier` and `prettier-plugin-tailwindcss`

### 2. **resources/css/app.css**

- Added `@plugin "daisyui"` with full configuration
- Configured all 33 DaisyUI themes
- Maintained FluxUI compatibility

### 3. **Removed Files**

- ❌ `tailwind.config.js` (no longer needed in Tailwind v4)

### 4. **New Files Created**

- `.prettierrc` - Prettier configuration
- `DAISYUI_INTEGRATION_V5.md` - Full documentation
- `resources/views/daisyui-demo-v5.blade.php` - Demo page
- `routes/web.php` - Added demo route

## 🎨 Quick Usage Examples

### Using DaisyUI Components

```html
<!-- Button -->
<button class="btn btn-primary">Click Me</button>

<!-- Card -->
<div class="card bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title">Card Title</h2>
        <p>Card content</p>
        <div class="card-actions justify-end">
            <button class="btn btn-primary">Action</button>
        </div>
    </div>
</div>

<!-- Alert -->
<div role="alert" class="alert alert-success">
    <span>Success message!</span>
</div>

<!-- Form Input -->
<input type="text" placeholder="Type here" class="input input-bordered w-full" />

<!-- Select -->
<select class="select select-bordered w-full">
    <option disabled selected>Pick one</option>
    <option>Option 1</option>
    <option>Option 2</option>
</select>
```

### Theme Switching

Add to your HTML element:

```html
<html data-theme="light">
    <!-- or -->
    <html data-theme="dark">
        <!-- or -->
        <html data-theme="cupcake"></html>
    </html>
</html>
```

JavaScript theme switcher:

```javascript
function switchTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
}
```

## 🔧 Configuration

All configuration is in `resources/css/app.css`:

```css
@plugin 'daisyui' {
    themes:
        [ 'light',
        'dark',
        'cupcake',
        ...]; /* Choose themes */
    darktheme: 'dark';
    base: true; /* Apply base styles */
    styled: true; /* Apply component styles */
    utils: true; /* Add utility classes */
    prefix: ''; /* Add prefix to classes (optional) */
    logs: true; /* Show info in console */
    themeroot: ':root'; /* Root element for themes */
}
```

### Limiting Themes (Reduce Bundle Size)

To reduce CSS file size, only include themes you need:

```css
@plugin 'daisyui' {
    themes:
        [ 'light',
        'dark']; /* Only these two themes */
    darktheme: 'dark';
    base: true;
    styled: true;
    utils: true;
}
```

### Using Only DaisyUI Utilities

If you only want utility classes without base styles:

```css
@plugin 'daisyui' {
    themes: false;
    base: false;
    styled: false;
    utils: true;
}
```

## 🎭 Available Themes (33 total)

- light, dark, cupcake, bumblebee
- emerald, corporate, synthwave, retro
- cyberpunk, valentine, halloween, garden
- forest, aqua, lofi, pastel
- fantasy, wireframe, black, luxury
- dracula, cmyk, autumn, business
- acid, lemonade, night, coffee
- winter, dim, nord, sunset

## 🤝 Using with FluxUI

Both libraries work together seamlessly:

```html
<!-- FluxUI Component -->
<flux:button variant="primary">FluxUI Button</flux:button>

<!-- DaisyUI Component -->
<button class="btn btn-primary">DaisyUI Button</button>

<!-- You can use both in the same view -->
```

## 📝 Code Formatting

Format your code with Prettier:

```bash
# Format all files
npx prettier --write .

# Format specific files
npx prettier --write resources/views/**/*.blade.php
npx prettier --write resources/css/**/*.css
```

## 📚 Resources

- **DaisyUI Docs**: https://daisyui.com/docs/
- **Components**: https://daisyui.com/components/
- **Themes**: https://daisyui.com/docs/themes/
- **Tailwind CSS v4**: https://tailwindcss.com/docs
- **Full Integration Guide**: See `DAISYUI_INTEGRATION_V5.md`

## 🔥 Pro Tips

1. **Auto-format on save**: Install Prettier extension in VS Code
2. **Customize colors**: Override CSS variables in `@theme` block
3. **Prefix classes**: Use `prefix: "daisy-"` if you have conflicts
4. **Tree-shaking**: Only include themes you use to reduce bundle size
5. **Dark mode**: Use both `.dark` class and `data-theme="dark"` for best compatibility

## 🐛 Troubleshooting

**Classes not working?**

- Run `npm install`
- Restart dev server: `npm run dev`
- Clear browser cache
- Check that `@plugin "daisyui"` is in `app.css`

**Style conflicts?**

- Use DaisyUI's `prefix` option
- Check specificity in browser DevTools
- Ensure proper import order in `app.css`

**Theme not changing?**

- Verify `data-theme` attribute on HTML element
- Check browser console for errors
- Clear localStorage: `localStorage.clear()`

## 🎉 Next Steps

1. Explore the demo page: `/daisyui-demo`
2. Read full documentation: `DAISYUI_INTEGRATION_V5.md`
3. Browse DaisyUI components: https://daisyui.com/components/
4. Customize your theme colors in `app.css`
5. Start building amazing UIs!

---

**Happy coding! 🚀**

Need help? Check the full documentation or visit DaisyUI's website.
