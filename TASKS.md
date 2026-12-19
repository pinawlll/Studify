# TASKS.md — Studify

> **Pilar 4: The Execution (Sprint Backlog & Prinsip W5HH)**
> Dokumen ini memecah pengembangan **Studify** menjadi tugas-tugas mikro berurutan (*micro-tasks*) agar **Hermes** dan **OpenCode** tidak mengalami *prompt overload*. Setiap fase diakhiri **Exit Gate (Evaluasi Manusia / Human-in-the-Loop)** yang wajib disetujui sebelum lanjut ke fase berikutnya.

---

## 1. Kerangka Prinsip W5HH (Konteks Proyek Studify)

| Dimensi | Jawaban Terukur untuk Studify |
| :--- | :--- |
| **What** (Apa yang dibangun?) | Website **Studify**: ruang kerja akademik terpadu bergaya **Notion.so versi kampus** (Dashboard, Course Hub, Catatan Blok + Template, Tugas Individu/Kelompok + Kanban + Checklist, Jadwal + Kalender + Deadline terintegrasi, Materi File/Tautan, Quick Find `Ctrl+K`, & Draft Lokal Offline). |
| **Why** (Mengapa dibangun?) | Mengatasi fragmentasi platform belajar mahasiswa serta tiga kelemahan Notion langsung (kurva belajar, kerumitan *database*, dan ketergantungan internet stabil) dalam penelitian R&D mahasiswa UIN Sultan Aji Muhammad Idris Samarinda. |
| **When** (Kapan dieksekusi?) | Bertahap melalui **10 Fase (Fase 0 – Fase 9)**; setiap siklus agen mengerjakan maksimal 1 *Task ID* (atau 1 sub-task terukur) lalu berhenti untuk verifikasi. |
| **Who** (Siapa pelakunya?) | **Tim Mahasiswa (Kelompok 1)** sebagai *Human Orchestrator & Gatekeeper*; **Hermes** sebagai perencana & peninjau; **OpenCode** sebagai eksekutor koding & runner test. |
| **Where** (Di mana dibangun & dijalankan?) | Lokal di **Windows + XAMPP (PHP 8.x, MySQL)**; repositori Git lokal; siap di-deploy ke **shared hosting (seperti InfinityFree)**. |
| **How** (Bagaimana caranya?) | Siklus **Plan → Execute → Verify → Report → Human Approve**, TDD untuk logika inti, Blade + Tailwind + Alpine.js ringan, MVC + Service Layer + Policy. |
| **How much** (Berapa besar ruang lingkup?) | 1 aktor (`Mahasiswa`), 7 tabel domain utama, 1 template registry, ~35 *micro-tasks* terukur, dan 15 skenario uji *Black Box* (selaras Tabel 1 draf jurnal). |

---

## 2. Alur Kerja Siklus Agen (Hermes → OpenCode → Manusia)

Gunakan pola prompt ringkas ini agar kedua agen selalu sinkron tanpa meledakkan *context window*:

1. **Langkah A — Plan (Hermes):**
   > *"Baca `REQUIREMENTS.md`, `ARCHITECTURE.md`, `RULES.md`, dan `TASKS.md`. Susun rencana teknis singkat dan daftar file target untuk **Task `T-x.y`** saja (jangan ubah kode di luar scope `T-x.y`)."*
2. **Langkah B — Execute & Verify (OpenCode):**
   > *"Berdasarkan rencana untuk **Task `T-x.y`** serta batasan di `ARCHITECTURE.md` dan `RULES.md`, tulis test terlebih dahulu (bila berlaku), implementasikan perubahan minimal, lalu jalankan perintah verifikasi yang relevan dan laporkan diff + hasil test."*
3. **Langkah C — Review & Report (Hermes / Cek Manusia):**
   > Periksa checklist *Code Review & SAST* di `RULES.md` §9. Jika sesuai, ubah `[ ]` menjadi `[x]`, lakukan commit Git (`feat(...)` / `test(...)`), dan lanjut ke *Task ID* berikutnya.

