# WashUp Laundry

WashUp Laundry adalah aplikasi Laravel dengan landing page publik dan dashboard untuk customer, admin, serta kurir. Customer dapat mengirim pesanan penjemputan dari dashboard; admin mengelola status pesanan dan penugasan kurir.

## Menjalankan aplikasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path .\database\database.sqlite)) { New-Item -ItemType File .\database\database.sqlite | Out-Null }
php artisan migrate
php artisan serve
```

Jalankan perintah dari folder yang berisi file `artisan`.

## Alur pesanan

Saat memesan, customer memilih untuk meminta penjemputan kurir atau mengantar pakaian sendiri. Untuk permintaan jemput, admin menugaskan kurir; kurir menekan **Mulai Jemput**, **Pakaian Sudah Dijemput**, lalu **Pakaian Tiba di Laundry** saat tiba di tempat laundry. Status perjalanan pulang ke laundry ditampilkan kepada customer dan admin, dan admin baru dapat menerima pesanan untuk diproses setelah kurir mengonfirmasi pakaian telah tiba. Setelah status laundry menjadi `finished`, admin memilih apakah kurir mengantar pakaian bersih atau customer mengambilnya sendiri. Untuk pengantaran kurir, kurir menekan **Mulai Antar** lalu **Tiba di Tujuan**. Admin dan customer melihat rute pada dashboard; ikon kurir bergerak sesuai tahap tersimpan dan dashboard memperbarui status setiap 10 detik. Visual ini adalah progres berbasis tahapan, bukan lokasi GPS. Customer dapat menghapus pesanan miliknya sendiri satu per satu, dan admin dapat menghapus setiap pesanan dari dashboard admin; penghapusan bersifat permanen.

## WhatsApp pemesanan

Atur `WASHUP_WHATSAPP_NUMBER` di `.env` ke nomor WhatsApp bisnis dalam format internasional tanpa tanda `+` atau spasi, misalnya `6281234567890`. Jika nomor belum diisi, formulir akan memberi tahu bahwa pemesanan belum dikonfigurasi.

Form landing page publik tetap menyiapkan permintaan penjemputan melalui WhatsApp. Harga dan estimasi pada landing page adalah contoh. Sesuaikan isinya sebelum digunakan untuk pelanggan.

## Catatan data lama

Fitur CV, pelanggan, akun admin, dan pertanyaan sudah dilepas dari kode aplikasi. Riwayat migrasi lama dipertahankan agar database lokal dan data yang sudah ada tidak dihapus.
