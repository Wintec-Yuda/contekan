# Contekan: rencana satu halaman

Nama sementara. Cheatsheet kode pribadi: kebutuhan yang sama, dijawab di framework yang aku pakai.

## Masalah
Hal yang sama dicari berulang kali: sintaks artisan, relasi, export PDF. Jawabannya tersebar di dokumentasi, project lama, dan chat AI.

Berhasil jika:
- Kode yang dicari ketemu dan tersalin dalam 10 detik.
- Kodenya jalan setelah ditempel, tinggal ganti nama model dan kolom.

## Batasan
- Dipakai dan diisi satu orang. Isinya hanya yang benar-benar dipakai, tidak perlu lengkap.
- Gratis, tanpa database, tanpa login. Semua halaman statis.
- Saat tes, hanya dibuka kalau penyelenggara membolehkan catatan atau internet.
- Bukan tempat belajar dari nol, dan bukan pengganti dokumentasi resmi.
- Bedanya dengan Fondasi: Fondasi menjawab "sebaiknya bagaimana", Contekan menjawab "kodenya apa".

## Alur utama
- Mencari: buka -> ketik "pdf" atau pilih framework -> buka kartu -> salin.
- Menambah: kodenya jalan di project contoh -> tulis satu file kartu -> push.

## Framework
| Urutan | Framework    | Catatan                                                        |
| ------ | ------------ | -------------------------------------------------------------- |
| 1      | Laravel      | Blade masuk di sini, bukan framework sendiri                   |
| 2      | NestJS       |                                                                |
| 3      | Go           | Usul: Gin + GORM                                               |
| 4      | React        | Dasar yang juga berlaku di Next.js: komponen, state, form      |
| 5      | Next.js      | Hanya yang khas Next.js: routing, server component, server action |
| 6      | Vue          |                                                                |
| 7      | React Native | Dengan Expo                                                    |

Framework berikutnya baru dimulai setelah yang sebelumnya terasa enak dipakai.

## Isi satu kartu
Urutannya selalu sama. Bagian yang tidak perlu boleh dilewati.
1. Judul dan satu kalimat: untuk apa.
2. Perintah terminal, termasuk install package.
3. Kode, dipisah per file, dengan nama filenya.
4. Cara pakai: satu contoh pemanggilan.
5. Ingat: jebakan atau error yang sering muncul, maksimal 3.
6. Versi yang dites dan tautan dokumentasi resmi.

Aturan:
- Satu kartu satu kebutuhan. Kartu panjang tidak dipecah, karena setiap kartu punya daftar isi.
- Kode yang ditempel harus langsung jalan: baris use, route, dan halamannya ikut ditulis atau ditautkan ke kartu lain.
- Kode yang tidak langsung jelas diberi kotak Penjelasan di bawahnya, tertutup di awal. Isinya arti tiap bagian dengan contoh data, bukan teori.
- Satu cara saja per kartu, yaitu yang aku pakai.
- Kode harus sudah dijalankan di project contoh. Yang belum dites tidak ditayangkan.

## Data contoh yang dipakai semua kartu
Sama di semua framework, supaya gampang dibandingkan.
- categories 1 - n products (one to many)
- products n - n tags, lewat product_tag (many to many)
- products punya name, price, stock, image
- users punya role: admin, staff
- Laporan PDF dan Excel: daftar produk

## Versi pertama: 12 kartu Laravel
| No | File               | Isi                                                       |
| -- | ------------------ | --------------------------------------------------------- |
| 1  | cli                | Buat project, perintah artisan yang sering dipakai        |
| 2  | migration-seeder   | Tipe kolom, foreign key, ubah kolom, seeder, factory      |
| 3  | one-to-many        | hasMany, belongsTo, simpan, ambil dengan with()           |
| 4  | many-to-many       | Tabel pivot, attach, detach, sync, kolom tambahan di pivot |
| 5  | crud               | Route resource, controller, model                         |
| 6  | validation         | Form Request, aturan yang sering dipakai, pesan error     |
| 7  | list-query         | Pencarian, filter, urutkan, pagination                    |
| 8  | file-upload        | Simpan, tampilkan, ganti, hapus gambar                    |
| 9  | auth-roles         | Login, logout, middleware role                            |
| 10 | export-pdf         | View ke PDF: download dan tampil di browser               |
| 11 | export-excel       | Download Excel, dengan filter yang sama seperti daftarnya |
| 12 | blade              | Layout, komponen, form, tampilkan error, perulangan       |

