# REQUIREMENTS.md — Studify

> **Pilar 1: What & Why (System Prompt Utama)**
> Dokumen ini adalah sumber kebenaran (*Single Source of Truth*) atas kebutuhan produk **Studify** untuk memandu **Hermes** (perencana/orkestrator) dan **OpenCode** (eksekutor koding). Setiap keputusan fitur, desain UI/UX, dan pengujian wajib mengacu pada dokumen ini agar rentang ketidakpastian (*Cone of Uncertainty*) tetap berada pada titik terendah sebelum kode ditulis.

---

## Metadata Proyek

| Atribut | Detail |
| :--- | :--- |
| **Nama Aplikasi** | **Studify** |
| **Konsep Utama** | Ruang kerja akademik terpadu (*All-in-One Academic Workspace*) terinspirasi dari **Notion.so**, dikhususkan untuk lingkup kampus |
| **Sifat Platform** | Website mandiri (*standalone*), **bukan** template atau integrasi di atas platform Notion |
| **Lingkup / Institusi** | Mahasiswa **Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda** |
| **Tim Pengembang** | Devina Afriani, Fitri Alvira Aida, Helma Hariyani, Huriyah Ulfiyah, Riya Monika, Qamara Zulfa |
| **Metode Penelitian** | *Research and Development* (R&D) — Sugiyono (2011): Identifikasi kebutuhan → Perancangan → Pengembangan → Pengujian & Evaluasi |
| **Target Agen AI** | Hermes (Perencana / Orkestrator / Reviewer) & OpenCode (Eksekutor / Builder) |

---

## 1. Latar Belakang, Masalah & Tujuan Utama (*The Reason It All Exists*)

### 1.1 Masalah yang Diselesaikan
Berdasarkan kajian pada draf artikel penelitian Kelompok 1, mahasiswa menghadapi empat masalah nyata dalam aktivitas perkuliahan:
1. **Fragmentasi Platform & Banjir Informasi:** Materi kuliah, dokumen, tautan, dan catatan tersebar di berbagai perangkat dan aplikasi berbeda sehingga sulit diorganisasikan, ditemukan kembali, dan digunakan ulang (Pangestu et al., 2024).
2. **Beban Multi-Aktivitas Akademik Bersamaan:** Mahasiswa harus mengelola jadwal kuliah, tugas individu maupun kelompok, catatan materi, persiapan ujian, proyek, hingga kegiatan kemahasiswaan secara paralel dengan tenggat waktu ketat (Andoro, 2023).
3. **Keterbatasan Sistem Informasi Akademik Konvensional:** Sistem sebelumnya umumnya berfokus pada satu fungsi saja—misalnya administrasi SIAKAD (Gama et al., 2021; Al Fariz et al., 2025), daftar tugas web (Fauziyah & Komalasari, 2025), atau catatan dan tugas saja (Xenelly, 2026)—belum menyatukan catatan, tugas, jadwal, dan materi dalam satu ruang kerja terpadu.
4. **Hambatan Penggunaan Notion.so Langsung di Kalangan Mahasiswa:** Meskipun konsep *workspace* Notion sangat membantu produktivitas dan pembelajaran mandiri (Baharuddin et al., 2022; Cahyani et al., 2023; Mustakim et al., 2025; Hanun et al., 2026), terdapat tiga kendala yang harus diperbaiki oleh **Studify**:
   - **Kurva belajar & kemudahan penggunaan (*ease of use & learnability*)** masih kurang ramah bagi pemula (Matte & Latuperissa, 2025).
   - **Kompleksitas pembuatan basis data (*database complexity*)** menyulitkan mahasiswa dengan literasi digital teknis terbatas (Hanun et al., 2026).
   - **Ketergantungan pada koneksi internet yang stabil** mengganggu aktivitas mencatat dan mengakses informasi saat koneksi kampus tidak stabil (Vintreswari et al., 2025).

### 1.2 Tujuan & Nilai Kebaruan (*Novelty*) Studify
Menghadirkan satu website mandiri bergaya ruang kerja **Notion.so versi kampus** yang **siap pakai tanpa perlu merakit *database* manual**, mudah dipelajari, ringan di jaringan internet terbatas, dan menyatukan **Dashboard, Ruang Mata Kuliah, Catatan Perkuliahan, Manajemen Tugas (individu/kelompok + pengingat), Jadwal Akademik (termasuk ujian & kegiatan kemahasiswaan), serta Penyimpanan Materi (dokumen & tautan)**.

