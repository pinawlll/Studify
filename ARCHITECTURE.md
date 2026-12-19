# ARCHITECTURE.md — Studify

> **Pilar 2: Where & How (Cetak Biru Struktural & Guardrails)**
> Dokumen ini adalah pagar pembatas arsitektur (*guardrails*) bagi **Hermes** dan **OpenCode**. Setiap file baru, tabel, route, komponen UI, dan alur data wajib tunduk pada arsitektur ini guna mempertahankan **kohesi tinggi**, **coupling rendah**, dan mencegah efek *Big Ball of Mud*.

---

## 1. Tech Stack & Kesesuaian Lingkungan

Pemilihan stack mengutamakan kemudahan pengembangan lokal, kecepatan eksekusi pada koneksi kampus terbatas, serta kesiapan *deployment* ke shared hosting:

| Lapisan | Teknologi | Alasan Arsitektural |
| :--- | :--- | :--- |
| **Bahasa & Framework** | **PHP 8.x** + **Laravel** (kompatibel Laravel 13.x / lingkungan PHP 8.x XAMPP) | MVC kuat, Eloquent ORM aman dari SQLi, Policy & Form Request rapi, komunitas luas |
| **Database** | **MySQL / MariaDB** (InnoDB, `utf8mb4_unicode_ci`) | Standar bawaan XAMPP & shared hosting; mendukung transaksi dan foreign key |
| **Template & Styling** | **Laravel Blade** + **Tailwind CSS** (di-build lokal via Vite ke `public/build/`) | Rendering HTML server yang ringan di jaringan lambat; komponen reusable DRY |
| **Interaktivitas Ringan** | **Alpine.js** (dibundel ringan) + Vanilla JS modular | Cukup untuk sidebar lipat, dropdown, modal `Ctrl+K`, `/` slash menu, tab, dan *localStorage* draft tanpa SPA berat |
| **Editor & Parser Catatan** | Markdown terstruktur + toolbar & slash menu custom + **CommonMark/Parsedown aman (mode stripped/escaped HTML)** atau sanitizer whitelist | Ringan, mudah dicari via SQL `LIKE`, tidak memicu ketergantungan library editor raksasa; bebas XSS |
| **Ikon** | **Lucide Icons / Heroicons SVG inline** (subset komponen Blade) | Tajam, konsisten ala Notion, tidak bergantung CDN lambat saat produksi |
| **Local Dev** | Windows + **XAMPP** (`php8` + MySQL) | Lingkungan pengembangan langsung tim |
| **Target Deployment** | **Shared Hosting (seperti InfinityFree)** atau VPS ringan | Tidak membutuhkan Node server aktif, Redis, atau queue worker daemon di produksi |

---

## 2. Pola Arsitektur Berlapis: MVC + Service Layer + Policy

Memisahkan antarmuka, validasi, otorisasi, logika bisnis, dan akses data (*Separation of Concerns*):

```text
Browser / HTTP Request
        │
        ▼
┌──────────────────────────────┐
│  routes/web.php              │  Middleware: auth, throttle, verified/web
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│  Form Request & Policy       │  Validasi input Bahasa Indonesia & cek kepemilikan user_id
│  (app/Http/Requests,         │  (Anti-IDOR & Mass Assignment safe)
│   app/Policies)              │
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│  Controller (Tipis / Thin)   │  Menerima request tervalidasi, panggil Service,
│  (app/Http/Controllers)      │  kembalikan View / Redirect / JSON ringan
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│  Service Layer               │  Logika bisnis inti, transaksi DB, unggah file privat,
│  (app/Services)              │  sanitasi Markdown, kalkulasi progres & dashboard
└──────────────┬───────────────┘
               │
               ▼
┌──────────────────────────────┐
│  Model Eloquent (Data)       │  Relasi, Scopes (ownedBy), Casts, Enum
│  (app/Models)                │
└──────────────┬───────────────┘
               │
               ▼
         [ MySQL DB ]    [ Private Local Storage ]
```

