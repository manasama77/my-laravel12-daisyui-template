# Theme Management - DaisyUI + FluxUI Integration

## Overview

Sistem tema ini mengintegrasikan DaisyUI (menggunakan `data-theme` attribute) dengan FluxUI (menggunakan class `dark`), dengan Livewire dan Alpine.js untuk interaktivitas.

## Cara Kerja

### 1. JavaScript (app.js)

File `resources/js/app.js` menangani:

- Inisialisasi tema saat halaman dimuat (`DOMContentLoaded`)
- **Re-inisialisasi tema setelah Livewire navigation** (`livewire:navigated`)
- Menyimpan preferensi tema di localStorage
- Menerapkan perubahan tema ke HTML element:
    - **DaisyUI**: Menggunakan `data-theme="lofi"` (light) atau `data-theme="black"` (dark)
    - **FluxUI**: Menambahkan/menghapus class `dark`
- Mendengarkan perubahan system theme (prefers-color-scheme)
- Mencegah duplikasi event listener dengan flag

**Penting**: Event `livewire:navigated` memastikan tema tetap diterapkan saat navigasi SPA Livewire (wire:navigate).

### 2. Alpine.js Component (appearance.blade.php)

Komponen `resources/views/livewire/settings/appearance.blade.php`:

- Menggunakan Alpine.js untuk state management lokal
- Memanggil fungsi `window.getStoredTheme()` untuk mendapatkan tema tersimpan
- Memanggil `window.setTheme(value)` saat tema berubah
- Tidak menggunakan `$flux.appearance` lagi

### 3. Layout Files

Semua layout files telah diperbarui:

- Menghapus hardcoded `class="dark"` atau `data-theme="lofi"`
- Membiarkan JavaScript menangani pengaturan tema dinamis
- Menghapus `@fluxAppearance` directive

## Pilihan Tema

1. **Light**: Menggunakan `data-theme="lofi"` (DaisyUI light theme)
2. **Dark**: Menggunakan `data-theme="black"` (DaisyUI dark theme)
3. **System**: Mengikuti preferensi sistem operasi pengguna

## Kustomisasi

### Mengubah Tema DaisyUI

Edit di `resources/js/app.js`, fungsi `applyTheme()`:

```javascript
// Untuk dark mode
htmlElement.setAttribute('data-theme', 'black'); // Ganti dengan tema DaisyUI lain

// Untuk light mode
htmlElement.setAttribute('data-theme', 'lofi'); // Ganti dengan tema DaisyUI lain
```

### Menambah Tema DaisyUI Baru

1. Tambahkan tema di `resources/css/app.css`:

```css
@plugin "daisyui" {
    themes:
        [ 'lofi',
        'black',
        'cupcake']; // Tambah tema baru
}
```

2. Update logic di `app.js` sesuai kebutuhan

## Testing

Untuk menguji:

1. Buka Settings > Appearance
2. Pilih Light/Dark/System
3. Periksa:
    - localStorage menyimpan preferensi (`theme` key)
    - HTML element memiliki attribute `data-theme` yang sesuai
    - HTML element memiliki/tidak memiliki class `dark`
    - Komponen DaisyUI dan FluxUI menggunakan styling yang benar

## Browser DevTools

Inspeksi `<html>` element:

```html
<!-- Light Mode -->
<html lang="en" data-theme="lofi">
    <!-- Dark Mode -->
    <html lang="en" data-theme="black" class="dark"></html>
</html>
```

## Troubleshooting

**Tema tidak berubah?**

- Pastikan `npm run build` sudah dijalankan
- Clear localStorage browser
- Hard refresh (Ctrl+Shift+R)

**FluxUI components tidak mengikuti tema?**

- Periksa apakah class `dark` diterapkan dengan benar
- Periksa CSS custom variant di `app.css`

**DaisyUI components tidak mengikuti tema?**

- Periksa apakah `data-theme` attribute ada di HTML element
- Periksa konfigurasi tema di `app.css`