---

## 2. Adaptasi Konsep Notion.so ke Lingkup Kampus

Studify **mengadopsi rasa pengalaman (*feel*) dan struktur kerja Notion.so**, tetapi menyederhanakannya secara khusus untuk alur perkuliahan mahasiswa:

| Elemen Notion.so (Acuan) | Permasalahan di Notion Asli | Implementasi Teradaptasi di Studify (Kampus) |
| :--- | :--- | :--- |
| **Workspace & Sidebar Hierarki** | Terlalu bebas/kosong di awal (*blank canvas paralysis*) | Sidebar terstruktur siap pakai: `Dashboard`, `Mata Kuliah`, `Catatan Kuliah`, `Daftar Tugas`, `Jadwal Akademik`, `Materi & Tautan`, bagian `Disematkan` (*Pinned*), `Baru Dibuka`, dan pohon halaman per **Mata Kuliah** |
| **Linked Databases (Relasi Manual)** | Sulit dirakit mahasiswa non-teknis (Hanun et al., 2026) | Relasi sudah terpasang otomatis di balik layar: satu halaman **Ruang Mata Kuliah (*Course Hub*)** otomatis menghimpun catatan, tugas, jadwal, dan materi dari mata kuliah tersebut |
| **Block Editor & Slash Command (`/`)** | Kaya fitur tapi berat di jaringan lambat | Editor catatan bergaya blok ringan (Markdown + toolbar visual + perintah `/` ringkas: judul, checklist, callout, kode, tabel, pembatas) dengan *auto-save draft* lokal |
| **Multi-View Databases** | Harus membuat filter & view secara manual | View sudah tersedia sekali klik: Tugas (`Daftar/Tabel` & `Papan Kanban`), Jadwal (`Agenda`, `Mingguan`, `Kalender Bulanan`), Materi (`Galeri Kartu` & `Tabel`) |
| **Templates** | Sering harus mencari/mengunduh template eksternal | *Starter Templates* bawaan kampus: `Catatan Pertemuan`, `Ringkasan Persiapan Ujian`, `Catatan Tugas Kelompok`, dan `Halaman Kosong` |
| **Quick Find (`Ctrl+K`)** | Cepat tapi penuh opsi workspace tim kompleks | Modal pencarian global cepat lintas Mata Kuliah, Catatan, Tugas, Jadwal, dan Materi |
| **Cloud Sync Online-Only** | Bergantung penuh pada internet stabil (Vintreswari et al., 2025) | Rendering server ringan (minim beban JS) + **auto-save draft ke `localStorage`** saat menulis sehingga tulisan tidak hilang ketika koneksi terputus |

---

## 3. Aktor & Persona Pengguna

### Aktor Utama: **Mahasiswa**
(Mengacu pada *Use Case Diagram* pada draf artikel: aktor tunggal `Mahasiswa` terhubung ke `Login` dengan perluasan `<<extend>> Update Biodata`).

- **Profil:** Mahasiswa aktif (contoh konteks: UIN Sultan Aji Muhammad Idris Samarinda) dengan tingkat literasi digital bervariasi dari dasar hingga menengah-lanjut.
- **Perangkat:** Laptop (di kelas/kos) untuk mengetik catatan dan merapikan materi; Smartphone (di sela kuliah) untuk mengecek jadwal hari ini, melihat *deadline* tugas, dan membuka tautan materi.
- **Konteks Jaringan:** Sering mengakses melalui Wi-Fi kampus bersama atau kuota seluler dengan stabilitas naik-turun.

---

## 4. Peta Ruang Kerja (*Workspace Navigation*)

Struktur antarmuka utama mengikuti pola tiga zona ala Notion.so:
1. **Sidebar Kiri (Dapat Dilipat / *Collapsible*):**
   - Header brand `Studify` + identitas ringkas mahasiswa (Nama/Inisial, NIM, Prodi).
   - Tombol pencarian cepat (`Cari apa saja... Ctrl+K`).
   - Menu inti: `Dashboard`, `Mata Kuliah`, `Catatan Kuliah`, `Daftar Tugas`, `Jadwal Akademik`, `Materi & Tautan`.
   - Seksi `Disematkan` (*Pinned* — akses cepat ke mata kuliah/catatan penting).
   - Pohon `Mata Kuliah Saya` (klik mata kuliah untuk membuka *Course Workspace Hub* dengan tautan cepat ke sub-data).
   - Seksi `Baru Dibuka` (*Recent Notes*).
   - Bagian bawah: `Profil & Biodata`, tombol ganti tema (Terang/Gelap), indikator status koneksi/draft, dan `Logout`.