**Aliran Balik ke View:** Controller mengirim DTO/collection/array terstruktur ke `resources/views/` (Blade) yang **hanya bertugas menampilkan UI**.

---

## 3. Guardrails Arsitektural (*Non-Negotiable Constraints*)

Agen **Hermes** dan **OpenCode** **WAJIB** mematuhi larangan berikut:
1. **BLOCKED: Kueri Database di View:** Dilarang memanggil `DB::table(...)`, `Model::where(...)`, `auth()->user()->notes()->get()`, atau relasi *lazy-loading* masif secara langsung di file `.blade.php`. Seluruh data wajib disiapkan dari Controller/Service (atau View Composer khusus navigasi sidebar).
2. **BLOCKED: Logika Bisnis di Controller:** Controller tidak boleh memuat parsing file, perhitungan statistik kompleks, manipulasi storage, atau sanitasi HTML; pindahkan ke `app/Services/`.
3. **BLOCKED: Akses Data Tanpa Scoping `user_id` & Policy:** Setiap operasi `show`, `edit`, `update`, `destroy`, `download`, dan `toggle` wajib melewati `$this->authorize(...)` atau query berbasis `$user->relation()`.
4. **BLOCKED: File Materi di Folder Publik Tanpa Auth:** Jangan menaruh unggahan dokumen mahasiswa di `public/uploads/` atau bergantung mutlak pada `php artisan storage:link` (symlink sering dibatasi di shared hosting). Gunakan `storage/app/private/materials/{user_id}/` dan sajikan melalui `MaterialController@download` yang memeriksa Policy.
5. **BLOCKED: Dependency Bloat:** Jangan memasang paket berat (seperti React/Vue penuh, Inertia, Redis, atau editor multi-megabyte) untuk fitur yang dapat diselesaikan secara bersih dengan Blade + Alpine.js.
6. **BLOCKED: Duplikasi Relasi UI:** Jangan membangun builder *custom database schema* dinamis untuk pengguna akhir (selaras temuan Hanun et al., 2026); seluruh relasi sudah terdefinisi secara statis di level skema Studify.

---

## 4. Sistem Desain & Tata Letak UI/UX (*Notion.so Kampus*)

### 4.1 Token Warna (Calm Academic Paper Palette)
Meniru ketenangan visual Notion.so agar mahasiswa nyaman belajar lama:

| Token | Mode Terang (*Default*) | Mode Gelap (*Dark Mode*) | Kegunaan |
| :--- | :--- | :--- | :--- |
| `--bg-canvas` | `#FFFFFF` | `#191919` | Kanvas halaman utama baca/tulis |
| `--bg-sidebar` | `#F7F7F5` | `#202020` | Panel sidebar kiri |
| `--bg-surface-hover` | `#EFEFED` | `#2C2C2C` | Hover item menu, baris tabel, kartu ringan |
| `--border-subtle` | `#E9E9E7` | `#2F2F2F` | Garis pemisah tipis tanpa bayangan berat |
| `--text-primary` | `#37352F` | `#E8E8E6` | Judul & isi utama |
| `--text-muted` | `#787774` | `#9B9A97` | Metadata, breadcrumb, hint |
| `--accent-campus` | `#2563EB` / `#0F766E` | `#38BDF8` / `#2DD4BF` | Aksen tombol utama, fokus ring, progres (pilih 1 palet utama: **Teal Akademik `#0F766E`** agar tenang & berkarakter Studify) |
| `--status-danger` | `#DC2626` | `#F87171` | Tugas terlambat / error / hapus |
| `--status-warning` | `#D97706` | `#FBBF24` | Tenggat H-1 / H-3 / offline warning |
| `--status-success` | `#059669` | `#34D399` | Tugas selesai / tersimpan |

