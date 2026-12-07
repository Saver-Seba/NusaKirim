NUSAKIRIM BAB 10 - Halaman Publik + CRUD Pengiriman + Cetak PDF
===============================================================

CARA INSTALL (lanjutan dari BAB 9):
1. Gunakan project nusakirim dari BAB 9 (C:\laragon\www\nusakirim)
2. Salin semua file dari zip ini ke folder yang sesuai
3. Jalankan: composer require barryvdh/laravel-dompdf
4. php artisan migrate (membuat tabel tb_pengiriman)
5. php artisan serve
6. Buka: http://127.0.0.1:8000       (halaman publik)
         http://127.0.0.1:8000/jalur (admin jalur - dari BAB 9)
         http://127.0.0.1:8000/pengiriman (admin pengiriman)
         http://127.0.0.1:8000/pengiriman/cetak (cetak PDF)
