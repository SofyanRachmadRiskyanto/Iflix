# AGENTS.md

## Peran
Workspace ini berisi implementasi frontend PHP untuk fitur Kalender Tugas Terintegrasi.

## Stack
- PHP untuk entry point (`index.php`)
- HTML, CSS, dan JavaScript vanilla
- Penyimpanan browser melalui `localStorage`
- Tidak ada framework atau package tambahan

## Perintah
- Jalankan dari Laragon atau server PHP lokal:
  `php -S localhost:8000`
- Buka `http://localhost:8000`

## Konvensi Implementasi
- Pertahankan rendering client-side agar perubahan status langsung terlihat.
- Gunakan data tugas sebagai array JavaScript dan simpan melalui `STORAGE_KEY`.
- Pertahankan format data tugas:
  `id`, `name`, `course`, `description`, `due`, `status`, `created`
- Validasi data wajib dan tenggat sebelum menyimpan.
- Escape seluruh nilai dari pengguna sebelum memasukkannya ke HTML.
- Pertahankan navigasi desktop dan mobile yang sama.
- Jangan menambah integrasi LMS, Google Calendar, atau kolaborasi karena di luar scope PRD.

## Prioritas Perubahan
1. Kebenaran aturan tenggat dan status.
2. Aksesibilitas serta responsivitas.
3. Konsistensi data dan penyimpanan.
4. Tampilan visual.

## Tugas Dilarang Tanpa Persetujuan
- Mengubah scope PRD.
- Menambahkan backend/autentikasi palsu.
- Mengirim pengingat melalui layanan eksternal bila belum ada konfigurasi backend.
- Menghapus atau mengganti data pengguna tanpa konfirmasi.
