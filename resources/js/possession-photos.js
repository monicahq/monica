// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

const ACCEPTED_TYPES = new Set(['image/jpeg', 'image/png', 'image/webp']);
const REFRESHED_TARGETS = 'possession-photos-heading possession-photos-body possession-main-photo';

const possessionPhotos = (options) => ({
    labels: options.labels,
    limit: options.limit,
    items: [],
    nextId: 1,
    sending: false,
    dragging: false,
    dragCount: 0,
    announcement: '',

    get room() {
        const body = document.getElementById('possession-photos-body');

        return Math.max(0, Number(body?.dataset.room ?? 0) - this.pending().length);
    },

    get holdsPhotos() {
        return Number(document.getElementById('possession-photos-body')?.dataset.room ?? 0) < this.limit;
    },

    get title() {
        return this.counted(this.labels.adding, this.items.length);
    },

    get summary() {
        const added = this.items.filter((item) => item.state === 'added').length;
        const failed = this.items.filter((item) => item.state === 'failed').length;
        const parts = [];

        if (added > 0) {
            parts.push(this.counted(this.labels.added, added));
        }

        if (failed > 0) {
            parts.push(this.counted(this.labels.notAdded, failed));
        }

        return parts.join(', ');
    },

    get dropTitle() {
        if (this.room === 0) {
            return this.labels.full;
        }

        if (this.dragCount === 0) {
            return this.labels.drop;
        }

        return this.counted(this.labels.dropCount, Math.min(this.dragCount, this.room));
    },

    get dropLine() {
        if (this.room === 0) {
            return '';
        }

        if (!this.holdsPhotos) {
            return this.labels.firstIsMain;
        }

        return this.counted(this.labels.room, this.room);
    },

    counted(phrases, count) {
        return phrases[Math.min(count, phrases.length - 1)];
    },

    pending() {
        return this.items.filter((item) => item.state === 'waiting' || item.state === 'sending');
    },

    choose() {
        this.$refs.input.click();
    },

    pick(event) {
        this.add(event.target.files);
        event.target.value = '';
    },

    dragEnter(event) {
        if (!event.dataTransfer.types.includes('Files')) {
            return;
        }

        this.dragging = true;
        this.dragCount = event.dataTransfer.items?.length ?? 0;
    },

    dragLeave(event) {
        if (event.relatedTarget && this.$root.contains(event.relatedTarget)) {
            return;
        }

        this.dragging = false;
    },

    drop(event) {
        this.dragging = false;
        this.add(event.dataTransfer.files);
    },

    add(files) {
        let room = this.room;

        Array.from(files)
            .slice(0, this.limit - this.items.length)
            .forEach((file) => {
                const item = { id: this.nextId++, file, name: file.name, size: file.size, loaded: 0, state: 'waiting', message: '' };

                if (!ACCEPTED_TYPES.has(file.type)) {
                    item.state = 'failed';
                    item.message = this.formatRefusal(file.name);
                } else if (room === 0) {
                    item.state = 'failed';
                    item.message = this.labels.noRoom;
                } else {
                    room--;
                }

                this.items.push(item);
            });

        this.announcement = this.title;
        this.sendNext();
    },

    formatRefusal(name) {
        const extension = name.includes('.') ? name.split('.').pop().toUpperCase() : '';

        if (extension === '') {
            return this.labels.unknownFormat;
        }

        return this.labels.format.replace(':format', extension);
    },

    sendNext() {
        if (this.sending) {
            return;
        }

        const item = this.items.find((candidate) => candidate.state === 'waiting');

        if (!item) {
            this.clearWhenEverythingWorked();

            return;
        }

        this.send(item);
    },

    send(item) {
        const form = this.$refs.form;
        const data = new FormData();
        const request = new XMLHttpRequest();

        data.append('_token', form.querySelector('[name="_token"]').value);
        data.append('photos[]', item.file);

        this.sending = true;
        item.state = 'sending';
        item.request = request;

        request.open('POST', form.action);
        request.setRequestHeader('Accept', 'application/json');
        request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        request.upload.onprogress = (event) => {
            if (event.lengthComputable) {
                item.loaded = event.loaded;
            }
        };
        request.onload = () => {
            if (request.status >= 200 && request.status < 300) {
                item.state = 'added';
                this.announcement = this.summary;
                this.$ajax(window.location.pathname, { target: REFRESHED_TARGETS }).then(() => this.keepFocusOnThePage());
            } else {
                item.state = 'failed';
                item.message = this.refusalFrom(request);
                this.announcement = `${item.name}: ${item.message}`;
            }

            this.finishSending();
        };
        request.onerror = () => {
            item.state = 'failed';
            item.message = this.labels.failed;
            this.finishSending();
        };
        request.onabort = () => {
            this.remove(item);
            this.finishSending();
        };
        request.send(data);
    },

    finishSending() {
        this.sending = false;
        this.sendNext();
    },

    refusalFrom(request) {
        try {
            const answer = JSON.parse(request.responseText);

            return Object.values(answer.errors ?? {}).flat()[0] ?? this.labels.failed;
        } catch {
            return this.labels.failed;
        }
    },

    cancel(item) {
        if (item.state === 'sending') {
            item.request.abort();
            this.moveFocusAfterRemoval();

            return;
        }

        this.remove(item);
        this.clearWhenEverythingWorked();
        this.moveFocusAfterRemoval();
    },

    dismiss(item) {
        this.remove(item);
        this.clearWhenEverythingWorked();
        this.moveFocusAfterRemoval();
    },

    moveFocusAfterRemoval() {
        this.$nextTick(() => {
            const visible = (element) => element.offsetParent !== null;
            const next = Array.from(this.$root.querySelectorAll('[data-upload-row-action]')).find(visible)
                ?? Array.from(document.querySelectorAll('[data-photo-add]')).find(visible);

            next?.focus();
        });
    },

    keepFocusOnThePage() {
        if (document.activeElement !== document.body) {
            return;
        }

        Array.from(document.querySelectorAll('[data-photo-add]')).find((element) => element.offsetParent !== null)?.focus();
    },

    remove(item) {
        this.items = this.items.filter((candidate) => candidate.id !== item.id);
    },

    clearWhenEverythingWorked() {
        if (this.pending().length > 0 || this.items.some((item) => item.state === 'failed')) {
            return;
        }

        this.items = [];
    },

    megabytes(bytes) {
        return new Intl.NumberFormat(document.documentElement.lang || undefined, { maximumFractionDigits: 1 }).format(bytes / 1_000_000);
    },

    sizeOf(item) {
        return this.labels.size.replace(':size', this.megabytes(item.size));
    },

    progressOf(item) {
        return this.labels.progress.replace(':done', this.megabytes(item.loaded)).replace(':total', this.megabytes(item.size));
    },

    percentOf(item) {
        return item.size === 0 ? 0 : Math.round((item.loaded / item.size) * 100);
    },

    percentLabel(item) {
        return new Intl.NumberFormat(document.documentElement.lang || undefined, { style: 'percent' }).format(this.percentOf(item) / 100);
    },
});

export default possessionPhotos;
