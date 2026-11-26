# Acceptance Criteria - Kalender Tugas Terintegrasi

## 1. Lingkup Pengujian

Acceptance test ini berlaku untuk implementasi frontend di `index.php` pada desktop, tablet, dan mobile. Penyimpanan diuji melalui `localStorage` browser; pengujian pengingat dibatasi pada izin dan dukungan Notification API browser karena aplikasi belum memiliki scheduler backend.

## 2. Kriteria Umum

| ID | Skenario | Prasyarat | Langkah | Hasil yang Diharapkan |
|---|---|---|---|---|
| AC-001 | Halaman dapat dimuat | PHP server aktif | Buka `http://localhost:8000` | Dashboard tampil tanpa error halaman |
| AC-002 | Data awal tersedia | `taskly.tasks.v1` belum ada | Muat halaman pertama kali | Tugas contoh dibuat dan tersimpan pada localStorage |
| AC-003 | Perubahan langsung terlihat | Ada minimal satu tugas | Tambah, ubah, atau hapus tugas | Ringkasan, kalender, panel tanggal, dan daftar diperbarui tanpa reload |
| AC-004 | Nilai pengguna aman | Ada tugas | Masukkan teks mengandung karakter HTML pada nama atau deskripsi | Karakter ditampilkan sebagai teks dan tidak dieksekusi sebagai HTML |
| AC-005 | Data persisten | Ada satu atau lebih tugas | Tambah tugas, reload browser, lalu buka kembali | Tugas tetap tersedia pada localStorage |

## 3. Manajemen Tugas

| ID | Skenario | Langkah | Hasil yang Diharapkan |
|---|---|---|---|
| AC-101 | Nama kosong | Buka tambah tugas, kosongkan nama, isi field lain, simpan | Toast `Lengkapi kolom wajib`; tugas tidak tersimpan |
| AC-102 | Mata kuliah kosong | Kosongkan mata kuliah lalu simpan | Toast `Lengkapi kolom wajib`; tugas tidak tersimpan |
| AC-103 | Tenggat kosong | Kosongkan tenggat lalu simpan | Toast `Lengkapi kolom wajib`; tugas tidak tersimpan |
| AC-104 | Tenggat sebelum pembuatan | Pilih tanggal sebelum waktu saat ini lalu simpan | Penyimpanan ditolak dengan pesan tenggat tidak boleh sebelum waktu pembuatan |
| AC-105 | Tambah berhasil | Isi semua field wajib dengan tenggat valid | Tugas tersimpan, modal tertutup, dan toast `Tugas berhasil ditambahkan` muncul |
| AC-106 | ID dan created tersedia | Tambah tugas valid | Tugas memuat `id`, `name`, `course`, `description`, `due`, `status`, dan `created` |
| AC-107 | Edit tugas | Klik nama tugas, ubah nilai, lalu simpan | Data berubah pada semua tampilan; toast `Tugas berhasil diperbarui` muncul |
| AC-108 | Hapus dibatalkan | Buka edit, tekan hapus, lalu batalkan konfirmasi | Tugas tetap tersimpan dan modal tetap dapat ditutup |
| AC-109 | Hapus berhasil | Buka edit, konfirmasi hapus | Tugas hilang dari semua tampilan; toast `Tugas berhasil dihapus` muncul |

## 4. Kalender dan Panel Tanggal

| ID | Skenario | Prasyarat | Langkah | Hasil yang Diharapkan |
|---|---|---|---|---|
| AC-201 | Tugas muncul pada tenggat | Ada tugas dengan tenggat pada tanggal tertentu | Buka bulan atau minggu terkait | Tugas ditandai pada tanggal tenggat |
| AC-202 | Pilih tanggal | Ada tugas pada dua tanggal berbeda | Pilih masing-masing tanggal | Panel menampilkan hanya tugas pada tanggal terpilih |
| AC-203 | Tanggal kosong | Pilih tanggal tanpa tugas | Periksa panel tanggal | Pesan `Tidak ada tugas pada tanggal ini` ditampilkan |
| AC-204 | Jumlah tugas | Ada tiga tugas pada satu tanggal | Periksa sel kalender | Badge jumlah menampilkan `3` |
| AC-205 | Ganti bulan | Kalender ditampilkan | Tekan panah bulan sebelumnya dan berikutnya | Judul dan isi periode berubah |
| AC-206 | Ganti minggu | Klik tampilan Mingguan | Gunakan panah periode | Tujuh hari minggu terkait ditampilkan |
| AC-207 | Tanggal luar bulan | Buka bulan tengah | Periksa tanggal pengisi awal/akhir grid | Tanggal luar bulan ditandai redup dan tidak dianggap bulan aktif |

