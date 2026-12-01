# PRD — Portal Berita Berbasis Website

**Tanggal:** 2026-12-01  
**Status:** Draf untuk persetujuan  
**Sumber:** Hasil diskusi dengan pemilik proyek. Semua label **"[Keputusan saya]"** adalah pilihan yang saya ambil, bukan pernyataan pemilik proyek.

---

## 1. Maksud dan alasan

Portal berita ini dibuat agar berita bisa dibaca siapa pun tanpa hambatan, sementara diskusi antara pembaca tetap terkelola. Ada dua peran utama: **admin** yang mengorganisir seluruh artikel, dan **reader** yang membaca serta berinteraksi. Pengunjung yang belum login boleh membaca, tetapi harus login untuk ikut berdiskusi.

Yang membuat portal ini dianggap "beres" menurut pemilik proyek: **semua user dapat menggunakannya dengan baik**, yang diwujudkan sebagai **banyak pengunjung dan banyak interaksi antar reader**. Jadi keberhasilan diukur dari pemakaian nyata, bukan dari sekadar berhasilnya tombol.

## 2. Tujuan dan kriteria keberhasilan

**Tujuan**

- Admin dapat menambah, mengedit, menghapus, dan menerbitkan artikel dengan alur review yang jelas.
- Pembaca dapat menemukan berita, membacanya tanpa login, lalu berpartisipasi setelah login.
- Sistem mengenali artikel yang sedang tren dan merekomendasikannya kepada pembaca.

**Indikator keberhasilan (arah, bukan angka)**

- Jumlah kunjungan artikel meningkat dari waktu ke waktu.
- Jumlah reader yang berkomentar, jumlah balasan, dan jumlah suka meningkat.
- Interaksi terjadi antar reader, bukan hanya antara admin dan reader.

Angka target masih dipikirkan oleh pemilik proyek dan **sengaja belum ditetapkan** di dokumen ini. Indikator di atas dipakai sebagai arah, bukan ambang batas.

**Anti-goal** (hasil yang tetap dianggap gagal walaupun fitur ada):

- Artikel berstatus draf bisa dibaca publik.
- Pengunjung belum login bisa mengirim komentar, suka, atau balasan.
- Satu alamat email menghasilkan dua akun terpisah (Breeze dan Google).
- Perubahan pada artikel yang sudah tayang langsung terlihat tanpa melewati status draf lagi.

Tidak ada fitur yang sengaja dikeluarkan dari cakupan. Semua yang dibahas masuk ke dalam versi pertama.

## 3. Peran dan hak akses

| Peran | Cara masuk | Boleh | Tidak boleh |
|---|---|---|---|
| Pengunjung | Tanpa login | Membaca berita, melihat komentar, melihat rekomendasi, memfilter kategori, menekan "masuk" | Komentar, balas, suka |
| Reader | Registrasi/login Breeze atau Google OAuth | Semua hak pengunjung + berkomentar, membalas, memberi/membatalkan suka | Mengelola artikel atau komentar orang lain |
| Admin | Akun disiapkan manual oleh pemilik proyek | Dashboard terpisah: kelola artikel, kategori, status, dan komentar | — (tombol Google tidak tersedia untuk admin) |

Catatan penting: tombol "Lanjut dengan Google" **hanya untuk reader**. Admin tidak mendaftar lewat halaman publik dan tidak memakai OAuth; pemilik proyek yang menambahkan data adminnya sendiri.

## 4. Alur utama

**Pembaca baru:** membuka beranda → melihat artikel tren di bagian awal → melihat daftar artikel yang baru dipublish → bisa membuka sidebar "menu" untuk memilih kategori → membuka artikel → membaca isi, komentar, dan rekomendasi di akhir → ingin ikut bicara → menekan "Login / Daftar untuk berkomentar" → login/daftar → kembali ke artikel yang sama → berkomentar, membalas, atau memberi suka.

**Admin:** masuk ke dashboard terpisah → membuat artikel (judul, kategori, gambar, isi) → memilih kategori dari dropdown atau membuat kategori baru lewat opsi terakhir "Tambah kategori" → menyimpan sebagai **draf** → mengecek ulang → menekan publish → artikel muncul untuk publik. Jika artikel yang sudah tayang diedit, statusnya **kembali menjadi draf** sampai dipublish ulang.