2. **Topbar Kontekstual:**
   - Tombol toggle sidebar (mobile & desktop).
   - *Breadcrumb* ala Notion (contoh: `Studify / Semester 5 / Tata Kelola TI / Catatan Pertemuan 4`).
   - Aksi cepat halaman (`+ Tambah`, `Sematkan`, `Mode Fokus`, tombol ganti tampilan `Daftar | Kanban | Kalender | Galeri`).
3. **Kanvas Konten Utama (*Paper-like Canvas*):**
   - Area baca/tulis bersih dengan ruang putih lega, tipografi nyaman dibaca lama, tanpa elemen dekoratif berlebihan.

---

## 5. Kebutuhan Fungsional Detail (*Functional Requirements*)

> Setiap kebutuhan di bawah ditulis sebagai **Contextual Intent** untuk Hermes & OpenCode lengkap dengan *Acceptance Criteria* yang dapat diuji.

### `FR-01` — Autentikasi & Manajemen Sesi
- **Intent:** Sistem menyediakan akses privat berbasis akun agar setiap mahasiswa memiliki ruang kerja akademik pribadi yang terisolasi dan aman.
- **User Story:** Sebagai mahasiswa, saya ingin mendaftar akun baru, masuk menggunakan email/NIM dan kata sandi, serta keluar dengan aman agar data perkuliahan saya hanya bisa diakses oleh saya.
- **Aturan Bisnis:**
  - Registrasi wajib mengisi: Nama Lengkap, Email (unik), NIM (opsional saat registrasi atau unik bila diisi), Program Studi, Kata Sandi, dan Konfirmasi Kata Sandi.
  - Login dapat menggunakan Email (dan mendukung NIM apabila sudah diisi pada biodata — lihat `ARCHITECTURE.md` atau batasi ke Email jika disederhanakan; default: Email + Password dengan opsi `Ingat Saya`).
  - Apabila kredensial login salah, sistem **wajib menampilkan pesan kesalahan eksak**: `"User/Password Tidak Sesuai"` (selaras dengan **Tabel 1. Hasil Uji Black Box halaman Login** pada draf jurnal).
  - Setelah login berhasil, mahasiswa diarahkan ke halaman utama aplikasi (`Dashboard`).
- **Acceptance Criteria:**
  - [ ] Pengguna baru dapat registrasi dan diarahkan ke `Dashboard` dengan panduan *empty state* yang ramah pemula.
  - [ ] Input email & password benar membawa pengguna ke menu utama (`Dashboard`).
  - [ ] Input email/password salah menampilkan pesan `"User/Password Tidak Sesuai"` tanpa membocorkan apakah email tersebut terdaftar.
  - [ ] Halaman workspace tidak dapat diakses tanpa sesi autentikasi (redirect ke `/login`).
  - [ ] Logout menghapus sesi server dan meregenerasi CSRF token.

### `FR-02` — Update Biodata & Preferensi Workspace (`<<extend>>` dari Login)
- **Intent:** Setelah masuk, mahasiswa dapat melengkapi/memperbarui biodata akademik serta menyesuaikan preferensi tampilan ruang kerja Studify.
- **Aturan Bisnis:**
  - Field biodata: Nama Lengkap, NIM, Program Studi, Fakultas, Semester Aktif, Email, dan Foto Profil/Inisial (opsional).
  - Fitur ubah kata sandi terpisah yang memverifikasi kata sandi lama.
  - Preferensi workspace: Tema (`Terang` / `Gelap`), dan status default sidebar.
- **Acceptance Criteria:**
  - [ ] Mahasiswa dapat memperbarui biodata dengan validasi duplikasi email/NIM.
  - [ ] Perubahan tema tersimpan di profil sehingga konsisten saat login ulang.
  - [ ] Perubahan kata sandi menolak kata sandi lama yang salah.

