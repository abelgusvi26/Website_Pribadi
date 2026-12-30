BELLO — Panduan menyesuaikan portofolio

Foto hero dan Tentang
Hero memakai beelo-hero.png, potret editorial yang diedit berdasarkan foto Abel.
Potret editorial versi awal tersedia sebagai hero-portrait-placeholder.png.
Untuk menggantinya, simpan potret PNG berlatar transparan di folder ini dan
perbarui src pada elemen .hero-portrait di index.php. Atur skala dan posisi
dengan --portrait-height, --portrait-x, dan --portrait-y di styles.css.
Foto abel-tentang.jpg dipakai di bagian Tentang.

Gambar proyek
Simpan gambar proyek di folder ini. Gunakan rasio potret sekitar 3:4.
Ubah data di daftar $projects pada bagian atas index.php. Salin satu entri
untuk menambah proyek, lalu isi id yang unik, judul, kategori, teknologi,
jalur gambar, tautan, dan deskripsi. Gunakan "preview" pada link untuk membuka
dialog detail, atau masukkan URL proyek. Jika mengganti id proyek yang ditautkan
dari bagian Bidang Keahlian, sesuaikan juga href kartu tersebut.
Isi featured dengan true untuk kartu unggulan. Untuk tombol utama, gunakan demoUrl
atau figmaUrl.
Gunakan details untuk menambahkan bagian berisi title dan text ke dialog.
Gunakan screenshots untuk menambahkan galeri gambar ke dialog proyek.
Tambahkan figmaUrl jika ingin menyertakan tombol ke desain di Figma.

Tautan sosial
Ubah tautan GitHub dan Instagram di bagian Kontak pada index.php.

Foto stok (Unsplash)
https://images.unsplash.com/photo-1486406146926-c627a92ad1ab
https://images.unsplash.com/photo-1461749280684-dccba630e2f6
https://images.unsplash.com/photo-1487958449943-2429e8be8625
https://unsplash.com/photos/brown-concrete-face-bust-on-black-table-rzxYLohYnPQ
https://images.unsplash.com/photo-1486718448742-163732cd1544
https://images.unsplash.com/photo-1600210492486-724fe5c67fb0
https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85
https://images.unsplash.com/photo-1519608487953-e999c86e7455

Menjalankan situs dan mengubah keahlian
Dari folder proyek, jalankan: php -S 127.0.0.1:8080
Buka http://127.0.0.1:8080. Ubah daftar $skills di awal index.php untuk
menambah atau mengganti teknologi yang ditampilkan.
