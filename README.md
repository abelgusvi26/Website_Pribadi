# BELLO — Portofolio Abel Gusvi Pratama

Portofolio pribadi berbahasa Indonesia yang menampilkan karya pengembangan web dan desain UI/UX. Situs ini menggunakan PHP untuk menampilkan daftar proyek dan keahlian, serta JavaScript untuk navigasi seluler, dialog proyek, dan animasi saat menggulir.

## Proyek pilihan

| Proyek | Deskripsi | Teknologi |
| --- | --- | --- |
| **Talamau Logistik Cargo** | Portal publik untuk menelusuri pengiriman kargo internasional lewat laut dan udara menggunakan nomor resi. | PHP |
| **Yuka CatShop** | Rancangan situs toko kebutuhan kucing dengan katalog produk, pemesanan grooming dan penitipan, serta pemantauan stok. | Figma |

Detail proyek di situs memuat peran, alur pengguna, dan tangkapan layar. [Coba demo pelacakan Talamau](https://cargo-trace-final-project-25qx.vercel.app/) dengan nomor resi contoh `CT-202611-TBYKLG`. Desain Yuka CatShop juga tersedia di [Figma](https://www.figma.com/design/EWVZNYmCsUytQmkSvzcG81/Yuka-CatShop-%7C-Website-UI-UX?node-id=0-1).

## Menjalankan di komputer

Gunakan PHP 8.0 atau lebih baru. Versi PHP yang dipakai untuk menguji situs ini adalah 8.2. Situs tidak memerlukan basis data, Composer, atau proses build. Tailwind CSS dan Google Fonts dimuat lewat internet.

Dari terminal PowerShell di VS Code, buka folder proyek dan jalankan server lokal.

```powershell
cd D:\Website_Pribadi
php -S 127.0.0.1:8080
```

Buka [http://127.0.0.1:8080](http://127.0.0.1:8080) di browser. Biarkan terminal terbuka selama situs berjalan. Tekan **Ctrl+C** untuk menghentikan server.

Jika perintah `php` tidak dikenali dan XAMPP terpasang di lokasi berikut, jalankan perintah ini dari folder proyek.

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8080
```

## Hosting di Vercel Hobby

1. Commit dan push konfigurasi Vercel ke GitHub, termasuk `vercel.json` dan `api/index.php`.
2. Masuk ke [Vercel](https://vercel.com/new) dengan GitHub. Pilih akun **Hobby** dan impor repositori `Website_Pribadi`.
3. Gunakan **Framework Preset → Other** dan biarkan **Root Directory** di root repositori. Perintah build dan folder output sudah ditentukan di `vercel.json`.
4. Klik **Deploy**. Setelah status **Ready**, buka domain produksi dari dashboard dan cek beranda, dialog proyek, dan `/assets/beelo-preview.jpg`.
5. Jika gambar pratinjau memakai alamat yang salah, isi `BEELO_SITE_URL` di **Settings → Environment Variables** untuk **Production** dengan URL produksi, lalu redeploy.

Vercel menjalankan halaman PHP melalui [runtime komunitas `vercel-php`](https://github.com/vercel-community/php). Push baru ke branch produksi akan memicu [deployment dari GitHub](https://vercel.com/docs/git).

## Mengubah isi portofolio

- **Proyek.** Edit daftar `$projects` di awal [index.php](index.php). Salin satu entri untuk menambah proyek, beri `id` unik, lalu isi judul, kategori, teknologi, gambar, dan deskripsi. Simpan gambar di `assets/` dan gunakan jalur seperti `assets/nama-proyek.png`. Isi `featured` dengan `true` untuk menaruh proyek di bagian unggulan.
- **Detail proyek.** Isi `link` dengan `'preview'` untuk membuka dialog, atau gunakan URL proyek agar kartu langsung menuju tautan tersebut. Di dialog, `details` berisi pasangan `title` dan `text`, sedangkan `screenshots` berisi pasangan `src` dan `caption`. Isi `figmaUrl` jika ingin menampilkan tombol Figma.
- **Keahlian.** Edit daftar `$skills` di awal `index.php`.
- **Bio dan kontak.** Edit bagian **Tentang** dan **Kontak** di `index.php`.
- **Potret dan ikon tab.** Ganti potret hero atau favicon di `assets/`. Ikuti [panduan aset](assets/README.txt) untuk menyesuaikan posisi potret dan melihat sumber foto stok.

Jika mengganti `id` proyek yang ditautkan dari **Bidang Keahlian**, perbarui juga tautan `#project-...` di bagian tersebut.

## Struktur proyek

| Lokasi | Isi |
| --- | --- |
| `index.php` | Data proyek dan keahlian, serta templat halaman |
| [styles.css](styles.css) | Tata letak responsif, gaya visual, dan animasi |
| [script.js](script.js) | Menu seluler, dialog proyek, dan pemantauan elemen saat menggulir |
| `assets/` | Potret, favicon, gambar galeri, dan tangkapan layar |

Animasi hero berjalan saat halaman dimuat. Bagian lain beranimasi kembali saat masuk ke layar dari kedua arah. Pengaturan **reduced motion** di perangkat menonaktifkan animasi tersebut.

## Pratinjau tautan

Situs menggunakan [gambar pratinjau BELLO](assets/beelo-preview.jpg) berukuran 1200 × 630 piksel untuk Open Graph dan kartu X. Saat situs dipublikasikan, pastikan gambar ini bisa diakses dari internet. Jika hosting berada di balik proxy atau memakai subfolder, isi variabel lingkungan `BEELO_SITE_URL` dengan URL publik lengkap situs, misalnya `https://contoh.com/portofolio`.

## Kontak

- [GitHub — abelgusvi26](https://github.com/abelgusvi26)
- [Instagram — @abelgusvipratamaa](https://www.instagram.com/abelgusvipratamaa/)