### 4.2 Tipografi & Dimensi Layout
- **Font:** Stack sistem bersih / Inter (`ui-sans-serif, system-ui, "Segoe UI", Roboto, sans-serif`) dan monospace untuk blok kode (`ui-monospace, SFMono-Regular, Menlo, monospace`). Tidak mewajibkan request Google Fonts eksternal agar tetap cepat saat koneksi lemah.
- **Lebar Sidebar:** `260px` (desktop, collapsible ke `0px`), drawer overlay di mobile (`< 1024px`).
- **Lebar Baca Catatan:** `max-w-3xl` (tengah kanvas) atau dapat diperluas (`Full Width`) ala Notion pada tampilan *Course Hub*, *Kanban*, *Tabel*, dan *Kalender*.

### 4.3 Komponen Interaktif Khas Notion Ringan
- **Sidebar View Composer (`app/View/Composers/SidebarComposer.php`):** Menginjeksi secara efisien (eager-loaded, terbatas kolom) daftar `pinnedItems`, pohon `courses`, dan 5 `recentNotes` milik user aktif.
- **Command Palette (`Ctrl+K`):** Komponen `<x-command-palette />` dengan Alpine.js, memanggil `GET /search/quick?q=...` (debounced 250 ms).
- **Editor Slash Menu (`/`):** Saat user mengetik `/` di awal baris textarea/editor Markdown, popup ringan muncul di bawah input menawarkan penyisipan cepat:
  - `/judul` → `## Judul Bagian`
  - `/subjudul` → `### Sub Judul`
  - `/checklist` → `- [ ] Tugas kecil`
  - `/poin` → `- Poin baru`
  - `/angka` → `1. Poin bernomor`
  - `/callout` → `> [!NOTE] Catatan penting...` (di-render menjadi kotak callout lembut!)
  - `/kutipan` → `> Kutipan referensi`
  - `/kode` → blok `` ``` ``
  - `/tabel` → kerangka tabel Markdown 3 kolom
  - `/divider` → `---`
- **Multi-View Toggle:** Komponen `<x-view-switcher />` dengan query string (`?view=list|kanban`, `?view=agenda|week|month`, `?view=gallery|table`) sehingga state tampilan mudah di-bookmark dan tetap ringan tanpa SPA.

---

## 5. Arsitektur Ketahanan Draft Lokal (`localStorage`)

Untuk mengatasi masalah ketergantungan internet stabil (Vintreswari et al., 2025) tanpa kompleksitas IndexedDB/Service Worker besar di v1.0:
- **Namespace Kunci:** `studify:draft:u{user_id}:note:{note_id|new}`
- **Payload JSON:** `{ title, content_markdown, course_id, tags, saved_at_iso, server_updated_at_iso }`
- **Pemicu Simpan:** Debounce `1500 ms` setiap kali user mengetik di judul/isi/tag, plus listener event `beforeunload` dan `offline`.
- **Deteksi Pemulihan:** Saat halaman form dibuka, Alpine.js membandingkan `saved_at_iso` draft lokal terhadap `server_updated_at_iso` dari server. Jika draft lokal lebih baru atau ada draft belum tersinkron, tampilkan banner kuning halus: *Pulihkan Draft* | *Buang Draft*.
- **Pembersihan:** Hapus kunci draft segera setelah response simpan server sukses.
- **Status UI:** Monitor event `window.online` / `window.offline` + kegagalan `fetch` untuk menampilkan badge ringkas (`Tersimpan`, `Menyimpan...`, `Draft Lokal`, `Offline`).

---

## 6. Rancangan Skema Database MySQL Lengkap

### 6.1 Diagram Relasi Teks (ERD)

```text
users (1) ──────┬───< courses (N)
                ├───< notes (N)         [nullable course_id, self-ref parent_note_id]
                ├───< tasks (N)         [nullable course_id]
                │        └───< task_checklists (N)
                ├───< schedules (N)     [nullable course_id]
                └───< materials (N)     [nullable course_id]