### `FR-03` — Dashboard Ringkasan Akademik (*Home Workspace*)
- **Intent:** Menampilkan pusat komando akademik harian begitu mahasiswa membuka Studify agar prioritas belajar langsung terlihat dalam satu layar.
- **Konten Utama:**
  - Sapaan personal + ringkasan tanggal & semester aktif.
  - **Pintasan Aksi Cepat (*Quick Actions*):** `+ Catatan Baru`, `+ Tugas Baru`, `+ Jadwal`, `+ Upload/Tautan Materi`.
  - **Ringkasan Angka (KPI Mini):** Jumlah tugas belum selesai, tugas jatuh tempo 7 hari ke depan, jadwal hari ini, total catatan/materi.
  - **Panel Jadwal Hari Ini & Ujian Terdekat** (menampilkan jadwal kuliah, ujian, proyek, atau kegiatan kemahasiswaan).
  - **Panel Tugas Mendekati Tenggat** (prioritas otomatis: *Terlambat* → *Hari Ini* → *H-1* → *H-3* → *7 Hari Ke Depan*, lengkap dengan tombol cepat tandai selesai).
  - **Panel Progres per Mata Kuliah** (bilah progres penyelesaian tugas `selesai / total`).
  - **Panel Disematkan (*Pinned*) & Catatan Terakhir Dibuka** untuk melanjutkan belajar dalam 1 klik.
- **Acceptance Criteria:**
  - [ ] Dashboard hanya menampilkan data milik mahasiswa yang sedang login.
  - [ ] Untuk pengguna baru tanpa data, tampil *onboarding checklist* ringkas (misal: *"1. Tambah Mata Kuliah → 2. Buat Catatan Pertama → 3. Atur Jadwal"*).
  - [ ] Tombol tandai selesai pada tugas di dashboard langsung memperbarui status dan progres.

### `FR-04` — Ruang Mata Kuliah Terpadu (*Course Workspace Hub*)
- **Intent:** Menggantikan fungsi *linked relational database* Notion yang rumit menjadi halaman hub mata kuliah siap pakai sehingga mahasiswa tidak perlu merakit relasi manual.
- **Aturan Bisnis:**
  - Data mata kuliah: Nama MK, Kode MK (opsional), SKS (opsional), Dosen Pengampu, Ruangan default, Semester, Ikon Emoji/Inisial, Warna Label, Deskripsi/Ringkasan Silabus (Markdown ringan), status `Disematkan` dan `Diarsipkan` (untuk MK semester lalu).
  - Menghapus mata kuliah **tidak boleh** menghapus diam-diam catatan/materi tanpa peringatan konfirmasi; relasi menggunakan `nullOnDelete` atau opsi arsip agar data belajar tetap aman.
- **Tampilan *Course Hub* (Tab Terintegrasi):**
  - Tab **Ringkasan:** Info MK, silabus singkat/tujuan belajar, bilah progres tugas, daftar jadwal MK ini.
  - Tab **Catatan:** Seluruh catatan yang terhubung ke MK tersebut + tombol buat catatan langsung terikat ke MK ini.
  - Tab **Tugas:** Daftar/Kanban tugas MK tersebut.
  - Tab **Materi:** Dokumen & tautan kuliah MK tersebut.
  - Tab **Jadwal:** Pertemuan rutin & ujian MK tersebut.
- **Acceptance Criteria:**
  - [ ] CRUD mata kuliah berjalan lengkap dengan filter per semester dan status arsip.
  - [ ] Membuat catatan/tugas/materi dari dalam *Course Hub* otomatis mengisi relasi mata kuliahnya.

### `FR-05` — Catatan Perkuliahan Bergaya Blok (*Notion-like Notes*)
- **Intent:** Menyediakan ruang pencatatan kuliah yang rapi, terstruktur, mendukung hierarki sub-halaman, template siap pakai, dan aman terhadap koneksi tidak stabil.
- **Aturan Bisnis & Fitur:**
  - Mendukung pengelompokan ke **Mata Kuliah** (atau catatan umum tanpa MK) serta **Sub-halaman** (*nested page* maksimal 1–2 level agar navigasi tetap sederhana bagi pemula).
  - **Starter Templates (Siap Pakai):**
    1. *Halaman Kosong*
    2. *Catatan Pertemuan Kuliah* (Tujuan Pembelajaran, Poin Materi, Istilah Penting, Pertanyaan/Rangkuman, Tindak Lanjut)
    3. *Ringkasan Persiapan Ujian* (Cakupan Materi, Rumus/Konsep Kunci, Latihan Soal Checklist)
    4. *Catatan Tugas Kelompok* (Daftar Anggota, Pembagian Tugas, Tautan Referensi, Catatan Rapat)
  - **Pengalaman Editor Bergaya Notion Ringan:**
    - Judul halaman inline, pilihan ikon emoji sederhana, warna header opsional, *tags* (dipisah koma).
    - Toolbar cepat + menu **`/` (*Slash Command*)** saat mengetik `/` di baris baru: `/judul` (H2/H3), `/checklist`, `/poin`, `/angka`, `/callout` (kotak sorotan), `/kode`, `/kutipan`, `/tabel`, `/divider`.
    - Mode **Tulis**, **Split Preview**, dan **Baca Bersih** (*Reading Mode*).
    - Fitur **Sematkan (*Pin*)**, **Duplikat**, dan **Arsipkan/Pulihkan**.
  - **Pelacakan:** Mencatat `last_opened_at` otomatis untuk daftar *Baru Dibuka* di sidebar dan dashboard.
