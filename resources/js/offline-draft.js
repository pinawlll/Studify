export function buildDraftKey(userId, noteId = null) {
    const uid = userId ?? 'guest';
    const nid = noteId ? String(noteId) : 'new';
    return `studify:draft:u${uid}:note:${nid}`;
}

export function saveLocalDraft(storage, key, payload) {
    if (!storage || typeof storage.setItem !== 'function') {
        return { ok: false, reason: 'unavailable' };
    }

    try {
        const serialized = JSON.stringify({
            title: payload.title ?? '',
            content_markdown: payload.content_markdown ?? '',
            course_id: payload.course_id ?? '',
            tags: payload.tags ?? '',
            saved_at_iso: payload.saved_at_iso ?? new Date().toISOString(),
            server_updated_at_iso: payload.server_updated_at_iso ?? null,
        });
        storage.setItem(key, serialized);
        return { ok: true };
    } catch {
        return { ok: false, reason: 'quota_or_error' };
    }
}

export function readLocalDraft(storage, key) {
    if (!storage || typeof storage.getItem !== 'function') {
        return null;
    }

    try {
        const raw = storage.getItem(key);
        if (!raw) return null;
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object') return null;
        return parsed;
    } catch {
        return null;
    }
}

export function removeLocalDraft(storage, key) {
    if (!storage || typeof storage.removeItem !== 'function') {
        return false;
    }

    try {
        storage.removeItem(key);
        return true;
    } catch {
        return false;
    }
}

export function clearUserDrafts(storage, userId) {
    if (!storage || typeof storage.length !== 'number' || typeof storage.key !== 'function') {
        return 0;
    }

    const prefix = `studify:draft:u${userId}:`;
    const keysToRemove = [];

    try {
        for (let i = 0; i < storage.length; i++) {
            const k = storage.key(i);
            if (k && k.startsWith(prefix)) {
                keysToRemove.push(k);
            }
        }
        keysToRemove.forEach((k) => storage.removeItem(k));
        return keysToRemove.length;
    } catch {
        return 0;
    }
}

export function hasNewerLocalDraft(localDraft, serverUpdatedAtIso) {
    if (!localDraft || !localDraft.saved_at_iso) {
        return false;
    }

    const hasContent = Boolean((localDraft.title && localDraft.title.trim()) || (localDraft.content_markdown && localDraft.content_markdown.trim()));
    if (!hasContent) {
        return false;
    }

    if (!serverUpdatedAtIso) {
        return true;
    }

    const localTime = Date.parse(localDraft.saved_at_iso);
    const serverTime = Date.parse(serverUpdatedAtIso);

    if (Number.isNaN(localTime)) return false;
    if (Number.isNaN(serverTime)) return true;

    return localTime > serverTime;
}

export function detectSyncConflict(expectedServerIso, actualServerIso) {
    if (!expectedServerIso || !actualServerIso) {
        return false;
    }
    const expected = Date.parse(expectedServerIso);
    const actual = Date.parse(actualServerIso);
    if (Number.isNaN(expected) || Number.isNaN(actual)) {
        return false;
    }
    return actual > expected;
}
