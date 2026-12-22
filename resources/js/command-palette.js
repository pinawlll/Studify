export function createCommandPalette(searchUrl) {
    return {
        open: false,
        query: '',
        loading: false,
        results: [],
        grouped: {},
        activeIndex: -1,
        debounceTimer: null,

        openPalette() {
            this.open = true;
            this.activeIndex = -1;
            this.$nextTick(() => this.$refs.paletteInput?.focus());
            this.fetchResults();
        },

        closePalette() {
            this.open = false;
            this.activeIndex = -1;
        },

        onQueryInput() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchResults();
            }, 250);
        },

        async fetchResults() {
            this.loading = true;
            try {
                const url = `${searchUrl}?q=${encodeURIComponent(this.query.trim())}&limit=5`;
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) throw new Error('Search failed');
                const data = await res.json();
                this.results = data.results ?? [];
                this.grouped = data.grouped ?? {};
                this.activeIndex = this.results.length > 0 ? 0 : -1;
            } catch {
                this.results = [];
                this.grouped = {};
            } finally {
                this.loading = false;
            }
        },

        moveDown() {
            if (this.results.length === 0) return;
            this.activeIndex = (this.activeIndex + 1) % this.results.length;
        },

        moveUp() {
            if (this.results.length === 0) return;
            this.activeIndex = (this.activeIndex - 1 + this.results.length) % this.results.length;
        },

        selectActive() {
            if (this.activeIndex >= 0 && this.results[this.activeIndex]) {
                window.location.href = this.results[this.activeIndex].url;
            }
        },

        flatIndexOf(item) {
            return this.results.findIndex((r) => r.type === item.type && r.id === item.id);
        },
    };
}