courses (1) ────┬───< notes (N)         [ON DELETE SET NULL]
                ├───< tasks (N)         [ON DELETE SET NULL]
                ├───< schedules (N)     [ON DELETE SET NULL]
                └───< materials (N)     [ON DELETE SET NULL]
```

### 6.2 Detail Tabel & Indeks

#### 1. `users`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `name` | VARCHAR(120) | Nama lengkap mahasiswa |
| `email` | VARCHAR(150) UNIQUE | Email login |
| `nim` | VARCHAR(30) NULL UNIQUE | Nomor Induk Mahasiswa |
| `prodi` | VARCHAR(100) NULL | Program Studi |
| `fakultas` | VARCHAR(120) NULL | Fakultas |
| `current_semester` | TINYINT UNSIGNED NULL | Semester aktif (1–14) |
| `avatar_path` | VARCHAR(255) NULL | Opsional foto profil privat/inisial |
| `theme_preference` | ENUM(`light`,`dark`) | Default `'light'` |
| `sidebar_collapsed` | BOOLEAN | Default `false` |
| `password` | VARCHAR(255) | Hash bcrypt |
| `remember_token` | VARCHAR(100) NULL | Bawaan Laravel |
| `timestamps` | TIMESTAMP | `created_at`, `updated_at` |

#### 2. `courses` (Mata Kuliah / Ruang Kelas Hub)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` |
| `code` | VARCHAR(20) NULL | Contoh: `SI-501` |
| `name` | VARCHAR(150) | Nama mata kuliah |
| `lecturer` | VARCHAR(120) NULL | Nama dosen pengampu |
| `credits` | TINYINT UNSIGNED NULL | Jumlah SKS |
| `room` | VARCHAR(80) NULL | Ruang default / gedung |
| `semester` | TINYINT UNSIGNED NULL | Misal `5` |
| `icon_emoji` | VARCHAR(16) NULL | Default `'📘'` |
| `color_tag` | VARCHAR(20) | Default `'teal'` (palet token terbatas) |
| `overview_markdown` | TEXT NULL | Ringkasan/silabus/kontrak kuliah |
| `is_pinned` | BOOLEAN | Default `false` |
| `is_archived` | BOOLEAN | Default `false` |
| `timestamps` | TIMESTAMP | `created_at`, `updated_at` |
- **Index:** `(user_id, is_archived, semester)`, `(user_id, is_pinned)`.

#### 3. `notes` (Catatan Perkuliahan Bergaya Blok)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` |
| `course_id` | BIGINT NULL FK → `courses.id` | `ON DELETE SET NULL` |
| `parent_note_id` | BIGINT NULL FK → `notes.id` | `ON DELETE SET NULL` (sub-halaman ala Notion, maks kedalaman UI 2 level) |
| `title` | VARCHAR(200) | Judul catatan |
| `icon_emoji` | VARCHAR(16) NULL | Default `'📝'` |
| `content_markdown` | LONGTEXT NULL | Konten terstruktur Markdown/blok ringan |
| `template_type` | VARCHAR(40) | `blank`, `lecture`, `exam_prep`, `group_task` |
| `tags` | VARCHAR(255) NULL | Tag dipisah koma (kompatibel lintas versi MySQL/MariaDB & pencarian `LIKE`) |
| `is_pinned` | BOOLEAN | Default `false` |
| `is_archived` | BOOLEAN | Default `false` |
| `last_opened_at` | DATETIME NULL | Untuk daftar *Baru Dibuka* |
| `timestamps` + `softDeletes` | TIMESTAMP | `created_at`, `updated_at`, `deleted_at` |
- **Index:** `(user_id, is_archived, updated_at)`, `(user_id, last_opened_at)`, `(user_id, course_id)`, `(user_id, is_pinned)`.