## 5. Status dan Daftar

| ID | Skenario | Langkah | Hasil yang Diharapkan |
|---|---|---|---|
| AC-301 | Tandai selesai | Tekan lingkaran tugas belum selesai | Status menjadi Selesai, daftar/ringkasan diperbarui, toast status tampil |
| AC-302 | Kembalikan status | Tekan lingkaran tugas selesai | Status menjadi Belum Dikerjakan |
| AC-303 | Filter status | Pilih setiap opsi status | Daftar hanya berisi tugas dengan status atau kondisi pilihan |
| AC-304 | Urutan daftar | Tambahkan tugas dengan tenggat berbeda | Daftar diurutkan dari tenggat terdekat |
| AC-305 | Mendekati tenggat | Buat tugas belum selesai H-3 atau kurang dengan tenggat belum lewat | Pill menampilkan `Mendekati tenggat` |
| AC-306 | Lewat tenggat | Buat atau edit tugas menjadi tenggat masa lalu yang lewat waktu pembuatan | Pill menampilkan `Lewat tenggat` jika belum selesai |
| AC-307 | Selesai mengalahkan tenggat lewat | Tandai tugas lewat sebagai Selesai | Pill menampilkan `Selesai`, bukan `Lewat tenggat` |

## 6. Responsivitas

| ID | Skenario | Ukuran | Hasil yang Diharapkan |
|---|---|---|---|
| AC-401 | Desktop | 1100px atau lebih | Sidebar 224px, ringkasan 4 kolom, kalender dan panel samping terbagi |
| AC-402 | Tablet | 761-1100px | Sidebar menjadi ikon, ringkasan tetap, panel samping berpindah di bawah kalender |
| AC-403 | Mobile | Maksimum 760px | Navigasi berpindah ke bawah, ringkasan 2 kolom, panel berurutan |
| AC-404 | Horizontal scroll | Semua ukuran | Tidak ada horizontal scroll pada kalender |
| AC-405 | Modal mobile | Mobile | Modal hampir selebar layar, maksimal tinggi viewport, dan dapat digulir |

## 7. Aksesibilitas

| ID | Skenario | Hasil yang Diharapkan |
|---|---|---|
| AC-501 | Navigasi keyboard | Semua tombol dapat dijangkau menggunakan Tab |
| AC-502 | Pengaktifan keyboard | Tombol dapat diaktifkan menggunakan Enter atau Space |
| AC-503 | Label form | Setiap field memiliki label yang terbaca dan terhubung |
| AC-504 | Semantik modal | Modal memakai dialog semantik, judul, dan penanda modal |
| AC-505 | Status tanpa warna | Status selalu memiliki teks atau ikon, bukan hanya warna |
| AC-506 | Target sentuh | Kontrol utama memiliki tinggi atau luas minimum sekitar 40px |

## 8. Pengingat

| ID | Skenario | Hasil yang Diharapkan |
|---|---|---|
| AC-601 | Browser mendukung Notification API | Tombol pengingat dapat meminta izin |
| AC-602 | Izin diberikan | Toast menampilkan `Pengingat browser diaktifkan` |
| AC-603 | Izin ditolak | Toast menampilkan `Izin pengingat belum diberikan` |
| AC-604 | Browser tidak mendukung | Toast menampilkan `Browser tidak mendukung pengingat` |
| AC-605 | Notifikasi H-3/H-1 | Dengan layanan scheduler tersedia, pengingat hanya dijadwalkan untuk tugas belum selesai |
| AC-606 | Tugas selesai | Dengan layanan scheduler tersedia, pengingat berikutnya dibatalkan |
| AC-607 | Tenggat diubah | Dengan layanan scheduler tersedia, jadwal H-3/H-1 diperbarui |
| AC-608 | Tenggat lewat | Dengan layanan scheduler tersedia, tidak ada pengingat baru dijadwalkan |

AC-605 sampai AC-608 merupakan gap implementasi untuk rilis penuh; mereka tidak boleh dinyatakan lulus hanya berdasarkan permintaan izin Notification API.

## 9. Perilaku Tambahan

| ID | Skenario | Hasil yang Diharapkan |
|---|---|---|
| AC-701 | Tombol Kalender | Sistem menggulir ke bagian kalender |
| AC-702 | Tombol Tugas | Sistem menggulir ke daftar tugas |
| AC-703 | Tutup modal melalui backdrop | Modal tertutup jika area luar modal diklik |
| AC-704 | Tutup modal melalui tombol | Modal tertutup tanpa menyimpan perubahan |
| AC-705 | Toast validasi | Pesan hilang otomatis setelah sekitar 2,2 detik |