---

## 3. Daftar Tugas Berurutan (*Sprint Backlog*)

### Fase 0 — Audit Lingkungan & Persiapan Proyek
- [ ] **T-0.1 — Audit Lingkungan Lokal:** Periksa versi PHP (`php -v`), Composer (`composer -V`), ekstensi PHP wajib (`mbstring`, `pdo_mysql`, `fileinfo`, `openssl`, `xml`, `curl`), Node/NPM, dan koneksi MySQL XAMPP.
  - *Verifikasi:* Output versi & ekstensi terkonfirmasi tanpa error.
- [ ] **T-0.2 — Inisialisasi Proyek Laravel & Git:** Buat proyek Laravel `studify`, salin keempat berkas Markdown (`REQUIREMENTS.md`, `ARCHITECTURE.md`, `RULES.md`, `TASKS.md`) ke root proyek, inisialisasi `.gitignore` (pastikan `.env` & `storage/app/private` terabaikan), dan atur `.env` untuk database MySQL `studify` (UTF-8 `utf8mb4`).
  - *Target:* `composer.json`, `.env.example`, `.gitignore`, koneksi DB diuji.
  - *Verifikasi:* `php artisan migrate:status` terhubung ke MySQL.
- [ ] **T-0.3 — Konfigurasi Frontend Ringan (Tailwind + Alpine.js + Vite):** Siapkan token warna ala Notion.so di `resources/css/app.css` (mode terang & mode gelap, aksen `#0F766E`), instal Alpine.js bila belum tersedia, dan pastikan pipeline `npm run build` berjalan mulus.
  - *Target:* `package.json`, `vite.config.js`, `resources/css/app.css`, `resources/js/app.js`.
  - *Verifikasi:* `npm run build` sukses & `php artisan test` baseline hijau.
- [ ] **EXIT GATE FASE 0:** Persetujuan manusia atas lingkungan, struktur awal, dan baseline test.

---

### Fase 1 — Database, Enum, Model, Policy & Seeder Demo
- [ ] **T-1.1 — Buat PHP Enums:** Buat `TaskType`, `TaskPriority`, `TaskStatus`, `ScheduleCategory`, dan `MaterialCategory` di `app/Enums/` lengkap dengan label Bahasa Indonesia & kelas badge warna.
- [ ] **T-1.2 — Migrasi Skema 7 Tabel Utama:** Perbarui migrasi `users` (`nim`, `prodi`, `fakultas`, `current_semester`, `avatar_path`, `theme_preference`, `sidebar_collapsed`) dan buat migrasi untuk `courses`, `notes` (termasuk `parent_note_id` self-ref & `softDeletes`), `tasks`, `task_checklists`, `schedules`, dan `materials` lengkap dengan FK (`cascade`/`nullOnDelete`) dan indeks sesuai `ARCHITECTURE.md` §6.
  - *Verifikasi:* `php artisan migrate:fresh` berjalan tanpa error.
- [ ] **T-1.3 — Model Eloquent, Casts & Relasi:** Implementasikan `User`, `Course`, `Note`, `Task`, `TaskChecklist`, `Schedule`, dan `Material` dengan `$fillable` eksplisit, casts Enum/boolean/datetime, relasi lengkap, serta scope `scopeOwnedBy($query, User $user)`.
- [ ] **T-1.4 — Policy Otorisasi (Anti-IDOR):** Buat `CoursePolicy`, `NotePolicy`, `TaskPolicy`, `SchedulePolicy`, dan `MaterialPolicy` serta daftarkan/pastikan auto-discovery aktif. Seluruh aksi `view/update/delete/download` wajib memverifikasi `$user->id === $model->user_id`.
- [ ] **T-1.5 — Factory & `StudifyDemoSeeder` Kampus:** Buat factory untuk seluruh model dan seeder demo lokal (akun mahasiswa uji non-produksi dengan kredensial hanya di seeder lokal, 4 contoh mata kuliah, beberapa catatan berhierarki, tugas individu/kelompok + checklist, jadwal kuliah/ujian/UKM, dan tautan materi).
  - *Catatan Keamanan:* Jangan gunakan password lemah di lingkungan produksi; seeder demo hanya untuk pengujian lokal.
  - *Verifikasi:* `php artisan migrate:fresh --seed` berhasil dan data tampil teratur di MySQL.