- **Acceptance Criteria:**
  - [ ] Mahasiswa dapat membuat catatan dari template dalam maksimal 2 klik.
  - [ ] Output HTML hasil render Markdown/blok disanitasi secara ketat (bebas XSS).
  - [ ] Sub-halaman tampil rapi di bawah halaman induk dan melalui *breadcrumb*.
  - [ ] Draft tulisan tersimpan otomatis ke `localStorage` secara berkala saat mengetik dan dapat dipulihkan bila halaman ter-refresh atau koneksi gagal.

### `FR-06` — Manajemen Tugas Akademik & Pemantauan Progres
- **Intent:** Membantu mahasiswa mengelola tugas individu maupun kelompok berdasarkan mata kuliah dan tenggat waktu, lengkap dengan pengingat visual dan pelacakan progres penyelesaian.
- **Aturan Bisnis & Fitur:**
  - Atribut tugas: Judul, Deskripsi, Mata Kuliah (opsional), **Jenis Tugas** (`Individu` / `Kelompok`), Catatan Anggota Kelompok (muncul jika `Kelompok`), Tenggat Waktu (*date & time*), Prioritas (`Rendah`, `Sedang`, `Tinggi`), Status (`Belum Dikerjakan`, `Sedang Dikerjakan`, `Selesai`), Pengaturan Pengingat (`H-7`, `H-3`, `H-1`, `Hari-H`, atau nonaktif).
  - **Sub-tugas / Checklist Progres:** Mahasiswa dapat memecah satu tugas besar menjadi daftar cek (*contoh: Riset jurnal → Buat BAB 1 → Review kelompok → Submit*) dengan hitungan progres otomatis (`2/4 selesai`).
  - **Dua Tampilan Pre-Built (Tanpa Setup):**
    1. **Tampilan Daftar/Tabel:** Filter berdasarkan Mata Kuliah, Status, Jenis (`Individu`/`Kelompok`), Prioritas, serta pencarian judul; urutkan berdasarkan tenggat terdekat.
    2. **Tampilan Papan Kanban (3 Kolom):** `Belum Dikerjakan` | `Sedang Dikerjakan` | `Selesai` dengan pindah status cepat (drag-and-drop & tombol fallback ramah sentuhan/mobile).
  - **Indikator Pengingat Visual:** Lencana warna otomatis berdasarkan tenggat (`Terlambat`, `Hari Ini`, `Besok`, `H-3`, dst.) kecuali tugas sudah `Selesai`.
- **Acceptance Criteria:**
  - [ ] Mahasiswa dapat melakukan CRUD tugas beserta sub-tugas checklist.
  - [ ] Perubahan status di Kanban maupun Daftar langsung tersimpan ke database dan memengaruhi KPI & progres di Dashboard serta *Course Hub*.
  - [ ] Filter kombinasi (misal MK + Status + Jenis) berjalan akurat.

### `FR-07` — Perencanaan Jadwal Akademik
- **Intent:** Menyatukan seluruh jadwal penting perkuliahan dalam satu tempat sehingga tidak ada kelas, ujian, deadline tugas, proyek, atau kegiatan kemahasiswaan yang terlewat.
- **Aturan Bisnis & Fitur:**
  - Kategori jadwal: `Kuliah`, `Ujian (UTS/UAS)`, `Proyek`, `Kegiatan Kemahasiswaan`.
  - Tipe waktu: **Rutin Mingguan** (misal setiap Senin `08:00–09:40` untuk kuliah reguler) atau **Tanggal Tertentu (*One-Time*)** (untuk ujian, seminar, deadline proyek, rapat UKM).
  - Atribut: Judul, Mata Kuliah (opsional), Kategori, Hari/Tanggal, Jam Mulai & Jam Selesai (validasi `end_time > start_time`), Ruangan/Lokasi atau Link Meeting, Catatan Ringkas, Warna Label.
  - **Integrasi Otomatis Deadline Tugas:** Tenggat waktu dari `FR-06` (`tasks` yang belum selesai) ikut ditampilkan di kalender/agenda sebagai item bertanda khusus `Deadline Tugas` (bisa diaktifkan/nonaktifkan dengan toggle filter).
  - **Tiga Tampilan Pre-Built:** `Agenda Hari Ini`, `Jadwal Mingguan (Senin–Minggu)`, dan `Kalender Bulanan`.
