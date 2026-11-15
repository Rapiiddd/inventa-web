Jika menggunakan backend Laravel (php artisan serve), server default hanya menerima koneksi dari 127.0.0.1. 
Agar HP atau emulator bisa mengaksesnya, jalankan backend dengan:
php artisan serve --host=0.0.0.0 --port=8000