## 5. Requirements fungsional

### FR-01 — Beranda

- Bagian awal beranda menampilkan artikel yang sedang tren dalam carousel yang **bergulir dengan sendirinya**, berisi **10–15 berita**.
- Beranda juga menampilkan artikel yang baru diterbitkan.
- Navbar atas, dari kiri ke kanan: **logo**, **"☰ menu"**, dan tombol **"masuk"** yang mengarah ke halaman login.
- Menekan "menu" membuka sidebar berisi **semua kategori yang tersedia**.
- Di bawah navbar ada baris kategori yang **melekat pada artikel-artikel terbaru** (tanpa label tambahan).
- Klik pada kategori menyaring berita sesuai kategori itu.

### FR-02 — Halaman artikel

- Menampilkan judul, kategori, gambar utama, dan isi artikel.
- Di akhir artikel terdapat **section komentar** dan **section "Rekomendasi berita"**.
- Rekomendasi berita berisi **campuran artikel yang sedang tren dan artikel yang baru diterbitkan**, 10–15 berita, dalam carousel yang bergulir otomatis.

### FR-03 — Autentikasi

- Form login, registrasi, dan reset kata sandi mengikuti **Laravel Breeze** (Blade + Tailwind).
- Field registrasi mengikuti kebutuhan Breeze: nama, email, kata sandi, konfirmasi kata sandi.
- Tombol login/daftar dengan Google tersedia untuk reader.
- Jika email Google sudah terdaftar sebagai akun Breeze, **keduanya digabung menjadi satu akun**, tetapi hanya **setelah user memverifikasi kata sandi Breeze**; penggabungan tidak terjadi otomatis. Komentar dan suka tetap melekat pada identitas itu.
- Akun admin dibuat manual oleh pemilik proyek, bukan lewat registrasi publik atau Google.

### FR-04 — Komentar, balasan, dan suka

- Komentar ditampilkan di akhir artikel dan terlihat oleh semua orang.
- Pengunjung belum login melihat tombol **"Login / Daftar untuk berkomentar"** sebagai pengganti input komentar; setelah login mereka kembali ke artikel yang sama.
- Balasan **bertingkat**, melekat di bawah komentar yang dibalas; balasan atas balasan mengikuti pola yang sama.
- Setiap komentar memiliki aksi **suka** dan **balas**.
- Suka bisa **dibatalkan sendiri** oleh reader dengan menekan tombol yang sama.
- Admin bisa menghapus komentar tunggal, atau menyembunyikannya. Komentar yang disembunyikan tetap menampilkan penanda **"komentar disembunyikan"** pada posisinya, sementara balasan di bawahnya tetap terbaca.
- Menghapus artikel menghapus seluruh komentar, balasan, dan suka di dalamnya.

### FR-05 — Pengelolaan artikel oleh admin

- Artikel memiliki empat field yang diisi admin: **Judul, Kategori, Gambar, Isi artikel**.
- Kategori berupa dropdown berisi kategori yang sudah tersedia; **opsi terakhir adalah "Tambah kategori"** yang memungkinkan admin membuat kategori baru langsung dari form tersebut.
- Artikel baru disimpan sebagai **draf**, belum bisa dibaca publik.
- Draf bisa dieditin ulang oleh admin yang sama, lalu dipublish oleh admin yang sama. Tidak ada alur persetujuan pihak kedua.
- Mengedit artikel yang sudah tayang mengubah statusnya **kembali menjadi draf** hingga dipublish ulang.
- Admin bisa menghapus artikel; penghapusan bersifat cascade ke komentar terkait.

### FR-06 — Pengelolaan komentar oleh admin

- Dashboard admin menyediakan daftar komentar dengan aksi **hapus** dan **sembunyikan** untuk komentar tunggal, tanpa menghapus artikelnya.

### FR-07 — Dashboard admin terpisah

- Admin memakai area tersendiri yang tidak tercampur dengan tampilan publik.
- Di dalamnya ada daftar artikel beserta status draf/tayang, form artikel, dan pengelolaan komentar.
- Pembaca tidak melihat tombol edit/hapus pada halaman publik.