#### 4. `tasks` (Tugas Individu & Kelompok)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` |
| `course_id` | BIGINT NULL FK → `courses.id` | `ON DELETE SET NULL` |
| `title` | VARCHAR(200) | Judul tugas |
| `description` | TEXT NULL | Deskripsi/ketentuan tugas |
| `task_type` | ENUM(`individu`,`kelompok`) | Default `'individu'` |
| `group_members` | VARCHAR(255) NULL | Daftar nama anggota (jika kelompok) |
| `due_at` | DATETIME NULL | Tenggat waktu tanggal & jam |
| `priority` | ENUM(`low`,`medium`,`high`) | Default `'medium'` |
| `status` | ENUM(`todo`,`in_progress`,`done`) | Default `'todo'` |
| `position` | INT UNSIGNED | Default `0` (urutan dalam kolom Kanban) |
| `reminder_days_before` | TINYINT UNSIGNED NULL | Default `3` (`null` = nonaktif) |
| `completed_at` | DATETIME NULL | Diisi otomatis saat status menjadi `done` |
| `is_pinned` | BOOLEAN | Default `false` |
| `timestamps` + `softDeletes` | TIMESTAMP | `created_at`, `updated_at`, `deleted_at` |
- **Index:** `(user_id, status, due_at)`, `(user_id, course_id)`, `(user_id, priority)`.

#### 5. `task_checklists` (Sub-Tugas / Progres Checklist)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `task_id` | BIGINT FK → `tasks.id` | `ON DELETE CASCADE` |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` (mempermudah cek otorisasi cepat) |
| `title` | VARCHAR(200) | Teks langkah/sub-tugas |
| `is_done` | BOOLEAN | Default `false` |
| `sort_order` | SMALLINT UNSIGNED | Default `0` |
| `timestamps` | TIMESTAMP | `created_at`, `updated_at` |
- **Index:** `(task_id, sort_order)`.

#### 6. `schedules` (Jadwal Akademik & Kegiatan Kemahasiswaan)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` |
| `course_id` | BIGINT NULL FK → `courses.id` | `ON DELETE SET NULL` |
| `title` | VARCHAR(180) | Nama jadwal/kegiatan |
| `category` | ENUM(`kuliah`,`ujian`,`proyek`,`kegiatan_kemahasiswaan`) | Default `'kuliah'` |
| `schedule_type` | ENUM(`recurring`,`one_time`) | `recurring` = rutin mingguan; `one_time` = tanggal tertentu |
| `day_of_week` | TINYINT UNSIGNED NULL | `1` (Senin) s.d. `7` (Minggu) untuk `recurring` |
| `event_date` | DATE NULL | Wajib untuk `one_time` |
| `start_time` | TIME | Jam mulai |
| `end_time` | TIME | Jam selesai (`> start_time`) |
| `location` | VARCHAR(150) NULL | Ruang kelas / gedung / URL meeting |
| `notes_short` | VARCHAR(300) NULL | Catatan singkat (misal materi UTS) |
| `color_tag` | VARCHAR(20) | Default `'teal'` |
| `is_active` | BOOLEAN | Default `true` |
| `timestamps` | TIMESTAMP | `created_at`, `updated_at` |
- **Index:** `(user_id, schedule_type, day_of_week)`, `(user_id, event_date)`, `(user_id, category)`.

#### 7. `materials` (Penyimpanan Materi: File & Tautan)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT PK | Auto increment |
| `user_id` | BIGINT FK → `users.id` | `ON DELETE CASCADE` |
| `course_id` | BIGINT NULL FK → `courses.id` | `ON DELETE SET NULL` |
| `title` | VARCHAR(200) | Judul materi |
| `description` | TEXT NULL | Ringkasan isi materi |
| `type` | ENUM(`file`,`link`) | Jenis sumber |
| `material_category` | ENUM(`slide`,`modul`,`jurnal`,`video`,`referensi`,`lainnya`) | Default `'modul'` |
| `original_filename` | VARCHAR(255) NULL | Nama asli file untuk header download |
| `storage_disk` | VARCHAR(30) NULL | Default `'local'` (disk privat) |
| `file_path` | VARCHAR(255) NULL | Path relatif `materials/{user_id}/{uuid}.ext` |
| `mime_type` | VARCHAR(100) NULL | MIME terverifikasi server |
| `file_size_bytes` | BIGINT UNSIGNED NULL | Ukuran file dalam byte |
| `external_url` | VARCHAR(500) NULL | URL `http://` atau `https://` |
| `tags` | VARCHAR(255) NULL | Tag dipisah koma |
| `is_pinned` | BOOLEAN | Default `false` |
| `timestamps` + `softDeletes` | TIMESTAMP | `created_at`, `updated_at`, `deleted_at` |
- **Index:** `(user_id, course_id, type)`, `(user_id, material_category)`, `(user_id, is_pinned)`.

