# Daftar kartu

Usulan. Yang tidak pernah dipakai dicoret saja, yang kurang ditambah saat ketemu di kerjaan.
Nama file yang sama berarti kebutuhan yang sama, jadi kartunya bisa dibandingkan antar framework.

## Backend
Tahap 1 dikerjakan dulu, tahap 2 setelah tahap 1 terasa enak dipakai. Tanda - berarti tidak perlu.

| File             | Isi                                                          | Laravel | NestJS | Go |
| ---------------- | ------------------------------------------------------------ | ------- | ------ | -- |
| cli              | Buat project, perintah yang sering dipakai                   | selesai | 1      | 1  |
| migration-seeder | Tipe kolom, foreign key, ubah kolom, data awal               | selesai | 1      | 1  |
| one-to-many      | Relasi, simpan, ambil sekalian                               | selesai | 1      | 1  |
| many-to-many     | Pivot, attach, sync, form centang                            | selesai | 1      | 1  |
| crud             | Route, controller, simpan, ubah, hapus                       | selesai | 1      | 1  |
| validation       | Aturan yang sering dipakai, pesan error                      | selesai | 1      | 1  |
| list-query       | Pencarian, filter, urutkan, pagination                       | selesai | 1      | 1  |
| file-upload      | Simpan, tampilkan, ganti, hapus gambar                       | selesai | 1      | 1  |
| auth-roles       | Login dan batasi halaman atau endpoint per role              | selesai | 1      | 1  |
| export-pdf       | Download dan tampil di browser                               | selesai | 1      | 1  |
| export-excel     | Download dengan filter yang sama seperti daftarnya           | selesai | 1      | 1  |
| blade            | Layout, komponen, form, tampilkan error                      | selesai | -      | -  |
| transaction      | Simpan ke beberapa tabel, batal semua kalau gagal, kunci stok | selesai | 2      | 2  |
| report-query     | Total, jumlah per bulan, join, group by                      | selesai | 2      | 2  |
| api-json         | Bentuk respons, status code, format error                    | selesai | 2      | 2  |
| api-token        | Login API dengan token: Sanctum atau JWT                     | selesai | 2      | 2  |
| import-excel     | Baca file, validasi per baris, laporkan yang gagal           | selesai | 2      | 2  |
| send-email       | Template email dan lampiran                                  | selesai | 2      | 2  |
| queue-schedule   | Kerjaan di belakang layar dan jadwal harian                  | selesai | 2      | 2  |
| call-api         | Panggil API lain, timeout, tangani gagal                     | selesai | 2      | 2  |
| testing          | Tes endpoint dan database                                    | selesai | 2      | 2  |
| query            | Cari, saring, ubah data                                      | selesai | 2      | 2  |
| soft-delete      | Hapus sementara, kembalikan                                  | selesai | 2      | 2  |
| helpers          | Format tanggal, rupiah, teks, olah array                     | selesai | 2      | 2  |
| common-errors    | Pesan error, penyebab, perbaikan                             | selesai | 2      | 2  |
| dynamic-rows     | Form dengan baris barang yang bisa ditambah                  | selesai | -      | -  |
| fetch-ajax       | Dropdown bertingkat, kirim JSON dari JavaScript              | selesai | -      | -  |
| laravel-versions | Beda Laravel 9 dan yang baru                                 | selesai | -      | -  |
| start-test       | Dari soal jadi tabel, urutan kerja, Git, sebelum dikirim     | selesai | -      | -  |
| php-basics       | Array, tanda, fungsi, class                                  | selesai | -      | -  |
| logic            | FizzBuzz, prima, palindrom, urutkan, terbilang               | selesai | -      | -  |
| sql              | Join, group by, subquery, peringkat                          | selesai | -      | -  |
| routes-request   | Parameter, grup, membaca input, bentuk jawaban               | selesai | 2      | 2  |
| other-relations  | One to One, bertingkat, lewat tabel lain, polymorphic        | selesai | 2      | 2  |
| model-features   | Accessor, mutator, scope, event                              | selesai | -      | -  |
| register-password | Daftar akun, ganti password                                 | selesai | 2      | 2  |
| policy           | Hanya pemilik yang boleh                                     | selesai | 2      | 2  |
| approval         | Pengajuan: menunggu, disetujui, ditolak                      | selesai | 2      | 2  |
| dashboard-chart  | Filter tanggal, angka ringkasan, grafik                      | selesai | -      | -  |
| bootstrap-modal  | Layout Bootstrap, tambah dan ubah di modal                   | selesai | -      | -  |
| datatables       | Tabel dengan data dari server                                | selesai | -      | -  |
| stock-history    | Kartu stok: masuk, keluar, sisa                              | selesai | -      | -  |
| booking          | Pesan ruangan, tolak jadwal bentrok                          | selesai | -      | -  |
| cart             | Keranjang di session sampai jadi pesanan                     | selesai | -      | -  |
| activity-log     | Siapa mengubah apa, otomatis lewat trait                     | selesai | -      | -  |
| notifications    | Lonceng dan daftar notifikasi                                | selesai | -      | -  |
| forgot-password  | Tautan lewat email, password baru                            | selesai | -      | -  |
| documents        | Banyak file, file rahasia, unduh oleh pemilik                | selesai | -      | -  |
| service-repository | Letak kode, service, repository, bind                        | selesai | -      | -  |
| debug-speed      | dd, log, N+1, cache, index                                   | selesai | -      | -  |
| ui-plugins       | SweetAlert2, Select2, toast                                  | selesai | -      | -  |
| deploy           | Perintah saat rilis, cache, izin folder                      | 2       | 2      | 2  |

## Frontend

| File              | Isi                                                 | React | Next.js | Vue | React Native |
| ----------------- | --------------------------------------------------- | ----- | ------- | --- | ------------ |
| cli               | Buat project, perintah yang sering dipakai          | 1     | 1       | 1   | 1            |
| component         | Props, children atau slot, event ke induk           | 1     | -       | 1   | -            |
| state             | State, nilai turunan, efek samping                  | 1     | -       | 1   | -            |
| routing           | Halaman, parameter, pindah halaman                  | -     | 1       | 1   | 1            |
| fetch-data        | Ambil data, loading, kosong, error                  | 1     | 1       | 1   | 1            |
| form              | Input, validasi, tombol saat menyimpan, error server | 1     | 1       | 1   | 1            |
| data-list         | Daftar atau tabel, pencarian, pagination            | 1     | 1       | 1   | 1            |
| auth              | Login, simpan sesi, lindungi halaman                | -     | 1       | 1   | 1            |
| file-upload       | Pilih, pratinjau, kirim gambar                      | 2     | 2       | 2   | 2            |
| shared-state      | Data yang dipakai banyak komponen                   | 2     | -       | 2   | 2            |
| server-components | Kapan server, kapan client, server action, cache    | -     | 1       | -   | -            |
| route-handler     | Endpoint API di dalam Next.js                       | -     | 2       | -   | -            |
| push-notification | Izin, token, kirim, buka layar yang tepat           | -     | -       | -   | 2            |
| build-release     | Build APK dan update                                | -     | -       | -   | 2            |