## Layar
- Beranda: kotak pencarian dan daftar framework.
- Framework (/laravel): semua kartunya, dikelompokkan: Dasar, Database, Fitur, API, Tampilan.
- Kartu (/laravel/many-to-many): isi kartu, tombol salin di setiap kode, dan pindah ke framework lain untuk kebutuhan yang sama.
- Pencarian bisa dibuka dari mana saja dengan Cmd+K. Kalau kosong, tampilkan kata yang dicari dan daftar framework.
- Di layar lebar, daftar semua kartu ada di kiri dan isi kartu di kanan.
- Nyaman di laptop dan di ponsel. Tema bawaan gelap, bisa diganti terang dan pilihannya diingat.

## Teknis
- Next.js + MDX, pola yang sama seperti Fondasi. Halaman statis di GitHub Pages, terbit lewat push.
- Satu kartu = satu file: src/content/<framework>/<topic>.mdx.
- Nama topic sama di semua framework. Dari situ kartu antar framework tersambung otomatis.
- Data kartu (judul, ringkasan, kelompok, kata kunci, versi) ditulis di file kartunya sendiri, jadi menambah kartu tidak perlu menyentuh file lain.
- Kata kunci memuat istilah Indonesia dan Inggris, misalnya "unduh, download, cetak, pdf".
- Pencarian berjalan di browser dari indeks yang dibuat saat build.
- Project contoh per framework ada di examples/<framework>, terpisah dari build website.
- Nama di kode berbahasa Inggris, isi kartu berbahasa Indonesia.

## Urutan kerja
1. Project contoh Laravel, kerangka website, dan satu kartu: many-to-many. Selesai 2027-01-01.
2. 11 kartu Laravel sisanya. Selesai 2027-01-01.
3. Pencarian dan tombol pindah framework. Selesai 2027-01-01.
4. Dipakai latihan tes, lalu rapikan.
5. 16 kartu Laravel tambahan untuk tes, penjelasan di semua kartu, dan dicocokkan dengan Laravel 9. Selesai 2027-01-01.
6. 13 kartu Laravel lagi: bekal tes (soal logika, SQL, PHP dasar, urutan kerja) dan fitur yang sering diminta (persetujuan, policy, dashboard, Bootstrap, DataTables). Selesai 2027-01-01.
7. 10 kartu Laravel lagi: stok, booking, keranjang, riwayat, notifikasi, lupa password, dokumen, service, debug, dan plugin tampilan. Selesai 2027-01-01.
8. Grup "Tes coding" dihapus (urutan kerja, PHP dasar, soal logika, SQL dasar): fokusnya cheatsheet framework. 2027-01-01.
9. NestJS dengan topic yang sama. Ditunda: kode dan 25 draf kartu ada di laptop, belum di-commit, kartunya belum dicek di browser.

## Sudah diputuskan (2027-01-01)
- Laravel 13 dengan PHP 8.3 ke atas. Kode yang sama juga dites di Laravel 9, yang berbeda ditulis di kartunya.
- PDF: barryvdh/laravel-dompdf 3.1. Excel: maatwebsite/excel 4.0. Keduanya sudah dipakai di project contoh.
- Role: kolom role di users.
- Repo publik, karena GitHub Pages gratis hanya untuk repo publik.

## Belum sekarang
- Framework selain Laravel, versi bahasa Inggris, form untuk menambah kartu dari website, login, komentar.
- Kartu deploy. Daftar lengkap semua framework ada di docs/cards.md.

## Belum pasti
- Nama websitenya.
- Go: Gin + GORM atau yang lain.