> **Catatan KISS untuk Starter Templates:** Template catatan (`Catatan Pertemuan`, `Ringkasan Ujian`, `Tugas Kelompok`, `Kosong`) disimpan secara terpusat di file konfigurasi **`config/studify_templates.php`**, bukan tabel database ekstra, agar tidak menambah beban migrasi dan mudah dirawat.

---

## 7. Peta Route & Kontrak Endpoint

| Method | URI | Route Name | Controller / Action | Middleware | Fungsi |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Redirect → `dashboard` atau `login` | `web` | Pintu masuk |
| `GET` | `/login` | `login` | `AuthController@showLogin` | `guest` | Form login |
| `POST` | `/login` | `login.attempt` | `AuthController@login` | `guest, throttle:5,1` | Proses login |
| `GET` | `/register` | `register` | `AuthController@showRegister` | `guest` | Form registrasi |
| `POST` | `/register` | `register.store` | `AuthController@register` | `guest, throttle:5,1` | Daftar akun baru |
| `POST` | `/logout` | `logout` | `AuthController@logout` | `auth` | Keluar & invalidasi sesi |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | `auth` | *Home Workspace* ringkasan |
| `GET/PUT` | `/profile` | `profile.edit` / `profile.update` | `ProfileController` | `auth` | *Update Biodata* & preferensi tema |
| `PUT` | `/profile/password` | `profile.password` | `ProfileController@updatePassword` | `auth` | Ganti kata sandi |
| `PATCH` | `/profile/preferences` | `profile.preferences` | `ProfileController@updatePreferences` | `auth` | Simpan tema/sidebar via JSON |
| `GET` | `/search/quick` | `search.quick` | `SearchController@quick` | `auth, throttle:60,1` | JSON pencarian global `Ctrl+K` |
| `RESOURCE` | `/courses` | `courses.*` | `CourseController` | `auth` | CRUD + *Course Hub* (`show`) |
| `PATCH` | `/courses/{course}/pin` | `courses.pin` | `CourseController@togglePin` | `auth` | Sematkan/lepas MK |
| `PATCH` | `/courses/{course}/archive` | `courses.archive` | `CourseController@toggleArchive` | `auth` | Arsip/pulihkan MK |
| `RESOURCE` | `/notes` | `notes.*` | `NoteController` | `auth` | CRUD catatan perkuliahan |
| `POST` | `/notes/{note}/autosave` | `notes.autosave` | `NoteController@autosave` | `auth` | Simpan draft/konten JSON ringan |
| `POST` | `/notes/{note}/duplicate` | `notes.duplicate` | `NoteController@duplicate` | `auth` | Duplikat catatan |
| `PATCH` | `/notes/{note}/pin` | `notes.pin` | `NoteController@togglePin` | `auth` | Sematkan catatan |
| `PATCH` | `/notes/{note}/archive` | `notes.archive` | `NoteController@toggleArchive` | `auth` | Arsip/pulihkan catatan |
| `POST` | `/notes/preview` | `notes.preview` | `NoteController@preview` | `auth` | Render preview Markdown tersanitasi |
| `RESOURCE` | `/tasks` | `tasks.*` | `TaskController` | `auth` | CRUD tugas (`?view=list|kanban`) |
| `PATCH` | `/tasks/{task}/status` | `tasks.status` | `TaskController@updateStatus` | `auth` | Pindah kolom Kanban / selesai cepat |
| `POST` | `/tasks/{task}/checklists` | `tasks.checklists.store` | `TaskChecklistController@store` | `auth` | Tambah sub-tugas |
| `PATCH` | `/tasks/{task}/checklists/{checklist}` | `tasks.checklists.toggle` | `TaskChecklistController@toggle` | `auth` | Centang sub-tugas |
| `DELETE` | `/tasks/{task}/checklists/{checklist}` | `tasks.checklists.destroy` | `TaskChecklistController@destroy` | `auth` | Hapus sub-tugas |
| `RESOURCE` | `/schedules` | `schedules.*` | `ScheduleController` | `auth` | CRUD jadwal (`?view=agenda|week|month`) |
| `RESOURCE` | `/materials` | `materials.*` | `MaterialController` | `auth` | CRUD materi (`?view=gallery|table`) |
| `GET` | `/materials/{material}/download` | `materials.download` | `MaterialController@download` | `auth` | Streaming file privat terautentikasi |
| `PATCH` | `/materials/{material}/pin` | `materials.pin` | `MaterialController@togglePin` | `auth` | Sematkan materi |

