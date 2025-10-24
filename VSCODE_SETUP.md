# VS Code Setup & Formatting

## Ekstensi yang Direkomendasikan

Ketika membuka project ini, VS Code akan menyarankan untuk menginstall ekstensi berikut:

### Wajib (untuk formatting):

1. **Blade Formatter** (`shufo.vscode-blade-formatter`) - Format file `.blade.php`
2. **Prettier** (`esbenp.prettier-vscode`) - Format JS, CSS, JSON
3. **Tailwind CSS IntelliSense** (`bradlc.vscode-tailwindcss`) - Autocomplete Tailwind classes

### Direkomendasikan:

4. **PHP Intelephense** (`bmewburn.vscode-intelephense-client`) - PHP intellisense
5. **Laravel Extra Intellisense** (`amiralizadeh9480.laravel-extra-intellisense`)
6. **Laravel Blade** (`onecentlin.laravel-blade`) - Blade syntax highlighting
7. **Livewire VSCode** (`cierra.livewire-vscode`) - Livewire support
8. **Alpine.js IntelliSense** (`adrianwilczynski.alpine-js-intellisense`)

## Format on Save

Format on save sudah diaktifkan di `.vscode/settings.json` untuk:

- ✅ Blade files (`.blade.php`) → Blade Formatter
- ✅ JavaScript (`.js`) → Prettier
- ✅ CSS (`.css`) → Prettier
- ✅ JSON (`.json`) → Prettier
- ✅ Markdown (`.md`) → Prettier
- ❌ PHP (`.php`) → Gunakan Laravel Pint manual

## Formatter per File Type

| File Type    | Formatter             | Auto Format |
| ------------ | --------------------- | ----------- |
| `.blade.php` | Blade Formatter       | ✅ Yes      |
| `.php`       | Laravel Pint (manual) | ❌ No       |
| `.js`        | Prettier              | ✅ Yes      |
| `.css`       | Prettier              | ✅ Yes      |
| `.json`      | Prettier              | ✅ Yes      |
| `.md`        | Prettier              | ✅ Yes      |

## Cara Kerja

### Blade Files

1. Ketika save file `.blade.php`, Blade Formatter akan:
    - Format indentasi (4 spaces)
    - Wrap attributes jika melebihi 120 karakter
    - **Sort Tailwind CSS classes** secara otomatis
    - Trim trailing whitespace

### JavaScript & CSS

1. Ketika save file `.js` atau `.css`, Prettier akan:
    - Format dengan style guide yang konsisten
    - Sort Tailwind classes (via `prettier-plugin-tailwindcss`)

### PHP Files

PHP files **tidak** auto-format. Gunakan Laravel Pint secara manual:

```bash
# Format semua file
composer pint

# Format hanya file yang berubah
composer pint:dirty
```

## Konfigurasi

### Blade Formatter

File: `.bladeformatterrc.json`

```json
{
    "indentSize": 4,
    "wrapLineLength": 120,
    "sortTailwindcssClasses": true
}
```

### Prettier

File: `.prettierrc`

```json
{
    "printWidth": 120,
    "tabWidth": 4,
    "plugins": ["prettier-plugin-tailwindcss"]
}
```

### VS Code

File: `.vscode/settings.json`

- Editor: Format on save enabled
- Blade: Use Blade Formatter
- JS/CSS/JSON: Use Prettier
- PHP: Disabled (use Pint)

## Troubleshooting

### Blade files tidak ter-format saat save?

1. **Install Blade Formatter extension**:
    - Press `Ctrl+Shift+X`
    - Search: "Blade Formatter"
    - Install: `shufo.vscode-blade-formatter`

2. **Reload VS Code**:
    - Press `Ctrl+Shift+P`
    - Type: "Reload Window"

3. **Check settings**:
    - Press `Ctrl+Shift+P`
    - Type: "Open Settings (JSON)"
    - Verify `editor.formatOnSave` is `true`

### Prettier tidak bekerja?

1. **Install Prettier extension**:
    - Press `Ctrl+Shift+X`
    - Search: "Prettier"
    - Install: `esbenp.prettier-vscode`

2. **Verify Prettier is default formatter**:
    ```json
    "[javascript]": {
        "editor.defaultFormatter": "esbenp.prettier-vscode"
    }
    ```

### Tailwind classes tidak sorted?

1. Ensure `prettier-plugin-tailwindcss` installed:

    ```bash
    npm install -D prettier-plugin-tailwindcss
    ```

2. Verify `.prettierrc` has plugin configured

## Manual Formatting

### Format specific file

```bash
# Blade file (gunakan Blade Formatter extension di VS Code)
# Atau manual: Ctrl+Shift+P → "Format Document"

# JavaScript/CSS
npm run format

# PHP
composer pint
```

### Format all files

```bash
# JavaScript/CSS
npm run format

# PHP
composer pint

# Blade files: Format satu per satu di VS Code
```

## Scripts NPM

```bash
# Format JS/CSS files
npm run format

# Check formatting tanpa mengubah
npm run format:check
```

## Scripts Composer

```bash
# Format semua PHP files
composer pint

# Format hanya file yang berubah (git dirty)
composer pint:dirty
```

## Tips

1. **Save shortcut**: `Ctrl+S` akan otomatis format file (kecuali PHP)
2. **Format command**: `Ctrl+Shift+P` → "Format Document"
3. **Format selection**: `Ctrl+K Ctrl+F`
4. **Organize imports**: Otomatis saat save (jika ada)
