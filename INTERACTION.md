# Interaction Specification - Kalender Tugas Terintegrasi

## 1. Aturan Umum

- Semua interaksi utama berjalan pada sisi klien.
- Data tugas disimpan pada `localStorage`.
- Perubahan harus langsung memperbarui ringkasan, kalender, panel tanggal, dan daftar.
- Nilai pengguna harus di-escape sebelum dirender sebagai HTML.
- Validasi wajib dijalankan sebelum penyimpanan.

## 2. Membuka Halaman

1. Sistem membaca data dengan key `taskly.tasks.v1`.
2. Jika data belum tersedia, sistem dapat membuat tiga tugas contoh dengan tenggat relatif terhadap tanggal saat ini.
3. Sistem menampilkan bulan berjalan, tanggal hari ini sebagai tanggal terpilih, ringkasan, kalender, panel tanggal, dan daftar tugas.
4. Setelah tanggal atau filter dipilih, tampilan diperbarui tanpa reload.

## 3. Menambah Tugas

**Pemicu**
- Tombol `+ Tambah Tugas` pada topbar.

**Alur**
1. Sistem membuka modal Tambah Tugas.
2. Sistem mengisi tenggat menggunakan 23:00 pada tanggal yang dipilih di kalender.
3. Pengguna mengisi nama tugas, mata kuliah, status, tenggat, dan deskripsi.
4. Pengguna menekan `Simpan Tugas`.
5. Sistem memvalidasi nama tugas, mata kuliah, dan tenggat.
6. Sistem memastikan tenggat tidak sebelum waktu pembuatan tugas.
7. Sistem menghasilkan `id` baru dan menyimpan `created` sebagai waktu saat ini.
8. Sistem menyimpan array tugas pada `localStorage`.
9. Sistem menutup modal, memperbarui seluruh tampilan, dan menampilkan `Tugas berhasil ditambahkan`.

**Validasi**
- Nama kosong atau mata kuliah kosong: `Lengkapi kolom wajib`.
- Tenggat kosong: `Lengkapi kolom wajib`.
- Tenggat sebelum waktu pembuatan: `Tenggat tidak boleh sebelum waktu pembuatan tugas`.

## 4. Memilih Tanggal Kalender

1. Pengguna menekan satu sel tanggal.
2. Sistem menetapkan tanggal itu sebagai tanggal terpilih.
3. Kalender menambahkan penanda pilihan pada tanggal tersebut.
4. Panel `Tugas pada tanggal` menampilkan tugas yang tenggatnya jatuh pada tanggal itu.
5. Jika tidak ada tugas, sistem menampilkan `Tidak ada tugas pada tanggal ini`.

## 5. Mengubah Bulan

- Tombol kiri memindahkan kalender ke bulan atau minggu sebelumnya.
- Tombol kanan memindahkan kalender ke bulan atau minggu berikutnya.
- Judul bulan diperbarui sesuai periode yang ditampilkan.
- Tanggal terpilih tetap dipertahankan jika tersedia.

## 6. Mengubah Tampilan Kalender

- Pengguna dapat memilih `Bulanan` atau `Mingguan`.
- Mode bulanan menampilkan 42 sel.
- Mode mingguan menampilkan tujuh sel mulai dari Minggu pada minggu tanggal terpilih.
- Kontrol tampilan tidak memuat ulang halaman.

## 7. Melihat atau Mengedit Tugas

**Pemicu**
- Nama tugas pada daftar tugas.
- Nama tugas pada panel tanggal.

**Alur**
1. Sistem membuka modal Edit Tugas.
2. Sistem mengisi semua field dari tugas yang dipilih.
3. Tombol `Hapus tugas` ditampilkan.
4. Pengguna mengubah field dan menekan `Simpan Tugas`.
5. Sistem menjalankan validasi yang sama dengan penambahan.
6. Sistem memperbarui tugas yang sudah ada, menyimpan data, menutup modal, dan menampilkan `Tugas berhasil diperbarui`.

## 8. Mengubah Status

**Pemicu**
- Lingkaran status pada baris tugas.

**Alur**
1. Lingkaran yang belum selesai mengubah tugas menjadi `Selesai`.
2. Lingkaran yang sudah selesai mengubah tugas kembali menjadi `Belum Dikerjakan`.
3. Sistem menyimpan data dan memperbarui ringkasan, kalender, panel tanggal, daftar, dan pill status.
4. Sistem menampilkan `Status tugas diperbarui`.

