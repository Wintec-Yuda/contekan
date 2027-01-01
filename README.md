# Contekan

Cheatsheet kode pribadi per framework. Rencananya di `docs/plan.md`.

Online: https://wintec-yuda.github.io/contekan/. Setiap push ke `main` diterbitkan otomatis lewat GitHub Pages.

```bash
npm install
npm run dev # http://localhost:4200
```

## Menambah kartu

1. Tulis kodenya di `examples/<framework>` dan pastikan tesnya lulus.
2. Buat `src/content/<framework>/<topic>.mdx`, diawali `export const card = { ... }`. Contoh: `src/content/laravel/many-to-many.mdx`. Kartu langsung muncul, tidak ada daftar lain yang perlu diubah.
3. Pakai nama topic yang sama di semua framework untuk kebutuhan yang sama.

Setiap blok kode selain `bash` dan `ini` wajib punya `title="alamat/file"`. Kalau judulnya bukan alamat file, tambahkan `from="alamat/file"`. Kode khusus versi lama diberi `version="9"` dan tidak dicek.

Kode yang tidak langsung jelas diberi `<Explain title="pertanyaannya">` tepat di bawahnya.

`npm run check:cards` mencocokkannya dengan project contoh, dan ikut berjalan saat build.

## Pemeriksaan

```bash
npm test && npm run lint && npm run typecheck && npm run build
```

Project contoh Laravel:

```bash
cd examples/laravel
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan test
```

Nama di kode berbahasa Inggris. Komentar dan isi kartu berbahasa Indonesia.