### FR-08 — Artikel tren dan rekomendasi

- Setiap kali artikel dibuka dihitung sebagai **satu kunjungan**, baik oleh reader yang login maupun pengunjung yang tidak login.
- Satu pengunjung maksimal menyumbang **3 kunjungan per artikel dalam 24 jam**.
- Peringkat tren dihitung dari kunjungan **7 hari terakhir**.
- Hasilnya dipakai di dua tempat: carousel tren di awal beranda dan bagian artikel tren pada rekomendasi akhir artikel, yang dicampur dengan artikel baru diterbitkan.

## 6. Constraint dan keputusan teknis

- Proyek sudah ada dan memakai **PHP 8.5.13** serta **Laravel Framework 13.44.1**.
- **Laravel Breeze 2.4.2** sudah terpasang sebagai dependency dan dipakai sebagai dasar autentikasi.
- Google OAuth belum tersedia di proyek. `[Keputusan saya]` memakai `laravel/socialite`; **penambahan dependency ini telah disetujui pemilik proyek** pada 2026-12-01.
- Aturan proyek yang berlaku saat implementasi: memakai `php artisan make:`, menjalankan Pint pada file PHP yang diubah, dan menguji lewat PHPUnit/Pest yang sudah tersedia.
- Tidak ditemukan direktori `.ai/rules` di proyek saat dokumen ini dibuat.

## 7. Yang masih menjadi pilihan saya (bukan keputusan pemilik proyek)

- Satu **gambar utama** per artikel, dipakai baik di daftar berita maupun di halaman artikel.
- Pengunjung tanpa akun dikenali lewat **identitas anonim di browser** (cookie/sesi), bukan hanya alamat IP; reader yang login dikenali lewat akunnya. Saat reader login, riwayat kunjungan anonim pada browser itu disatukan dengan akunnya untuk jendela 24 jam, sehingga batas tiga kunjungan tetap berlaku bagi satu orang. Kunjungan keempat dan seterusnya dalam jendela itu tidak dihitung.
- Carousel bergulir otomatis; kontrol geser/pause dan jeda antar slide ditentukan saat implementasi.
- Campuran rekomendasi akhir artikel menghindari duplikat dan tidak memasukkan artikel yang sedang dibaca; perbandingan tren dan artikel baru ditentukan saat implementasi.
- Kedalaman visual balasan dibatasi secara wajar agar tampilan tidak tumpah; struktur datanya tetap bertingkat.
- **Isi artikel** memakai teks dengan pemformatan dasar, bukan editor WYSIWYG, sehingga tidak perlu dependency tambahan; sanitasi output tetap wajib.
- Menghapus satu komentar menghapus komentar itu beserta balasan dan sukanya. Menyembunyikan komentar tidak menghapus balasan dan suka yang sudah ada, tetapi komentar yang disembunyikan tidak menerima suka atau balasan baru.
- URL dashboard admin, jumlah kategori awal, dan data seeder ditentukan saat implementasi.
- Tombol "masuk" berubah menjadi menu akun setelah login—ini kelanjutan alami Breeze, bukan instruksi eksplisit.

## 8. Masih terbuka

- **Angka target** untuk kunjungan, komentar, balasan, dan suka—pemilik proyek akan menentukan kemudian.
- Apakah admin lain perlu dibuat kemudian; saat ini hanya pemilik proyek yang menambahkan data admin.

## 9. Definisi selesai

Semua FR di atas terpenuhi dan teruji: pengunjung bisa membaca tanpa login; aksi diskusi tertutup untuk yang belum login dan mengembalikan ke artikel setelah login; draf tidak pernah tampil di publik; artikel yang diedit kembali jadi draf; kategori bisa dibuat dari dropdown; komentar bisa disembunyikan dengan penanda yang benar; suka bisa dibatalkan; kunjungan dihitung sesuai batas 3 per 24 jam; tren dan rekomendasi tampil di kedua lokasi yang ditentukan; dashboard admin terpisah dari tampilan publik; Google OAuth hanya untuk reader dan menyatu dengan akun Breeze yang sama emailnya setelah verifikasi kata sandi.