Status pada form: `Belum Dikerjakan`, `Sedang Dikerjakan`, atau `Selesai`.

## 9. Menghapus Tugas

**Aturan**
- Penghapusan harus meminta konfirmasi pengguna sebelum data dihapus.
- Tombol Hapus hanya tersedia pada mode edit.

**Alur**
1. Pengguna menekan `Hapus tugas`.
2. Sistem menampilkan konfirmasi.
3. Jika dibatalkan, modal tetap terbuka dan tidak ada perubahan data.
4. Jika diterima, sistem menghapus tugas berdasarkan `id`.
5. Sistem menyimpan array baru, menutup modal, memperbarui tampilan, dan menampilkan `Tugas berhasil dihapus`.

## 10. Filter Daftar

Pilihan filter:
- Semua.
- Belum Dikerjakan.
- Sedang Dikerjakan.
- Selesai.
- Mendekati tenggat.
- Sudah lewat.

Tugas mendekati tenggat:
- Status bukan Selesai.
- Tenggat tidak sebelum waktu sekarang.
- Tenggat berada dalam rentang tiga hari kalender atau kurang dari 72 jam dari sekarang.

Tugas lewat:
- Status bukan Selesai.
- Waktu tenggat lebih kecil dari waktu sekarang.

Daftar selalu diurutkan berdasarkan waktu tenggat paling awal.

## 11. Aturan Status Tenggat

- `Selesai` memiliki prioritas visual paling tinggi terhadap kondisi tenggat.
- Tenggat kurang dari atau sama dengan tiga hari dan belum lewat: `Mendekati tenggat`.
- Tenggat sudah lewat dan status belum selesai: `Lewat tenggat`.
- Kondisi lain menggunakan label status pengerjaan.

## 12. Pengingat

**Batas Implementasi Saat Ini**
- Tombol Pengingat meminta izin browser untuk menampilkan notifikasi.
- Permintaan izin tidak menyembunyikan atau mengganti data tugas.
- Jika Browser tidak mendukung Notification API, sistem menampilkan `Browser tidak mendukung pengingat`.
- Ketika izin diberikan, sistem menampilkan `Pengingat browser diaktifkan`.
- Ketika izin ditolak atau belum diberikan, sistem menampilkan `Izin pengingat belum diberikan`.

**Kebutuhan Produk**
- Jadwalkan H-3 dan H-1 untuk tugas belum selesai.
- Batalkan pengingat berikutnya saat status menjadi Selesai.
- Perbarui jadwal saat tenggat diubah.
- Jangan menjadwalkan pengingat untuk tenggat yang sudah lewat.
- Pesan mengandung nama tugas, mata kuliah, dan tanggal tenggat.
- Hasil penjadwalan atau kegagalan perlu dicatat oleh implementasi backend/scheduler bila fitur ditambahkan.

Catatan: implementasi frontend saat ini belum memiliki scheduler, backend, atau penyimpanan status pengiriman.

## 13. Navigasi

### Desktop dan Tablet

- `Beranda` menampilkan bagian utama halaman.
- `Kalender` menggulir ke panel kalender.
- `Tugas` menggulir ke daftar tugas.
- `Pengingat` membuka atau meminta izin pengingat.

### Mobile

- Sidebar berubah menjadi nav fixed di bagian bawah.
- Ikon dan label navigasi tetap tersedia.
- Konten utama diberi padding bawah agar tidak tertutup navigasi.

## 14. Keyboard dan Fokus

- `Tab` berpindah antar kontrol dalam urutan visual.
- `Enter` atau `Space` mengaktifkan tombol.
- Escape sebaiknya menutup modal.
- Fokus modal berada pada nama tugas setelah modal terbuka.
- Saat modal ditutup, fokus dikembalikan ke tombol pemicu.
- Tidak ada target sentuh utama di bawah 40px.

## 15. Kondisi Kesalahan

- Penyimpanan `localStorage` tetap menjadi satu sumber kebenaran di sesi klien.
- Data pengguna rusak atau bukan array tidak boleh menimpa data lain tanpa pemulihan yang terverifikasi.
- Nilai HTML tidak aman tidak boleh dieksekusi.
- Browser yang tidak mendukung fitur yang diperlukan harus menerima pesan yang jelas.
