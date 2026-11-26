# Design System - Kalender Tugas Terintegrasi

## 1. Dasar Desain

Sistem visual menggunakan tampilan bersih, lembut, dan berorientasi tugas. Hierarki utama dibangun melalui ruang putih, panel putih, garis pembatas tipis, dan aksen teal. Oranye dan merah digunakan untuk menyampaikan tingkat urgensi.

Dokumen ini menjadi acuan implementasi di `index.php` dan harus dipertahankan tanpa menambah framework atau library UI.

## 2. Fondasi Visual

### Warna

| Token | Nilai | Penggunaan |
|---|---|---|
| `--ink` | `#17222a` | Teks utama dan judul |
| `--muted` | `#71808a` | Teks sekunder, label, dan tanggal |
| `--line` | `#e7edef` | Garis panel, border, dan pembatas |
| `--panel` | `#ffffff` | Latar panel dan kartu |
| `--canvas` | `#f4f8f7` | Latar halaman |
| `--teal` | `#2e9a91` | Aksi utama, aksen aktif, dan brand |
| `--teal-dark` | `#247d76` | Teks aktif dan aksen gelap |
| `--teal-soft` | `#e9f5f3` | Latar status aktif dan navigasi |
| `--orange` | `#ed9a62` | Indikator mendekati tenggat |
| `--orange-soft` | `#fff3ea` | Latar pill mendekati tenggat |
| `--red` | `#d66a70` | Tindakan berbahaya dan tenggat lewat |
| `--red-soft` | `#fdeced` | Latar pill tenggat lewat |
| `--green` | `#56a98d` | Status selesai |

### Tipografi

- Font utama: `Inter`, `Segoe UI`, Arial, sans-serif.
- Judul halaman: 25px desktop, 20px mobile; berat 800.
- Judul panel: 15-18px; berat 800.
- Teks data dan form: 12-14px.
- Teks sekunder: 11-12px.
- Hindari penggunaan ukuran dan berat font di luar pola yang sudah ada tanpa kebutuhan khusus.

### Radius, Bayangan, dan Spasi

- Radius kartu: 14px.
- Radius kontrol: 8-10px.
- Radius tombol utama: 9px.
- Radius modal: 16px.
- Bayangan panel: `0 12px 32px rgba(31, 71, 68, 0.08)`.
- Spasi grid utama: 18px desktop.
- Padding konten utama: 26px 32px 40px desktop.
- Padding konten utama mobile: 18px 14px 82px.

## 3. Tata Letak

### Desktop

- Lebar sidebar 224px.
- Sidebar tetap terlihat saat halaman menggulir.
- Konten utama dibagi menjadi kalender dan panel samping.
- Ringkasan ditampilkan dalam empat kolom.
- Panel samping memiliki lebar sekitar 292px.

### Tablet

- Batas: 761-1100px.
- Sidebar dipadatkan menjadi 76px dan menampilkan ikon.
- Nama merek, teks navigasi, dan profil disembunyikan.
- Kalender dan panel samping disusun satu kolom; panel samping berada di bawah kalender.

### Mobile

- Batas: maksimum 760px.
- Sidebar menjadi navigasi bawah berukuran 64px.
- Navigasi utama dibagi menjadi empat area yang sama.
- Ringkasan menjadi dua kolom.
- Kalender tidak boleh menghasilkan horizontal scroll.
- Panel tugas ditampilkan berurutan di bawah kalender.
- Modal menggunakan hampir seluruh lebar layar.

## 4. Komponen

### Sidebar dan Navigasi

- Merek menampilkan ikon monogram dan nama `Taskly`.
- Navigasi aktif menggunakan latar teal-soft dan teks teal-dark.
- Navigasi mobile tetap dapat dijangkau dengan ibu jari.
- Navigasi tidak boleh mengubah data atau memuat ulang halaman.

### Tombol