- **Acceptance Criteria:**
  - [ ] Validasi menolak jam selesai yang lebih awal atau sama dengan jam mulai.
  - [ ] Jadwal rutin kuliah muncul tepat pada hari yang sesuai di tampilan mingguan & kalender bulanan.
  - [ ] Deadline tugas tampil otomatis di kalender dan menghilang dari pengingat aktif bila status diubah menjadi `Selesai`.

### `FR-08` — Penyimpanan Materi Pembelajaran (Dokumen & Tautan)
- **Intent:** Menyediakan pustaka materi kuliah terpusat agar dokumen dan tautan referensi tidak tenggelam di riwayat chat grup kelas.
- **Aturan Bisnis & Fitur:**
  - Mendukung dua sumber materi:
    1. **Unggahan File Dokumen:** Format diperbolehkan `.pdf`, `.doc`, `.docx`, `.ppt`, `.pptx`, `.xls`, `.xlsx`, `.txt`, `.jpg`, `.jpeg`, `.png` (maksimal **10 MB** per file).
    2. **Tautan Eksternal (*URL*):** Link Google Drive, YouTube kuliah, jurnal/DOI, artikel web, repositori kode (validasi wajib skema `http://` atau `https://`).
  - Atribut metadata: Judul, Deskripsi Singkat, Mata Kuliah (opsional), Kategori Materi (`Slide`, `Modul`, `Jurnal`, `Video`, `Referensi`, `Lainnya`), Tags, Status `Disematkan`.
  - **Akses Aman:** File tersimpan di penyimpanan privat server dan diunduh melalui endpoint terautentikasi (bukan tautan publik langsung yang mudah ditebak).
  - **Dua Tampilan Pre-Built:** `Galeri Kartu` (ikon jenis file/tautan, ukuran, tag) dan `Tabel Ringkas`.
- **Acceptance Criteria:**
  - [ ] Upload file di luar ekstensi izin atau di atas 10 MB ditolak dengan pesan Bahasa Indonesia yang jelas.
  - [ ] URL tidak valid atau berskema berbahaya (misal `javascript:`) ditolak.
  - [ ] Pengguna B tidak dapat mengunduh file milik Pengguna A walaupun mengetahui ID materi tersebut.
  - [ ] Menghapus materi file turut membersihkan file fisik di storage server.

### `FR-09` — Pencarian Global Cepat (`Ctrl+K` / Quick Find)
- **Intent:** Memungkinkan mahasiswa menemukan catatan, tugas, mata kuliah, jadwal, atau materi dalam hitungan detik dari halaman mana pun seperti *Quick Find* Notion.
- **Aturan Bisnis:**
  - Dapat dibuka via klik kolom cari di sidebar atau pintasan keyboard `Ctrl+K` (atau `Cmd+K`).
  - Mencari secara simultan di: `courses`, `notes` (judul/konten/tags), `tasks` (judul/deskripsi), `schedules` (judul/lokasi), `materials` (judul/deskripsi/tags/nama file).
  - Hasil dikelompokkan berdasarkan jenis item (maks. 5 hasil teratas per kategori) dan langsung menuju halaman terkait saat diklik atau dipilih dengan tombol panah + `Enter`.
- **Acceptance Criteria:**
  - [ ] `Ctrl+K` membuka modal fokus ke input pencarian; `Esc` menutup modal.
  - [ ] Hasil hanya menampilkan data milik mahasiswa yang sedang login.
  - [ ] Input dengan kata kunci pendek/kosong menampilkan daftar *Halaman Disematkan* dan *Baru Dibuka*.

