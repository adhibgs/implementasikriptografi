# Simulasi CRUD MySQL dengan Kriptografi Simetris Stream XOR

Aplikasi web sederhana berbasis **PHP Native** dan **MySQL** untuk mensimulasikan proses **CRUD** (Create, Read, Update, Delete) dengan mengamankan data sensitif menggunakan algoritma kriptografi simetris **Stream XOR**.

## Cara Kerja Kriptografi (Stream XOR)
Stream XOR bekerja dengan melakukan operasi logika XOR (`^`) pada setiap karakter plaintext terhadap karakter kunci (*key*) secara berulang (*repeating key stream*).

Karena hasil mentah operasi XOR dapat menghasilkan karakter non-printable yang berisiko merusak query/penyimpanan database, aplikasi ini menambahkan encoding **Base64**:
* **Enkripsi (Create & Update):** `Plaintext` -> `Stream XOR` -> `Base64 Encode` -> Simpan ke MySQL.
* **Dekripsi (Read):** Ambil dari MySQL -> `Base64 Decode` -> `Stream XOR` -> `Plaintext`.

## Struktur File
* `koneksi.php` : Konfigurasi koneksi PHP ke database MySQL.
* `crypto.php` : Implementasi fungsi `streamXor()`, `encryptData()`, dan `decryptData()`.
* `index.php` : Antarmuka web dan logika CRUD (menampilkan ciphertext asli dari database berdampingan dengan plaintext hasil dekripsi).
* `db_kripto_xor.sql` : File dump struktur database MySQL.

## Panduan Menjalankan Aplikasi
1. Pastikan **XAMPP** (atau Laragon/web server PHP & MySQL lainnya) sudah terinstal.
2. Jalankan service **Apache** dan **MySQL** di XAMPP Control Panel.
3. Clone atau download repositori ini, lalu letakkan foldernya di dalam `C:\xampp\htdocs\crud-xor-mysql`.
4. Buka browser dan akses `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, lalu pilih file `db_kripto_xor.sql` dan klik **Import / Go**.
6. Cek file `koneksi.php` dan sesuaikan `$user` / `$pass` jika konfigurasi MySQL berbeda (default XAMPP: user `root`, password kosong).
7. Buka browser dan akses `http://localhost/crud-xor-mysql`.
8. Coba tambahkan data baru, lalu periksa tabel `catatan` di phpMyAdmin untuk memastikan kolom `isi_rahasia` tersimpan dalam bentuk terenkripsi (ciphertext).