- Tombol utama: latar teal, teks putih, berat 750.
- Tombol sekunder: latar putih, border line, teks ink.
- Tombol ikon: 40px persegi pada desktop.
- Tombol berbahaya: teks merah, tanpa latar atau border.
- Semua target sentuh utama minimal 40px.

### Ringkasan

- Empat kartu ringkasan desktop dan dua kartu per baris mobile.
- Setiap kartu memuat label, nilai utama, dan keterangan kecil.
- Informasi ringkasan dihitung langsung dari data lokal tanpa permintaan jaringan.

### Kalender

- Minggu dimulai pada hari Minggu.
- Bulan dapat berpindah melalui tombol panah.
- Tampilan mendukung mode Bulanan dan Mingguan.
- Tanggal terpilih diberi bingkai teal lembut.
- Tanggal di luar bulan ditampilkan redup pada mode bulanan.
- Jumlah tugas ditunjukkan sebagai badge; maksimum tiga indikator titik pada setiap tanggal.

### Daftar Tugas

- Setiap baris memuat kontrol status, nama tugas, mata kuliah, tanggal, dan pill status.
- Nama tugas dapat diklik untuk membuka mode edit.
- Nama tugas yang panjang dipotong dengan ellipsis.
- Urutan default mengikuti tenggat waktu terdekat.

### Pill Status

| Kondisi | Bentuk |
|---|---|
| Belum Dikerjakan | Teal-soft dan teks teal-dark |
| Sedang Dikerjakan | Teal-soft dan teks teal-dark |
| Selesai | Hijau netral, nama tetap terbaca |
| Mendekati tenggat | Oranye-soft dan teks cokelat |
| Lewat tenggat | Merah-soft dan teks merah gelap |

Status tidak boleh disampaikan hanya melalui warna. Teks atau ikon selalu tersedia.

### Form

- Urutan field: nama tugas, mata kuliah, status, tenggat, deskripsi.
- Label field selalu terlihat.
- Nama tugas, mata kuliah, dan tenggat ditandai wajib.
- Deskripsi tidak boleh melebihi 500 karakter.
- Nama tugas dibatasi 100 karakter.
- Mata kuliah dibatasi 60 karakter.
- Fokus field menggunakan border teal dan ring transparan.

### Modal

- Menggunakan `role="dialog"`, `aria-modal="true"`, dan judul yang terhubung.
- Saat ditutup, fokus dapat kembali ke kontrol pembuka.
- Modal menutup saat tombol tutup, tombol batal, atau backdrop diklik.
- Tinggi maksimum mengikuti viewport dan konten dapat digulir.

### Notifikasi dan Toast

- Pesan hasil tindakan tampil sebagai toast di sudut kanan bawah.
- Toast tampil selama sekitar 2,2 detik.
- Isi toast mencakup berhasil ditambahkan, berhasil diperbarui, berhasil dihapus, atau status diperbarui.
- Pesan validasi ditampilkan di toast agar pengguna tidak kehilangan konteks form.

## 5. Negara dan Data

- Data tugas disimpan pada `localStorage` dengan key `taskly.tasks.v1`.
- Bentuk tugas: `id`, `name`, `course`, `description`, `due`, `status`, `created`.
- Seluruh nilai pengguna harus di-escape sebelum dimasukkan ke HTML.
- Perubahan status, tambah, edit, hapus, dan filter harus memperbarui tampilan langsung.
- Data demo dapat disiapkan ketika penyimpanan lokal belum ada.

## 6. Aksesibilitas

- Semua kontrol utama dapat diakses menggunakan Tab dan Enter/Space.
- Tombol navigasi dan kontrol kalender memiliki nama aksesibel yang jelas.
- Label form terhubung dengan atribut `for`.
- Status tidak bergantung pada warna saja.
- Kontras teks utama, status, dan kontrol harus memenuhi kebutuhan penggunaan normal.
- Tidak ada fokus outline yang dihapus secara global.