- [ ] **EXIT GATE FASE 1:** Tinjauan skema DB, indeks, `$fillable`, dan kebijakan `ON DELETE SET NULL`.

---

### Fase 2 — Autentikasi, Rate Limiting & Update Biodata (`FR-01`, `FR-02`)
- [ ] **T-2.1 — [TDD] Feature Test Autentikasi & Biodata:** Tulis `tests/Feature/AuthTest.php` dan `tests/Feature/ProfileTest.php` mencakup:
  - Login valid → redirect `/dashboard` (Tabel 1 #1).
  - Login salah → pesan eksak **`"User/Password Tidak Sesuai"`** (Tabel 1 #2).
  - Rate limit login, registrasi valid/duplikat email, logout regenerasi token.
  - Akses `/dashboard` tanpa login → redirect `/login`.
  - Update biodata, ganti tema, ubah password (tolak password lama salah).
- [ ] **T-2.2 — `AuthController`, Form Requests & Views Minimalis:** Implementasikan `LoginRequest`, `RegisterRequest`, `AuthController` (sesuai `RULES.md` §5: `session()->regenerate()`), route dengan `throttle:5,1`, serta halaman `layouts/guest.blade.php`, `auth/login.blade.php`, dan `auth/register.blade.php` bergaya bersih ala Notion.
- [ ] **T-2.3 — `ProfileController` (`<<extend>>` Update Biodata):** Implementasikan `UpdateProfileRequest`, `UpdatePasswordRequest`, endpoint `PATCH /profile/preferences` (simpan tema terang/gelap & state sidebar), dan view `profile/edit.blade.php`.
  - *Verifikasi:* `php artisan test --filter="AuthTest|ProfileTest"` lulus seluruhnya.
- [ ] **EXIT GATE FASE 2:** Uji manual kasus #1–#5 Matriks *Black Box* + tinjauan keamanan sesi/CSRF.

---

### Fase 3 — Kerangka Workspace Notion.so & Quick Find (`Ctrl+K`)
- [ ] **T-3.1 — Komponen Blade Reusable (DRY):** Buat `<x-alert />`, `<x-badge />`, `<x-confirm-modal />`, `<x-empty-state />`, `<x-view-switcher />`, dan `<x-command-palette />` di `resources/views/components/`.
- [ ] **T-3.2 — `SidebarComposer` & Layout 3-Zona (`app.blade.php`):** Buat `ViewServiceProvider` + `SidebarComposer` (eager-load ringan: daftar disematkan, pohon mata kuliah, 5 catatan terakhir dibuka). Bangun `resources/views/components/sidebar.blade.php` dan `resources/views/layouts/app.blade.php` dengan drawer mobile, collapsible desktop, breadcrumb topbar, indikator status koneksi, serta toggle mode gelap.
  - *Guardrail:* Pastikan **nol** kueri DB di file `.blade.php`.
- [ ] **T-3.3 — [TDD] `GlobalSearchService` & Endpoint `Ctrl+K`:** Tulis `tests/Feature/SearchTest.php` (isolasi user, pencarian lintas 5 entitas, input kosong menampilkan pinned/recent), lalu implementasikan `GlobalSearchService`, `SearchController@quick`, dan `resources/js/command-palette.js` (shortcut `Ctrl+K`/`Cmd+K`, navigasi panah + `Enter`, `Esc`).
  - *Verifikasi:* `php artisan test --filter=SearchTest` lulus & uji `Ctrl+K` di browser.
- [ ] **EXIT GATE FASE 3:** Uji visual desktop `1280px` & mobile `360px`, mode terang/gelap, dan navigasi keyboard.

---

### Fase 4 — Ruang Mata Kuliah Terpadu / *Course Workspace Hub* (`FR-04`)
- [ ] **T-4.1 — [TDD] Test CRUD, Pin/Arsip & Isolasi MK:** Tulis `tests/Feature/CourseTest.php` (termasuk pembuktian hapus MK menjaga catatan/tugas via `nullOnDelete` dan pengguna lain ditolak `403`).
- [ ] **T-4.2 — `CourseService`, `CourseController` & Form Requests:** Implementasikan CRUD lengkap, toggle pin, toggle arsip, serta agregasi data *Course Hub* (ringkasan progres tugas, catatan, tugas, jadwal, materi MK terkait).
- [ ] **T-4.3 — Views `courses/` (`index`, `create`, `edit`, `show`):** Bangun tampilan grid kartu ruang kelas (filter semester & arsip) dan halaman **`courses/show.blade.php` (*Course Workspace Hub*)** dengan tab terpadu: `Ringkasan`, `Catatan`, `Tugas`, `Materi`, `Jadwal`, serta tombol aksi cepat yang otomatis mengikat `course_id`.
  - *Verifikasi:* `php artisan test --filter=CourseTest` lulus seluruhnya.
- [ ] **EXIT GATE FASE 4:** Pastikan pengguna bisa mengelola satu mata kuliah dari satu halaman hub tanpa merakit database manual.

---

### Fase 5 — Catatan Perkuliahan Bergaya Blok & Draft Lokal Offline (`FR-05`, `FR-10`)
- [ ] **T-5.1 — Registry *Starter Templates*:** Buat `config/studify_templates.php` berisi 4 template siap pakai: `blank`, `lecture` (*Catatan Pertemuan Kuliah*), `exam_prep` (*Ringkasan Persiapan Ujian*), dan `group_task` (*Catatan Tugas Kelompok*).
- [ ] **T-5.2 — [TDD] `MarkdownSanitizerService` (Anti-XSS):** Tulis `tests/Unit/MarkdownSanitizerServiceTest.php` (heading, list, checklist, callout `> [!NOTE]`, kode, tabel, pembatas, serta penolakan `<script>`, `onerror=`, `<iframe>`, `javascript:` URL). Implementasikan servicenya sesuai `RULES.md` §5.
- [ ] **T-5.3 — [TDD] `NoteService`, `NoteController` & Sub-halaman:** Tulis `tests/Feature/NoteTest.php` (CRUD, template, hierarki `parent_note_id`, pin, arsip, duplikat, `last_opened_at`, endpoint `autosave`, `preview`, dan anti-IDOR), lalu implementasikan service, request, dan controller.
- [ ] **T-5.4 — Editor Catatan Bergaya Notion + Slash Command (`/`):** Bangun `resources/js/note-editor.js` dan views `notes/` (`index`, `create`, `edit`, `show`) dengan:
  - Pemilihan template 1–2 klik, ikon emoji, tags, dropdown MK/halaman induk.
  - Menu **`/`** (`/judul`, `/subjudul`, `/checklist`, `/poin`, `/angka`, `/callout`, `/kutipan`, `/kode`, `/tabel`, `/divider`) + toolbar tombol cepat ramah mobile.
  - Mode `Tulis` | `Split Preview` | `Baca Bersih` dan breadcrumb sub-halaman.
- [ ] **T-5.5 — Auto-save Draft Server + Cadangan Offline `localStorage`:** Integrasikan penyimpanan periodik debounce `1500 ms` ke `localStorage` (`studify:draft:u{user}:note:{id|new}`), listener `online`/`offline`, badge status (`Tersimpan`, `Menyimpan...`, `Draft Lokal`, `Offline`), serta banner **Pulihkan Draft Lokal** / **Abaikan Draft**.
  - *Verifikasi:* `php artisan test --filter="MarkdownSanitizerServiceTest|NoteTest"` lulus; simulasi offline di DevTools tidak menghilangkan ketikan.
- [ ] **EXIT GATE FASE 5:** Uji keamanan XSS (#8), template (#7), dan ketahanan draft offline (#9) di Matriks *Black Box*.

---

### Fase 6 — Manajemen Tugas (Individu/Kelompok), Kanban & Checklist (`FR-06`)
- [ ] **T-6.1 — [TDD] `TaskService` & Sub-tugas Checklist:** Tulis `tests/Unit/TaskServiceTest.php` (logika label tenggat `Terlambat`/`Hari Ini`/`H-1`/`H-3`, pengisian otomatis `completed_at`, kalkulasi progres checklist) dan `tests/Feature/TaskTest.php` (CRUD, filter kombinasi MK/status/jenis/prioritas, pindah status Kanban, checklist toggle, anti-IDOR).
- [ ] **T-6.2 — `TaskService`, `TaskController` & `TaskChecklistController`:** Implementasikan seluruh logika bisnis, Form Requests (`group_members` opsional muncul untuk `kelompok`), dan endpoint JSON ringan `PATCH /tasks/{task}/status` serta endpoint checklist.
- [ ] **T-6.3 — Views `tasks/` Multi-View (`Daftar/Tabel` & `Papan Kanban`):** Bangun `resources/js/task-kanban.js` (drag-and-drop desktop + tombol pindah status ramah sentuhan mobile) dan partials `list` / `kanban`, lengkap dengan indikator pengingat tenggat dan progress bar sub-tugas.
  - *Verifikasi:* `php artisan test --filter="TaskServiceTest|TaskTest"` lulus seluruhnya.
- [ ] **EXIT GATE FASE 6:** Uji manual skenario tugas kelompok + sub-tugas + Kanban (#10).

---

### Fase 7 — Jadwal Akademik & Penyimpanan Materi Pembelajaran (`FR-07`, `FR-08`)
- [ ] **T-7.1 — [TDD] `ScheduleService` & Validasi Waktu:** Tulis `tests/Unit/ScheduleServiceTest.php` & `tests/Feature/ScheduleTest.php` (ekspansi jadwal rutin mingguan & satu-kali ke kalender bulanan, integrasi deadline tugas belum selesai, penolakan `end_time <= start_time`, anti-IDOR).
- [ ] **T-7.2 — `ScheduleController` & Views Multi-View:** Implementasikan controller/service dan views `schedules/` untuk tampilan `Agenda Hari Ini`, `Mingguan (Senin–Minggu)`, dan `Kalender Bulanan` dengan toggle tampilkan/sembunyikan *Deadline Tugas* serta filter kategori (`Kuliah`, `Ujian`, `Proyek`, `Kegiatan Kemahasiswaan`).
- [ ] **T-7.3 — [TDD] `MaterialStorageService` (Upload Aman & Anti-IDOR):** Tulis `tests/Feature/MaterialTest.php` (upload PDF valid, tolak `.php`/`.exe`/size >10 MB, tolak URL `javascript:`, download terautentikasi dengan `X-Content-Type-Options: nosniff`, hapus file fisik saat record dihapus, tolak Pengguna B dengan `403`).
- [ ] **T-7.4 — `MaterialController` & Views Multi-View:** Implementasikan penyimpanan UUID di disk privat `storage/app/private/materials/{user_id}/` (tanpa wajib symlink!), form toggle `Upload File` vs `Tautan Eksternal`, serta tampilan `Galeri Kartu` & `Tabel` dengan filter MK/tipe/kategori/tag.
  - *Verifikasi:* `php artisan test --filter="Schedule|Material"` lulus seluruhnya.
- [ ] **EXIT GATE FASE 7:** Uji manual skenario jadwal (#11–#12) & keamanan materi (#13–#14).

---

### Fase 8 — Dashboard Ringkasan / *Home Workspace* (`FR-03`)
- [ ] **T-8.1 — [TDD] `DashboardService`:** Tulis `tests/Feature/DashboardTest.php` (verifikasi agregasi KPI, urutan prioritas tugas dekat tenggat, jadwal hari ini + ujian terdekat, progres per MK, pinned & recent notes, dan isolasi antar pengguna). Implementasikan `DashboardService` dan `DashboardController@index`.
- [ ] **T-8.2 — View `dashboard/index.blade.php`:** Bangun *Home Workspace* tenang bergaya Notion lengkap dengan sapaan kontekstual, *Quick Actions*, bilah progres MK, tombol tandai selesai langsung di daftar tugas, serta *onboarding checklist* untuk pengguna baru.
  - *Verifikasi:* `php artisan test --filter=DashboardTest` lulus seluruhnya.
- [ ] **EXIT GATE FASE 8:** Uji alur *end-to-end* mahasiswa mulai dari daftar → buat MK → catatan → tugas → jadwal → materi → tampil utuh di Dashboard.

---

### Fase 9 — Uji *Black Box*, Audit Keamanan & Kesiapan Deploy
- [ ] **T-9.1 — Eksekusi Penuh Test Otomatis & Matriks *Black Box*:** Jalankan `php artisan test` keseluruhan; eksekusi manual 15 skenario pada `REQUIREMENTS.md` §8 dan catat hasilnya (siap dipindahkan ke tabel **HASIL DAN PEMBAHASAN** draf jurnal Kelompok 1).
- [ ] **T-9.2 — Audit Keamanan & Code Review (SAST Ringan):** Jalankan checklist `RULES.md` §9 (cek tidak ada `{!! !!}` liar, tidak ada `DB::raw` tidak ter-binding, tidak ada secret di Git, seluruh route terproteksi Policy, header keamanan download aktif, rate limit aktif).
- [ ] **T-9.3 — Uji Responsivitas & Simulasi Jaringan Lambat:** Periksa halaman utama pada viewport `360px`, `768px`, `1280px` serta uji throttling *Slow 3G* / *Offline* di Browser DevTools untuk memastikan performa ringan dan pemulihan draft `localStorage` berjalan mulus.
- [ ] **T-9.4 — Paket Persiapan Deploy (XAMPP → Shared Hosting):** Build aset produksi (`npm run build`), siapkan checklist konfigurasi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`/`database`, `QUEUE_CONNECTION=sync`), dan catatan struktur pemisahan core Laravel di luar `htdocs/` untuk deployment InfinityFree.
- [ ] **EXIT GATE FINAL:** Tanda tangan/persetujuan seluruh tim pengembang sebelum rilis & pengambilan tangkapan layar dokumentasi jurnal.

---

## 4. Log Risiko & Mitigasi

| Risiko | Dampak | Mitigasi dalam Desain |
| :--- | :--- | :--- |
| **Overload prompt pada Hermes / OpenCode** | Kode berantakan, file tak terkait ikut berubah | Batasi 1 *Task ID* per siklus + baca ulang hanya konteks relevan |
| **Symlink `storage:link` gagal di shared hosting** | File materi tidak bisa diakses | Disk privat `local` + streaming lewat `MaterialController@download` |
| **XSS dari render Markdown catatan** | Eksekusi skrip berbahaya di sesi mahasiswa | Sanitasi whitelist ketat di `MarkdownSanitizerService` + unit test khusus |
| **Koneksi kampus terputus saat menulis catatan** | Teks panjang hilang | Auto-save debounce ke `localStorage` + banner pemulihan draft |
| **Editor terlalu kompleks / berat** | Aplikasi lambat & sulit dipakai pemula | Gunakan Markdown ringan + slash menu custom + starter templates |
| **Hutang teknis / akses data lintas akun (IDOR)** | Kebocoran data mahasiswa lain | Policy wajib di seluruh resource + feature test isolasi antar user |
