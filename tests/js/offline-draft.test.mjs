import test from 'node:test';
import assert from 'node:assert/strict';
import {
    buildDraftKey,
    clearUserDrafts,
    detectSyncConflict,
    hasNewerLocalDraft,
    readLocalDraft,
    removeLocalDraft,
    saveLocalDraft,
} from '../../resources/js/offline-draft.js';

function createMockStorage(initial = {}) {
    const store = new Map(Object.entries(initial));
    return {
        get length() {
            return store.size;
        },
        key(index) {
            return Array.from(store.keys())[index] ?? null;
        },
        getItem(key) {
            return store.has(key) ? store.get(key) : null;
        },
        setItem(key, value) {
            store.set(key, String(value));
        },
        removeItem(key) {
            store.delete(key);
        },
    };
}

test('draft key terpisah berdasarkan user dan note', () => {
    assert.equal(buildDraftKey(1, 42), 'studify:draft:u1:note:42');
    assert.equal(buildDraftKey(2, null), 'studify:draft:u2:note:new');
});

test('menyimpan dan membaca draft lokal (judul dan isi)', () => {
    const storage = createMockStorage();
    const key = buildDraftKey(1, 10);

    const res = saveLocalDraft(storage, key, {
        title: 'Catatan Offline',
        content_markdown: 'Isi tersimpan saat koneksi putus',
        saved_at_iso: '2026-12-22T10:00:00.000Z',
    });

    assert.equal(res.ok, true);
    const loaded = readLocalDraft(storage, key);
    assert.equal(loaded.title, 'Catatan Offline');
    assert.equal(loaded.content_markdown, 'Isi tersimpan saat koneksi putus');
});

test('draft lebih baru terdeteksi untuk pemulihan dan draft lebih lama diabaikan', () => {
    const newer = {
        title: 'Baru',
        content_markdown: 'Konten baru',
        saved_at_iso: '2026-12-22T10:05:00.000Z',
    };
    const older = {
        title: 'Lama',
        content_markdown: 'Konten lama',
        saved_at_iso: '2026-12-22T09:50:00.000Z',
    };

    assert.equal(hasNewerLocalDraft(newer, '2026-12-22T10:00:00.000Z'), true);
    assert.equal(hasNewerLocalDraft(older, '2026-12-22T10:00:00.000Z'), false);
});

test('JSON rusak dan localStorage tidak tersedia ditangani dengan aman', () => {
    const storage = createMockStorage({ 'studify:draft:u1:note:5': '{broken-json' });
    assert.equal(readLocalDraft(storage, 'studify:draft:u1:note:5'), null);
    assert.equal(readLocalDraft(null, 'studify:draft:u1:note:5'), null);

    const saveRes = saveLocalDraft(null, 'studify:draft:u1:note:5', { title: 'Test' });
    assert.equal(saveRes.ok, false);
});

test('deteksi konflik sinkronisasi dan pembersihan draft per user', () => {
    assert.equal(detectSyncConflict('2026-12-22T10:00:00.000Z', '2026-12-22T10:02:00.000Z'), true);
    assert.equal(detectSyncConflict('2026-12-22T10:02:00.000Z', '2026-12-22T10:02:00.000Z'), false);

    const storage = createMockStorage();
    saveLocalDraft(storage, buildDraftKey(1, 1), { title: 'U1 N1', content_markdown: 'A' });
    saveLocalDraft(storage, buildDraftKey(1, 2), { title: 'U1 N2', content_markdown: 'B' });
    saveLocalDraft(storage, buildDraftKey(2, 1), { title: 'U2 N1', content_markdown: 'C' });

    const removed = clearUserDrafts(storage, 1);
    assert.equal(removed, 2);
    assert.equal(readLocalDraft(storage, buildDraftKey(1, 1)), null);
    assert.notEqual(readLocalDraft(storage, buildDraftKey(2, 1)), null);

    removeLocalDraft(storage, buildDraftKey(2, 1));
    assert.equal(readLocalDraft(storage, buildDraftKey(2, 1)), null);
});