### `FR-10` — Ketahanan Draft Lokal & Indikator Koneksi
- **Intent:** Memitigasi ketergantungan koneksi internet penuh (temuan Vintreswari et al., 2025) agar pekerjaan mahasiswa tetap aman saat sinyal kampus melemah.
- **Aturan Bisnis:**
  - Pada form pembuatan/edit **Catatan** (`FR-05`), teks otomatis dicadangkan ke `localStorage` perangkat secara periodik (debounce ~1,5 detik) dengan kunci unik per pengguna & ID catatan.
  - Menampilkan indikator status ringkas: `Tersimpan`, `Menyimpan...`, `Draft Lokal Belum Sinkron`, atau `Offline`.
  - Saat halaman dimuat ulang dengan draft lokal yang lebih baru dari data server, tampilkan banner pilihan: **Pulihkan Draft Lokal** atau **Abaikan Draft**.
  - Setelah penyimpanan server berhasil (`HTTP 200/201/redirect sukses`), draft lokal terkait dibersihkan.
- **Acceptance Criteria:**
  - [ ] Simulasi koneksi dimatikan saat mengetik catatan menampilkan status offline tanpa menghapus teks di editor.
  - [ ] Refresh halaman menampilkan opsi pemulihan draft lokal yang akurat.

---

## 6. Batasan Ruang Lingkup (*Out of Scope* — Versi 1.0)

Untuk mencegah *over-engineering* dan menjaga fokus MVP praktikum/penelitian R&D:
- **Tidak** membangun kolaborasi *real-time* multi-pengguna (CRDT/WebSocket cursor bersama seperti Google Docs/Notion Team).
- **Tidak** membangun integrasi API langsung ke Notion.so atau SIAKAD kampus eksternal.
- **Tidak** membangun panel Administrator / Dosen penuh pada rilis 1.0 (fokus pada aktor tunggal `Mahasiswa` sesuai *Use Case* draf).
- **Tidak** menyediakan aplikasi *native* Android/iOS (gunakan web responsif yang nyaman di layar ponsel).
- **Tidak** menyediakan fitur notifikasi email/WhatsApp push otomatis via *cron/queue* berbayar pada versi awal (pengingat berupa lencana & daftar prioritas aktif di dalam aplikasi; arsitektur siap diperluas kemudian).

---

## 7. Kebutuhan Non-Fungsional (*Non-Functional Requirements*)

| Kode | Kategori | Standar & Kriteria Terukur |
| :--- | :--- | :--- |
| **`NFR-01`** | **Usability & Learnability** | Pengguna baru dapat memahami navigasi inti dan membuat catatan/tugas pertama tanpa pelatihan teknis; UI seluruhnya dalam Bahasa Indonesia yang konsisten dengan label jelas dan *empty state* yang membantu (mengatasi Matte & Latuperissa, 2025 & Hanun et al., 2026). |
| **`NFR-02`** | **Security** | Hashing kata sandi aman (`bcrypt`), proteksi CSRF di semua form & AJAX, sanitasi output HTML (pencegahan XSS khususnya pada render catatan), query berparameter Eloquent (pencegahan SQLi), otorisasi kepemilikan di setiap record (*Policy* anti-IDOR), validasi ketat unggahan file, *rate limiting* di `/login` & `/register`. |
| **`NFR-03`** | **Performance & Ringan Bandwidth** | Menggunakan rendering HTML server (Blade) dengan aset CSS/JS ringan tanpa bundler berat di server produksi; pagination pada daftar catatan/tugas/materi (>15–20 item); debounce pada auto-save & pencarian cepat. |
| **`NFR-04`** | **Reliability & Resilience** | Tidak menampilkan *stack trace* atau detail error SQL kepada pengguna akhir (`APP_DEBUG=false` di produksi); transaksi DB untuk aksi majemuk; cadangan draft `localStorage` pada editor catatan (mengatasi Vintreswari et al., 2025). |
| **`NFR-05`** | **Responsiveness & Compatibility** | Tampilan rapi pada resolusi mobile (`360px+`), tablet (`768px+`), dan desktop (`1280px+`) di browser modern (Chrome, Edge, Firefox, Safari). |
| **`NFR-06`** | **Maintainability** | Struktur mengikuti MVC + Service Layer + Form Request + Policy dengan standar PSR-12 agar mudah dilanjutkan oleh anggota tim maupun agen AI berikutnya. |
| **`NFR-07`** | **Accessibility** | Kontras teks memenuhi rasio baca nyaman (termasuk mode gelap), seluruh aksi utama dapat dijangkau keyboard (`Tab`, `Enter`, `Esc`, `Ctrl+K`), dan atribut `aria-label` pada tombol berbasis ikon. |
| **`NFR-08`** | **Deployability** | Berjalan lancar di lingkungan lokal **XAMPP (Windows, PHP 8.x, MySQL)** serta kompatibel dengan **shared hosting (seperti InfinityFree)** tanpa ketergantungan Redis, Worker Daemon, atau Node runtime aktif di server produksi. |