---

## 8. Strategi Struktur Direktori Proyek

```text
studify/
├── app/
│   ├── Enums/
│   │   ├── MaterialCategory.php
│   │   ├── ScheduleCategory.php
│   │   ├── TaskPriority.php
│   │   ├── TaskStatus.php
│   │   └── TaskType.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── CourseController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── MaterialController.php
│   │   │   ├── NoteController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── ScheduleController.php
│   │   │   ├── SearchController.php
│   │   │   ├── TaskChecklistController.php
│   │   │   └── TaskController.php
│   │   └── Requests/
│   │       ├── Auth/ (LoginRequest, RegisterRequest)
│   │       ├── Course/ (StoreCourseRequest, UpdateCourseRequest)
│   │       ├── Material/ (StoreMaterialRequest, UpdateMaterialRequest)
│   │       ├── Note/ (StoreNoteRequest, UpdateNoteRequest, AutosaveNoteRequest)
│   │       ├── Profile/ (UpdateProfileRequest, UpdatePasswordRequest)
│   │       ├── Schedule/ (StoreScheduleRequest, UpdateScheduleRequest)
│   │       └── Task/ (StoreTaskRequest, UpdateTaskRequest, UpdateTaskStatusRequest)
│   ├── Models/
│   │   ├── Course.php
│   │   ├── Material.php
│   │   ├── Note.php
│   │   ├── Schedule.php
│   │   ├── Task.php
│   │   ├── TaskChecklist.php
│   │   └── User.php
│   ├── Policies/
│   │   ├── CoursePolicy.php
│   │   ├── MaterialPolicy.php
│   │   ├── NotePolicy.php
│   │   ├── SchedulePolicy.php
│   │   └── TaskPolicy.php
│   ├── Providers/
│   │   └── ViewServiceProvider.php  (mendaftarkan SidebarComposer)
│   ├── Services/
│   │   ├── CourseService.php
│   │   ├── DashboardService.php
│   │   ├── GlobalSearchService.php
│   │   ├── MarkdownSanitizerService.php
│   │   ├── MaterialStorageService.php
│   │   ├── NoteService.php
│   │   ├── ScheduleService.php
│   │   └── TaskService.php
│   └── View/
│       └── Composers/
│           └── SidebarComposer.php
├── config/
│   └── studify_templates.php        (Starter Templates catatan kampus)
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── StudifyDemoSeeder.php    (Data contoh mahasiswa UINSI untuk uji lokal)
├── resources/
│   ├── css/app.css                  (Tailwind + custom Notion tokens)
│   ├── js/
│   │   ├── app.js
│   │   ├── command-palette.js       (Ctrl+K)
│   │   ├── note-editor.js           (Slash menu + localStorage draft recovery)
│   │   └── task-kanban.js           (Transisi status Kanban ringan)
│   └── views/
│       ├── components/
│       │   ├── alert.blade.php
│       │   ├── badge.blade.php
│       │   ├── command-palette.blade.php
│       │   ├── confirm-modal.blade.php
│       │   ├── empty-state.blade.php
│       │   ├── sidebar.blade.php
│       │   └── view-switcher.blade.php
│       ├── layouts/ (app.blade.php, guest.blade.php)
│       ├── auth/ (login.blade.php, register.blade.php)
│       ├── dashboard/index.blade.php
│       ├── profile/edit.blade.php
│       ├── courses/ (index, create, edit, show [Course Hub])
│       ├── notes/ (index, create, edit, show)
│       ├── tasks/ (index, create, edit, show, partials/list, partials/kanban)
│       ├── schedules/ (index, create, edit, partials/agenda, partials/week, partials/month)
│       └── materials/ (index, create, edit, partials/gallery, partials/table)
├── routes/web.php
└── tests/
    ├── Feature/ (AuthTest, ProfileTest, CourseTest, NoteTest, TaskTest, ScheduleTest, MaterialTest, DashboardTest, SearchTest)
    └── Unit/ (MarkdownSanitizerServiceTest, TaskServiceTest, ScheduleServiceTest)
```

