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
| transaction      | Simpan ke beberapa tabel, batal semua kalau gagal, kunci stok | 2       | 2      | 2  |
| report-query     | Total, jumlah per bulan, join, group by                      | 2       | 2      | 2  |
| api-json         | Bentuk respons, status code, format error                    | 2       | 2      | 2  |
| api-token        | Login API dengan token: Sanctum atau JWT                     | 2       | 2      | 2  |
| import-excel     | Baca file, validasi per baris, laporkan yang gagal           | 2       | 2      | 2  |
| send-email       | Template email dan lampiran                                  | 2       | 2      | 2  |
| queue-schedule   | Kerjaan di belakang layar dan jadwal harian                  | 2       | 2      | 2  |
| call-api         | Panggil API lain, timeout, tangani gagal                     | 2       | 2      | 2  |
| testing          | Tes endpoint dan database                                    | 2       | 2      | 2  |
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