---

## 8. Matriks Pengujian *Black Box* (Selaras dengan Tabel 1 Draf Jurnal)

Hasil pengujian berikut menjadi tolok ukur keberhasilan rilis dan siap direkap ke bagian **HASIL DAN PEMBAHASAN** artikel jurnal Kelompok 1:

| No. | Modul / Halaman | Skenario Input / Aksi | Output yang Diharapkan | Ref |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Login | User dan password diisi dengan benar | Tampil menu utama aplikasi (`Dashboard`) | Tabel 1 #1 |
| 2 | Login | User dan password diisi salah | Tampil pesan kesalahan `"User/Password Tidak Sesuai"` | Tabel 1 #2 |
| 3 | Registrasi | Data valid lengkap & email belum terdaftar | Akun tersimpan, sesi aktif, diarahkan ke Dashboard | FR-01 |
| 4 | Registrasi | Email sudah terdaftar atau password tidak cocok | Gagal registrasi, tampil pesan validasi Bahasa Indonesia | FR-01 |
| 5 | Update Biodata | Ubah Nama, NIM, Prodi, dan Tema lalu simpan | Data biodata & tema terbarui dan tetap bertahan saat login ulang | FR-02 |
| 6 | Mata Kuliah | Tambah mata kuliah baru & buka halaman *Course Hub* | Mata kuliah muncul di sidebar & tab Catatan/Tugas/Materi/Jadwal terhubung otomatis | FR-04 |
| 7 | Catatan | Buat catatan dari template *Catatan Pertemuan* + `/` callout | Catatan tersimpan & terformat rapi, muncul di *Baru Dibuka* | FR-05 |
| 8 | Catatan (Keamanan) | Masukkan tag `<script>alert(1)</script>` ke isi catatan | Tag tidak dieksekusi; konten ter-escape/tersanitasi aman | FR-05 / NFR-02 |
| 9 | Catatan (Resilience) | Ketik catatan → matikan jaringan/simulasikan offline → refresh | Muncul indikator offline & banner pemulihan draft lokal | FR-10 |
| 10 | Tugas | Tambah tugas Kelompok + 3 sub-tugas, pindahkan ke `Selesai` di Kanban | Status & progres berubah (`3/3`), KPI Dashboard ikut terbarui | FR-06 |
| 11 | Jadwal | Input jadwal dengan jam selesai < jam mulai | Validasi menolak dengan pesan kesalahan yang jelas | FR-07 |
| 12 | Jadwal | Tambah jadwal Ujian & aktifkan filter *Deadline Tugas* | Jadwal ujian dan tenggat tugas belum selesai tampil di kalender | FR-07 |
| 13 | Materi (File) | Upload file `.pdf` (<10 MB) lalu unduh oleh akun pemilik | Upload berhasil dan file terunduh utuh | FR-08 |
| 14 | Materi (Keamanan) | Upload `.php`/`.exe` atau akses ID materi milik akun lain | Ditolak validasi (upload) / ditolak `403 Forbidden` (akses ID lain) | FR-08 / NFR-02 |
| 15 | Pencarian Global | Tekan `Ctrl+K` dan ketik nama mata kuliah / kata kunci catatan | Modal menampilkan hasil dikelompokkan sesuai data milik pengguna | FR-09 |

---

## 9. Panduan *Intent Prompting* (Untuk Hermes & OpenCode)

Mengikuti prinsip *Requirement Engineering × Intent Prompting*:
- **JANGAN TULIS:** *"Buatkan halaman catatan dan tugas yang mirip Notion."* (Terlalu kabur, memicu *Vibe Coding* & ketidakpastian 4x lipat).
- **TULIS (Contextual Intent):** *"Implementasikan Task `T-5.3` di `TASKS.md`: buat `NoteController` + `NoteService` untuk CRUD catatan perkuliahan yang mendukung `course_id` dan `parent_note_id`, mengacu pada `FR-05` di `REQUIREMENTS.md`, membatasi akses melalui `NotePolicy` sesuai `ARCHITECTURE.md`, dan menerapkan sanitasi Markdown anti-XSS sesuai `RULES.md`."*
