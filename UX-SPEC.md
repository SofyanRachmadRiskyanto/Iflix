# UX Specification - Kalender Tugas Terintegrasi

## 1. Tujuan
Memberi mahasiswa satu tampilan terpusat untuk mencatat tenggat waktu, memantau kalender tugas, mengelola status pengerjaan, dan menerima pengingat H-3/H-1.

## 2. Pengguna Utama
**Budi, mahasiswa aktif usia 20 tahun**
- Mengikuti beberapa mata kuliah.
- Menggunakan laptop dan smartphone.
- Perlu melihat prioritas dengan cepat.
- Sering lupa tenggat dan membiarkan tugas menumpuk.

## 3. Prinsip Pengalaman
- Informasi tenggat dapat ditemukan dalam satu atau dua ketukan.
- Kalender adalah pusat orientasi waktu.
- Kontras digunakan untuk membedakan tenggat mendekat dan lewat.
- Status dapat diperbarui langsung tanpa membuka form.
- Form hanya menanyakan data yang benar-benar dibutuhkan.

## 4. Struktur Layar
### Dashboard / Kalender
Elemen utama:
- Navigasi samping untuk Beranda, Kalender, Tugas, dan Pengingat.
- Ringkasan total tugas, tugas aktif, tenggat dekat, dan tugas selesai.
- Kalender bulanan/mingguan.
- Panel tugas pada tanggal terpilih.
- Daftar tugas dengan filter status.
- Tombol utama **Tambah Tugas**.

### Form Tambah/Edit Tugas
Urutan field:
1. Nama tugas
2. Mata kuliah
3. Status pengerjaan
4. Tanggal dan waktu tenggat
5. Deskripsi

Kolom wajib: nama tugas, mata kuliah, dan tenggat waktu.

## 5. Interaksi Inti
| Aksi | Perilaku |
|---|---|
| Pilih tanggal kalender | Menampilkan tugas pada panel kanan |
| Tambah tugas | Membuka modal, mengisi tanggal dari pilihan kalender jika ada |
| Ubah status | Lingkaran status berputar Belum Dikerjakan/Selesai |
| Edit tugas | Klik nama tugas |
| Hapus tugas | Tombol Hapus pada mode edit |
| Ganti bulan | Tombol panah kiri/kanan |
| Ganti tampilan | Bulanan/mingguan |
| Filter daftar | Semua, status, mendekat, atau lewat tenggat |

## 6. Aturan Status Visual
- **Belum Dikerjakan:** pill hijau/biru lembut.
- **Sedang Dikerjakan:** pill hijau lembut.
- **Selesai:** pill hijau netral, nama tetap dapat dibaca.
- **Mendekati tenggat:** pill oranye dalam rentang tiga hari.
- **Sudah lewat:** pill merah.

## 7. Notifikasi
- Jadwalkan pengingat H-3 dan H-1 hanya untuk tugas belum selesai.
- Batalkan pengingat berikutnya saat status menjadi Selesai.
- Perbarui jadwal saat tenggat diubah.
- Jangan jadwalkan pengingat untuk tenggat yang sudah lewat.
- Pesan memuat nama tugas, mata kuliah, dan tanggal tenggat.

## 8. Validasi dan Pesan
- Nama tugas kosong: "Lengkapi kolom wajib."
- Mata kuliah kosong: "Lengkapi kolom wajib."
- Tenggat di masa lalu: "Tenggat tidak boleh di masa lalu."
- Tambah berhasil: "Tugas berhasil ditambahkan."
- Edit berhasil: "Tugas berhasil diperbarui."
- Hapus berhasil: "Tugas berhasil dihapus."

## 9. Responsivitas
### Desktop >= 1100px
- Sidebar 224px.
- Kalender + panel samping.
- Ringkasan empat kolom.

### Tablet 761-1100px
- Sidebar dipadatkan menjadi ikon.
- Panel samping dipindahkan di bawah kalender.

### Mobile <= 760px
- Navigasi berpindah ke bawah layar.
- Ringkasan dua kolom.
- Kalender tetap dapat dipindahkan tanpa horizontal scroll.
- Panel tugas diletakkan berurutan di bawah kalender.
- Modal memakai hampir seluruh lebar layar.

## 10. Aksesibilitas
- Semua kontrol utama dapat diakses dari keyboard.
- Gunakan label pada field form.
- Modal memiliki role dialog dan judul.
- Jangan mengandalkan warna saja; pill dan teks status selalu tersedia.
- Target sentuh utama minimal 40px.

## 11. Kriteria Penerimaan UX
- Pengguna dapat menambahkan tugas melalui satu interaksi utama.
- Tugas selalu muncul pada tanggal tenggat.
- Filter dan status dapat digunakan tanpa memuat ulang halaman.
- Tampilan desktop dan mobile mempertahankan hierarki yang sama.
- Pengguna dapat membedakan tugas mendekat, lewat, dan selesai secara visual.
