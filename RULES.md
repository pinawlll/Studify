# RULES.md — Studify

> **Pilar 3: The Quality Focus (Metaprompting & Clean Code)**
> Dokumen ini mengikat perilaku **Hermes** dan **OpenCode** agar menulis kode setara *Senior Engineer* yang disiplin, aman, mudah dirawat, dan jujur terhadap batas pengetahuan teknis.

---

## 1. Prinsip Rekayasa & Clean Code

1. **KISS (*Keep It Simple, Stupid & Secure*):** Pilih solusi paling sederhana yang benar dan aman. Gunakan fitur bawaan Laravel secara idiomatik sebelum membuat abstraksi tambahan.
2. **DRY (*Don't Repeat Yourself*):** Komponen UI yang berulang (sidebar, alert, badge status, modal konfirmasi, empty state, *view switcher*) wajib diekstrak menjadi Blade Component di `resources/views/components/`.
3. **YAGNI (*You Aren't Gonna Need It*):** Jangan membuat fitur di luar `REQUIREMENTS.md` versi 1.0 (seperti API multi-user CRDT, role Admin penuh, atau integrasi Notion API).
4. **SOLID & Effective Modularity:**
   - Satu Controller fokus pada satu resource/domain.
   - Satu Service mengelola logika bisnis satu domain dengan kohesi tinggi & *coupling* rendah.
   - Gunakan *early return* untuk mengurangi *nesting* `if/else` berlapis.
   - Usahakan satu method fokus dan singkat (~15–40 baris); pecah ke method helper privat bila sudah terlalu panjang.

---

## 2. Konvensi Penamaan Standar

| Elemen | Konvensi | Contoh Benar | Contoh Salah |
| :--- | :--- | :--- | :--- |
| **PHP Class, Enum, Service, Policy, Request** | `PascalCase` | `TaskService`, `StoreNoteRequest`, `NotePolicy` | `task_service`, `noteReq` |
| **PHP Method & Variabel** | `camelCase` | `toggleTaskStatus()`, `$upcomingTasks` | `Toggle_Task()`, `$data1` |
| **Konstanta & Enum Case** | `PascalCase` (PHP 8.1+ Enum) / `UPPER_SNAKE_CASE` | `TaskStatus::InProgress`, `MAX_UPLOAD_KB` | `TaskStatus::in_progress` |
| **Tabel Database** | `snake_case` jamak | `courses`, `task_checklists`, `materials` | `Course`, `taskList` |
| **Kolom Database & FK** | `snake_case` tunggal | `course_id`, `due_at`, `is_pinned` | `CourseID`, `dueDate` |
| **Route URI** | `kebab-case` | `/study-materials`, `/courses/{course}/pin` | `/getMaterials`, `/coursePin` |
| **Route Name** | `dot.case` jamak | `tasks.update`, `notes.autosave` | `updateTaskRoute` |
| **Blade View & Component** | `kebab-case` | `empty-state.blade.php`, `<x-view-switcher />` | `EmptyState.blade.php` |
| **JavaScript Fungsi & Variabel** | `camelCase` | `saveDraftLocally()`, `activeIndex` | `save_draft()` |
| **Kunci `localStorage`** | Prefix namespace | `studify:draft:u1:note:12` | `draft_temp` |
| **Commit Message** | *Conventional Commits* | `feat(notes): add slash command menu` | `fix bug`, `update` |

---

## 3. Standar Kode: Buruk vs Benar (*Metaprompting Guardrail*)

### 3.1 Controller & Service Layer
**JANGAN (Koder Junior Serampangan):**
```php
// Salah: validasi manual campur logika bisnis & tanpa cek otorisasi di controller
public function update(Request $r, $id) {
    $t = Task::find($id); // Rentan IDOR!
    $t->status = $r->status;
    if ($r->status == 'done') { $t->completed_at = now(); }
    $t->save();
    return back();
}
```

**LAKUKAN (Kolega Senior Disiplin):**
```php
// Benar: Form Request, Policy, Service Layer, dan type hint jelas
public function updateStatus(
    UpdateTaskStatusRequest $request,
    Task $task,
    TaskService $taskService
): JsonResponse|RedirectResponse {
    $this->authorize('update', $task);

    $updated = $taskService->transitionStatus(
        task: $task,
        status: TaskStatus::from($request->validated('status')),
        position: $request->validated('position')
    );

    if ($request->expectsJson()) {
        return response()->json([
            'status' => $updated->status->value,
            'completed_at' => $updated->completed_at?->toIso8601String(),
        ]);
    }

    return back()->with('success', 'Status tugas berhasil diperbarui.');
}
```

### 3.2 View Blade (Dilarang Query DB di View)
- **JANGAN:** `@foreach(\App\Models\Course::where('user_id', auth()->id())->get() as $c)`
- **LAKUKAN:** Terima `$courses` yang sudah disiapkan & di-*eager load* dari Controller/Service (atau `SidebarComposer`).

---

## 4. Standar Pengujian & TDD (*Test-Driven Development*)

Mengacu pada prinsip *Clean Code & Verification* dari panduan praktikum:
1. **Tulis Test Sebelum/Bersamaan Logika Inti (TDD):** Untuk setiap Service penting (`MarkdownSanitizerService`, `MaterialStorageService`, `TaskService`, `DashboardService`, `ScheduleService`) dan alur autentikasi, tulis test terlebih dahulu (gagal → implementasi minimal → lulus → refactor).
2. **Wajib Feature Test Isolasi Data (Anti-IDOR):** Setiap modul (`Course`, `Note`, `Task`, `Schedule`, `Material`) wajib memiliki minimal satu test yang membuktikan **Pengguna B mendapat `403` atau `404`** saat mencoba melihat/mengedit/menghapus/mengunduh record milik Pengguna A.
3. **Penamaan Test Deskriptif:** Gunakan format `it_...` atau `test_...` dalam bahasa yang jelas (contoh: `test_login_fails_with_exact_indonesian_error_message()`).
4. **Cakupan Wajib Uji:**
   - Autentikasi (valid, salah → pesan `"User/Password Tidak Sesuai"`, rate limit).
   - Validasi Form Request (field wajib, batas ukuran file, ekstensi terlarang, `end_time > start_time`, URL berbahaya).
   - Sanitasi XSS pada render catatan Markdown.
   - Penghapusan file fisik di disk storage saat materi dihapus.
5. **Perintah Verifikasi:** Sebelum melaporkan tugas selesai, jalankan `php artisan test` (atau filter test modul terkait) dan laporkan ringkasan output sebenarnya.

---

## 5. Standar Keamanan Aplikasi (*Security by Default*)

Mitigasi risiko vulnerabilitas keamanan (SQLi, XSS, CSRF, hard-coded secrets, IDOR, unsafe upload):

1. **Tidak Ada *Hard-Coded Credentials*:** Password, API key, dan konfigurasi DB wajib hanya dari `.env` (`.env` selalu ada di `.gitignore`).
2. **Anti-SQL Injection:** Gunakan Eloquent ORM / Query Builder dengan binding parameter. Dilarang menyambung variabel user ke `DB::raw(...)` atau `whereRaw(...)` tanpa parameter binding.
3. **Anti-XSS & Sanitasi Catatan:**
   - Di Blade, selalu gunakan `{{ $value }}` (escaped).
   - Penggunaan `{!! $renderedHtml !!}` **HANYA** diizinkan untuk output dari `MarkdownSanitizerService` yang telah melalui whitelist tag aman (menolak `<script>`, `<iframe>`, `<object>`, atribut `on*=`, dan tautan `javascript:`/`data:`).
4. **Proteksi CSRF:** Setiap form POST/PUT/PATCH/DELETE wajib memuat `@csrf` & `@method(...)`; setiap `fetch()` JS wajib mengirim header `X-CSRF-TOKEN`.
5. **Proteksi Akses (Anti-IDOR):** Setiap model domain wajib memiliki **Policy**; verifikasi `$user->id === $model->user_id`. Untuk `task_checklists`, verifikasi pula bahwa checklist benar-benar milik `task` dan `user` terkait.
6. **Keamanan Autentikasi & Sesi:**
   - Password wajib di-hash via `Hash::make()` (atau cast `'password' => 'hashed'`).
   - Panggil `$request->session()->regenerate()` setelah login berhasil; panggil `invalidate()` dan `regenerateToken()` saat logout.
   - Terapkan `throttle` pada `/login` dan `/register`.
   - Aktifkan `$fillable` eksplisit di setiap Model (**dilarang** memakai `$guarded = []`).
7. **Keamanan Unggahan File Materi:**
   - Whitelist ekstensi: `pdf, doc, docx, ppt, pptx, xls, xlsx, txt, jpg, jpeg, png`.
   - Validasi MIME type aktual di sisi server (`mimes:` dan `mimetypes:`), bukan hanya ekstensi nama file.
   - Batas ukuran maksimal **10 MB** (`max:10240`).
   - Simpan menggunakan nama file acak **UUID** di disk privat `storage/app/private/materials/{user_id}/`; cegah *path traversal* (validasi tidak ada `../`).
   - Sajikan download melalui `Storage::disk('local')->download(...)` dengan header `Content-Disposition: attachment` dan `X-Content-Type-Options: nosniff` (khusus preview PDF opsional hanya bila aman dan tervalidasi).
8. **Keamanan Tautan Eksternal:** Validasi URL hanya mengizinkan skema `http` atau `https`. Tambahkan `rel="noopener noreferrer"` pada setiap link `target="_blank"`.

---

## 6. Penanganan Error, Validasi & Bahasa Antarmuka

- **Bahasa Konsisten:** Seluruh label UI, placeholder, empty state, flash message, dan pesan validasi Form Request ditulis dalam **Bahasa Indonesia** yang ramah mahasiswa (bukan pesan bawaan Inggris campur aduk).
- **Pesan Error Login Spesifik:** Ketika kredensial salah, pesan wajib persis: **`"User/Password Tidak Sesuai"`** (selaras Tabel 1 draf jurnal).
- **Jangan Bocorkan Detail Teknis:** Tangani kegagalan tak terduga (misal error disk storage) dengan mencatat log server (`Log::error(...)` tanpa password/token) dan menampilkan pesan ramah ke pengguna.
- **Konfirmasi Aksi Destruktif:** Gunakan komponen `<x-confirm-modal />` (bukan `window.confirm()` kasar) untuk aksi hapus permanen atau arsip penting.

---

## 7. Standar Frontend, Responsivitas & Aksesibilitas

- **Mobile-First:** Uji mental & layout pada lebar `360px` (ponsel), `768px` (tablet), dan `1280px+` (desktop). Hindari horizontal overflow pada tabel (bungkus dengan `overflow-x-auto`).
- **Aksesibilitas Keyboard:** Dukung `Ctrl+K` (buka Quick Find), `Esc` (tutup modal/dropdown), fokus ring jelas (`focus-visible:ring-2`), serta `aria-label` untuk tombol ikon tanpa teks.
- **Empty State Membantu:** Jika daftar tugas/catatan/materi masih kosong, tampilkan ikon sederhana, penjelasan singkat 1–2 kalimat, dan 1 tombol CTA jelas (misal `Buat Catatan Pertemuan Pertama`) agar mahasiswa pemula tidak bingung (Matte & Latuperissa, 2025).
- **Performa Ringan:** Hindari autoplay video, library animasi berat, atau panggilan AJAX berulang tanpa *debounce* (gunakan minimal 250 ms pada pencarian & 1500 ms pada auto-save).

---

## 8. Aturan Disiplin Agen AI (**Hermes & OpenCode**) & Etika Profesi

1. **Read Before Write:** Baca file target dan dependensi langsungnya terlebih dahulu sebelum mengubah kode. Jangan menebak nama kolom, route, atau method.
2. **Anti-Halusinasi Package & API:** Dilarang mengimpor atau menyebut fungsi/library/versi Composer/NPM yang belum terpasang dan belum terverifikasi di `composer.json` / `package.json`. Minta persetujuan manusia sebelum menambah dependensi baru.
3. **Minimal Diff Discipline:** Ubah **hanya** file yang diperlukan oleh *Task ID* aktif di `TASKS.md`. Jangan merapikan file yang tidak berkaitan (*unrelated refactoring*) dalam commit/tugas yang sama.
4. **Larangan Klaim Tanpa Bukti:** Agen tidak boleh mengklaim *"sudah berhasil"* atau *"test lolos"* tanpa benar-benar menjalankan perintah verifikasi dan menampilkan ringkasan hasilnya. Jika lingkungan tidak dapat menjalankan perintah tertentu, nyatakan secara jujur dan jelas.
5. **Transparansi Lisensi & IP:** Jangan menyalin potongan kode berpemilik/berlisensi restriktif tanpa atribusi atau izin; utamakan implementasi mandiri yang bersih.
6. **Etika Profesi & Human-in-the-Loop (ACM/IEEE):** AI adalah *First Drafter*, manusia adalah **Arsitek & Gatekeeper** yang bertanggung jawab penuh secara legal dan moral. **Jangan pernah melakukan commit pada kode yang belum dipahami dan ditinjau oleh tim manusia.**

---

## 9. Checklist Tinjauan Kode & SAST Ringan (Setiap *Exit Gate*)

Sebelum manusia menyetujui hasil satu fase dari Hermes/OpenCode, periksa daftar berikut:
- [ ] Seluruh kriteria `FR` & `ARCHITECTURE.md` untuk tugas ini terpenuhi tanpa *scope creep*.
- [ ] Tidak ada query DB di `.blade.php`, tidak ada logika bisnis berat di Controller.
- [ ] Policy/ownership `user_id` terpasang pada semua route berparameter model ID.
- [ ] Tidak ada `{!! !!}` di luar output `MarkdownSanitizerService`.
- [ ] Tidak ada secret, token, atau password ter-hardcode.
- [ ] Seluruh pesan error & UI konsisten Bahasa Indonesia (termasuk `"User/Password Tidak Sesuai"`).
- [ ] Test otomatis terkait lolos (`php artisan test`) atau kendala lingkungan sudah dicatat.