---

## 9. Kompatibilitas Deployment (XAMPP Lokal → Shared Hosting / InfinityFree)

- Gunakan `public/` sebagai document root; jika deploy di shared hosting yang membatasi perubahan document root, ikuti panduan resmi pemisahan core Laravel di luar `htdocs/` agar `.env`, `storage/`, dan `app/` **tidak** bisa diakses publik.
- Pastikan aset Tailwind/JS di-compile secara lokal (`npm run build`) sebelum diunggah ke hosting; hosting produksi tidak perlu menjalankan Node.js.
- Penyimpanan file menggunakan `Storage::disk('local')` (folder privat `storage/app/private/materials/{user_id}/`) dan diunduh lewat streaming controller—menghindari masalah `symlink` di InfinityFree.
- Gunakan `SESSION_DRIVER=file` atau `database` dan `QUEUE_CONNECTION=sync` untuk stabilitas shared hosting.

---

## 10. Protokol Orkestrasi Agen: **Hermes + OpenCode**

Sesuai prinsip *Orkestrasi Multi-Agen* dan *Siklus Agen AI Otonom* (*Plan → Execute → Verify → Report → Human Approve*):

| Peran | Tanggung Jawab Utama | Dokumen yang Wajib Dibaca |
| :--- | :--- | :--- |
| **Manusia (*Human Orchestrator & Gatekeeper*)** | Pemilik visi produk, menyetujui/menolak *diff* kode di setiap *Exit Gate*, bertanggung jawab penuh atas kualitas & keamanan akhir (ACM/IEEE) | Keempat dokumen + laporan `diff`/test |
| **Hermes (*Planner / Orchestrator / Reviewer*)** | Mengurai 1 *Task ID* aktif dari `TASKS.md` menjadi rencana teknis presisi (*Plan*), menyusun prompt terfokus untuk OpenCode, serta meninjau kesesuaian arsitektur & aturan (*Review*) sebelum diajukan ke manusia | `REQUIREMENTS.md` + `ARCHITECTURE.md` + `RULES.md` + `TASKS.md` |
| **OpenCode (*Builder / Executor*)** | Menulis & mengubah file terbatas pada *Task ID* aktif (*Execute*), menjalankan automated test & syntax check (*Verify*), dan melaporkan ringkasan file berubah serta output test (*Report*) | Bagian relevan dari 4 dokumen + rencana kerja dari Hermes |

**Aturan Konteks:** Jalankan **satu *Task ID* (atau maksimal satu sub-task kecil) per siklus**. Jangan menumpuk seluruh fase dalam satu prompt agar *context window* Hermes dan OpenCode tetap tajam dan bebas halusinasi.
