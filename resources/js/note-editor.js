import {
    buildDraftKey,
    hasNewerLocalDraft,
    readLocalDraft,
    removeLocalDraft,
    saveLocalDraft,
} from './offline-draft.js';

export function createNoteEditor(config) {
    const userId = config.userId ?? 'guest';
    const noteId = config.noteId ?? null;
    const draftKey = buildDraftKey(userId, noteId);

    return {
        userId,
        noteId,
        draftKey,
        autosaveUrl: config.autosaveUrl ?? null,
        previewUrl: config.previewUrl ?? null,
        serverUpdatedAtIso: config.serverUpdatedAtIso ?? null,
        title: config.title ?? '',
        courseId: config.courseId ?? '',
        tags: config.tags ?? '',
        content: config.content ?? '',
        mode: 'write',
        previewHtml: '',
        saveStatus: config.noteId ? 'Tersimpan di server' : 'Belum disimpan',
        isOnline: typeof navigator !== 'undefined' ? navigator.onLine : true,
        isSaving: false,
        pendingSync: false,
        conflictDetected: false,
        draftAvailable: false,
        pendingDraft: null,
        slashOpen: false,
        localDraftTimer: null,
        autosaveTimer: null,
        slashCommands: [
            { cmd: '/judul', label: 'Judul Bagian (H2)', snippet: '## Judul Bagian\n' },
            { cmd: '/subjudul', label: 'Sub Judul (H3)', snippet: '### Sub Judul\n' },
            { cmd: '/checklist', label: 'Daftar Checklist', snippet: '- [ ] Item tugas\n' },
            { cmd: '/poin', label: 'Daftar Poin', snippet: '- Poin baru\n' },
            { cmd: '/angka', label: 'Daftar Bernomor', snippet: '1. Poin pertama\n' },
            { cmd: '/callout', label: 'Kotak Sorotan', snippet: '> [!NOTE] Catatan penting...\n' },
            { cmd: '/kutipan', label: 'Kutipan', snippet: '> Kutipan referensi\n' },
            { cmd: '/kode', label: 'Blok Kode', snippet: "```\n// kode\n```\n" },
            { cmd: '/divider', label: 'Garis Pembatas', snippet: "\n---\n" },
        ],

        init() {
            const storage = typeof window !== 'undefined' ? window.localStorage : null;
            const draft = readLocalDraft(storage, this.draftKey);

            if (hasNewerLocalDraft(draft, this.serverUpdatedAtIso)) {
                const differsFromServer =
                    draft.title !== this.title || draft.content_markdown !== this.content;
                if (differsFromServer) {
                    this.draftAvailable = true;
                    this.pendingDraft = draft;
                }
            }

            if (typeof window !== 'undefined') {
                window.addEventListener('online', () => {
                    this.isOnline = true;
                    if (this.pendingSync && this.autosaveUrl && !this.conflictDetected) {
                        this.performAutosave();
                    }
                });

                window.addEventListener('offline', () => {
                    this.isOnline = false;
                    this.pendingSync = true;
                    this.saveStatus = 'Menunggu koneksi (Offline)';
                });
            }
        },

        restoreLocalDraft() {
            if (!this.pendingDraft) return;
            this.title = this.pendingDraft.title ?? this.title;
            this.content = this.pendingDraft.content_markdown ?? this.content;
            if (this.pendingDraft.course_id !== undefined) {
                this.courseId = this.pendingDraft.course_id;
            }
            if (this.pendingDraft.tags !== undefined) {
                this.tags = this.pendingDraft.tags;
            }
            this.draftAvailable = false;
            this.pendingDraft = null;
            this.pendingSync = true;
            this.saveStatus = 'Draft lokal dipulihkan (belum sinkron)';
        },

        discardLocalDraft() {
            const storage = typeof window !== 'undefined' ? window.localStorage : null;
            removeLocalDraft(storage, this.draftKey);
            this.draftAvailable = false;
            this.pendingDraft = null;
            this.pendingSync = false;
            this.saveStatus = this.noteId ? 'Tersimpan di server' : 'Belum disimpan';
        },

        onFormSubmit() {
            const storage = typeof window !== 'undefined' ? window.localStorage : null;
            removeLocalDraft(storage, this.draftKey);
        },

        onInputChange() {
            this.detectSlashCommand();
            this.scheduleLocalAndServerSave();
        },

        detectSlashCommand() {
            const textarea = this.$refs.editorTextarea;
            if (!textarea) return;
            const pos = textarea.selectionStart ?? 0;
            const lineStart = this.content.lastIndexOf('\n', pos - 1) + 1;
            const currentLine = this.content.slice(lineStart, pos);
            this.slashOpen = currentLine === '/';
        },

        insertSnippet(snippet, replaceSlash = false) {
            const textarea = this.$refs.editorTextarea;
            if (!textarea) return;
            const start = textarea.selectionStart ?? this.content.length;
            const end = textarea.selectionEnd ?? this.content.length;
            const offset = replaceSlash ? 1 : 0;

            this.content = this.content.slice(0, start - offset) + snippet + this.content.slice(end);
            this.slashOpen = false;
            this.scheduleLocalAndServerSave();

            this.$nextTick(() => {
                textarea.focus();
                const cursor = start - offset + snippet.length;
                textarea.setSelectionRange(cursor, cursor);
            });
        },

        wrapSelection(prefix, suffix = '') {
            const textarea = this.$refs.editorTextarea;
            if (!textarea) return;
            const start = textarea.selectionStart ?? 0;
            const end = textarea.selectionEnd ?? 0;
            const selected = this.content.slice(start, end) || 'teks';
            const replacement = `${prefix}${selected}${suffix}`;

            this.content = this.content.slice(0, start) + replacement + this.content.slice(end);
            this.scheduleLocalAndServerSave();

            this.$nextTick(() => {
                textarea.focus();
                textarea.setSelectionRange(start + prefix.length, start + prefix.length + selected.length);
            });
        },

        async switchMode(targetMode) {
            this.mode = targetMode;
            if (targetMode === 'preview' && this.previewUrl) {
                const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') ?? '';
                try {
                    const res = await fetch(this.previewUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: JSON.stringify({ content_markdown: this.content }),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.previewHtml = data.html ?? '';
                    }
                } catch {
                    this.previewHtml = '<p class="text-sm text-text-muted">Gagal memuat pratinjau.</p>';
                }
            }
        },

        scheduleLocalAndServerSave() {
            this.pendingSync = true;
            this.saveStatus = 'Menyimpan draft lokal...';

            clearTimeout(this.localDraftTimer);
            this.localDraftTimer = setTimeout(() => {
                const storage = typeof window !== 'undefined' ? window.localStorage : null;
                const result = saveLocalDraft(storage, this.draftKey, {
                    title: this.title,
                    content_markdown: this.content,
                    course_id: this.courseId,
                    tags: this.tags,
                    server_updated_at_iso: this.serverUpdatedAtIso,
                });

                if (!this.isOnline) {
                    this.saveStatus = result.ok ? 'Draft lokal tersimpan · Menunggu koneksi' : 'Menunggu koneksi (Offline)';
                    return;
                }

                this.saveStatus = result.ok ? 'Draft lokal tersimpan' : 'Perubahan belum disimpan';
            }, 600);

            if (!this.autosaveUrl || !this.title.trim()) {
                return;
            }

            if (!this.isOnline) {
                this.saveStatus = 'Menunggu koneksi (Offline)';
                return;
            }

            clearTimeout(this.autosaveTimer);
            this.autosaveTimer = setTimeout(() => this.performAutosave(), 1500);
        },

        async performAutosave(forceOverwrite = false) {
            if (!this.autosaveUrl || !this.title.trim() || this.isSaving) return;
            if (!this.isOnline) {
                this.pendingSync = true;
                this.saveStatus = 'Menunggu koneksi (Offline)';
                return;
            }

            this.isSaving = true;
            this.saveStatus = 'Menyimpan ke server...';

            const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') ?? '';
            try {
                const res = await fetch(this.autosaveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({
                        title: this.title,
                        course_id: this.courseId || null,
                        content_markdown: this.content,
                        tags: this.tags || null,
                        expected_updated_at: forceOverwrite ? null : this.serverUpdatedAtIso,
                    }),
                });

                if (res.status === 409) {
                    this.conflictDetected = true;
                    this.saveStatus = 'Konflik terdeteksi — versi server lebih baru';
                    return;
                }

                if (res.ok) {
                    const data = await res.json();
                    this.serverUpdatedAtIso = data.updated_at_iso ?? this.serverUpdatedAtIso;
                    this.pendingSync = false;
                    this.conflictDetected = false;
                    const storage = typeof window !== 'undefined' ? window.localStorage : null;
                    removeLocalDraft(storage, this.draftKey);
                    this.saveStatus = `Tersimpan di server (${data.saved_at ?? 'baru saja'})`;
                } else {
                    this.pendingSync = true;
                    this.saveStatus = 'Gagal menyimpan ke server';
                }
            } catch {
                this.pendingSync = true;
                this.saveStatus = 'Menunggu koneksi (Offline)';
            } finally {
                this.isSaving = false;
            }
        },
    };
}
