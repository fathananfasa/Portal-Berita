# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Pengunjung (belum login)** — datang dari tautan sosial atau mesin pencari, sering di ponsel, di sela aktivitas; ingin cepat menemukan berita yang relevan dan membaca tanpa hambatan.

**Reader (login)** — pembaca yang kembali, ingin mengikuti topik dan ikut berdiskusi lewat komentar, balasan, dan suka.

**Admin** — pengelola tunggal portal; bekerja berulang setiap hari untuk menulis, menyunting, menerbitkan, dan memoderasi artikel serta komentar.

*Asumsi: diringkas dari PRD `docs/superpowers/specs/2026-12-01-portal-berita-design.md` karena sesi ini berjalan sebagai subagent tanpa wawancara langsung.*

## Product Purpose

Portal berita berbahasa Indonesia yang membuat berita bisa dibaca siapa pun tanpa hambatan, sementara diskusi pembaca tetap terkelola. Keberhasilan diukur dari pemakaian nyata: kunjungan artikel meningkat, dan reader benar-benar berkomentar, membalas, dan menyukai.

## Positioning

Pengalaman membaca yang tenang dan terkurasi, dengan penemuan berita berbasis tren (kunjungan 7 hari terakhir) yang memandu pembaca dari satu artikel ke artikel berikutnya, serta diskusi bertingkat yang hanya hidup setelah login.

## Operating Context

- Pengunjung membaca dari ponsel di luar ruangan maupun malam hari; kenyamanan mata dan kecepatan menemukan berita adalah syarat utama.
- Admin bekerja di desktop, berpindah cepat antara daftar artikel, editor, dan moderasi komentar.
- Artikel baru selalu tersimpan sebagai draf; menyunting artikel terbit mengembalikannya ke draf sampai dipublikasikan ulang.
- Kategori dibuat langsung dari form artikel melalui opsi "Tambah kategori".

## Capabilities and Constraints

- Laravel 13 + Blade + Tailwind, Alpine.js. Tanpa SPA, tanpa dependency baru tanpa persetujuan.
- Rute publik: beranda, kategori, artikel. Diskusi: komentar, balasan bertingkat, suka. Area admin terpisah di `/admin`.
- Artikel hanya punya satu gambar utama; isi artikel teks dengan pemformatan dasar dan wajib disanitasi.
- Tren dihitung dari kunjungan 7 hari terakhir, maksimal 3 kunjungan per pengunjung per artikel per 24 jam.
- Teks UI yang dikunci PRD: `☰ menu`, `masuk`, `Login / Daftar untuk berkomentar`, `Tambah kategori`, `komentar disembunyikan`, `Rekomendasi berita`.
- Pencarian berita tersedia lewat parameter `?q=` di beranda (judul dan isi artikel terbit), didampingi struktur kategori dan navigasi.

## Brand Commitments

- Nama tampilan: Portal Berita. Bahasa antarmuka: Indonesia.
- Nada suara: tenang, jelas, tanpa hiperbola klikbait.

## Evidence on Hand

- Data seeder: 8 kategori, 12 artikel terbit, 2 draf; gambar artikel berasal dari unggahan admin atau placeholder.
- Tidak ada logo khusus; ikon bawaan aplikasi masih placeholder. Jangan mengarang klaim redaksi, penghargaan, atau angka pembaca.

## Product Principles

1. Membaca dulu: setiap keputusan visual harus mempercepat pemahaman dan mengurangi kelelahan mata.
2. Temukan dalam hitungan detik: hierarki berita, kategori, dan tren harus jelas tanpa perlu mencari.
3. Diskusi adalah warga kelas satu, tetapi tidak boleh mengganggu alur baca.
4. Admin bekerja, bukan menjelajah: aksi utama selalu satu klik dan status selalu terbaca.
5. Tenang bukan berarti membosankan; karakter hadir lewat tipografi, warna, dan detail, bukan dekorasi.

## Accessibility & Inclusion

- Target WCAG AA: kontras teks memadai, fokus keyboard terlihat, struktur heading semantik, dukungan `prefers-reduced-motion`.
- Mayoritas pembaca memakai ponsel; navigasi dan target sentuh harus nyaman di layar kecil.
