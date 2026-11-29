# # Simulasi CRUD MySQL dengan Kriptografi Simetris Stream XOR

Aplikasi web sederhana berbasis \*\*PHP Native\*\* dan \*\*MySQL\*\* untuk mensimulasikan proses \*\*CRUD\*\* (Create, Read, Update, Delete) dengan mengamankan data sensitif menggunakan algoritma kriptografi simetris \*\*Stream XOR\*\*.

\## Cara Kerja Kriptografi (Stream XOR)

Stream XOR bekerja dengan melakukan operasi logika XOR (\`^\`) pada setiap karakter plaintext terhadap karakter kunci (\*key\*) secara berulang (\*repeating key stream\*).

Karena hasil mentah operasi XOR dapat menghasilkan karakter non-printable yang berisiko merusak penyimpanan database, aplikasi ini menambahkan encoding \*\*Base64\*\*:

\* \*\*Enkripsi (Create \& Update):\*\* \`Plaintext\` -\> \`Stream XOR\` -\> \`Base64 Encode\` -\> Simpan ke MySQL.

\* \*\*Dekripsi (Read):\*\* Ambil dari MySQL -\> \`Base64 Decode\` -\> \`Stream XOR\` -\> \`Plaintext\`.

\## Struktur File

\* \`koneksi.php\` : Konfigurasi koneksi PHP ke database MySQL.

\* \`crypto.php\` : Implementasi fungsi \`streamXor()\`, \`encryptData()\`, dan \`decryptData()\`.

\* \`index.php\` : Antarmuka web dan logika CRUD (menampilkan ciphertext asli dari database berdampingan dengan plaintext hasil dekripsi).

\* \`db\_kripto\_xor.sql\` : File dump struktur dan data database MySQL.

\## Panduan Menjalankan (Linux Ubuntu)

1\. Install PHP, ekstensi MySQL, dan MySQL Server:

   \`\`\`bash

   sudo apt update

   sudo apt install php php-mysql mysql-server -y
2\. Import SQL
\'\'\'bash
   sudo mysql -e "CREATE DATABASE IF NOT EXISTS db_kripto_xor;"
   
   sudo mysql db_kripto_xor < db_kripto_xor.sql
