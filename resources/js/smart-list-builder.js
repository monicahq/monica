// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

const MAXIMUM_DEPTH = 5;

const PRESENCE_OPERATORS = new Set(['is_empty', 'is_not_empty', 'exists_in_template', 'does_not_exist_in_template', 'has_no_known_value']);

const emptyCondition = () => ({ criterion: null, operator: null, value: null, fields: [], parameters: {} });

let lastRowKey = 0;

// A row is keyed by the node it draws, never by its position, so that focus follows a condition that moves.
const giveKeys = (node) => {
    node.rowKey = `n${++lastRowKey}`;

    if (Array.isArray(node.conditions)) {
        node.conditions.forEach(giveKeys);
    } else {
        node.fields ??= [];
        // Empty JSON objects come back from PHP as arrays, whose named properties JSON omits.
        node.parameters = { ...node.parameters };
    }

    return node;
};

const withoutKeys = (key, value) => (key === 'rowKey' ? undefined : value);

const identityKey = (identity) => `${identity.section}:${identity.parent ?? ''}:${identity.key}:${identity.type}`;

/**
 * The editor of the conditions of a smart list. The definition is a tree of
 * groups and conditions, held here as it is sent to the server, and drawn as a
 * flat run of rows: where a group opens, each condition, and where a group
 * closes with its two buttons. Every change asks the server for a preview a
 * moment later; the server answers with the preview and the problems it found,
 * which come back here through the smart-list-issues event.
 */
const smartListBuilder = (config) => ({
    tree: config.tree,
    catalogue: config.catalogue,
    wordings: config.wordings,
    scope: config.scope,
    templateIds: config.templateIds,
    issues: config.issues,
    refused: config.refused,
    name: config.name,
    icon: config.icon,
    colour: config.colour,
    reach: config.reach,
    updating: false,
    previewFailed: false,
    previewRevision: 0,
    previewRequest: null,
    recordNames: config.chosenRecordNames,
    savedInput: '',
    submitting: false,
    announcement: '',
    timer: null,
    hasPreviewed: false,

    init() {
        if (!Array.isArray(this.tree.conditions)) {
            this.tree = { match: 'all', conditions: [] };
        }

        giveKeys(this.tree);
        this.$nextTick(() => {
            this.savedInput = this.formSnapshot();
        });

        this.$watch('tree', () => this.schedulePreview());
        this.$watch('scope', () => this.schedulePreview());
        this.$watch('templateIds', () => this.schedulePreview());
        this.$watch('name', () => this.publishFooter());
        this.$nextTick(() => this.publishFooter());

        if (this.refused) {
            this.focusRefusal();
        }
    },

    get footerNote() {
        const name = this.name.trim();

        if (name === '') {
            return this.wordings.nameFirst;
        }

        return this.reach === null ? '' : this.reach.replace('__name__', name);
    },

    // The bar holding the save button is drawn by the shell, outside this component, so it is told.
    publishFooter() {
        this.$dispatch('smart-list-footer', { canSave: this.name.trim() !== '', note: this.footerNote });
    },

    get missingTemplateIds() {
        const available = new Set(this.catalogue.domains.templates.map((template) => template.id));

        return this.templateIds.filter((id) => !available.has(id));
    },

    toggleTemplate(id) {
        this.templateIds = this.templateIds.includes(id)
            ? this.templateIds.filter((templateId) => templateId !== id)
            : [...this.templateIds, id];
    },

    joiner(row) {
        if (this.isFirst(row.path)) {
            return this.wordings.where;
        }

        return this.parentOf(row.path).match === 'all' ? this.wordings.and : this.wordings.or;
    },

    destroy() {
        clearTimeout(this.timer);
        this.previewRevision++;
        this.previewRequest?.abort();
    },

    formSnapshot() {
        return JSON.stringify([
            this.definition,
            this.scope,
            this.scope === 'some' ? this.templateIds : [],
            this.icon,
            this.colour,
            ...['name', 'description'].map((name) => this.$refs.form.elements.namedItem(name)?.value ?? ''),
        ]);
    },

    get hasUnsavedChanges() {
        return !this.submitting && (config.hasOldInput || (this.savedInput !== '' && this.savedInput !== this.formSnapshot()));
    },

    guardUnload(event) {
        if (this.hasUnsavedChanges) {
            event.preventDefault();
            event.returnValue = '';
        }
    },

    guardVisit(event) {
        if (this.hasUnsavedChanges && !window.confirm(this.wordings.discardChanges)) {
            event.preventDefault();
        }
    },

    get definition() {
        return JSON.stringify(this.tree, withoutKeys);
    },

    get rows() {
        const rows = [];

        const walk = (group, path, depth) => {
            rows.push({ type: 'group', key: `g${group.rowKey}`, path, depth, node: group });

            group.conditions.forEach((child, index) => {
                const childPath = [...path, index];

                if (this.isGroup(child)) {
                    walk(child, childPath, depth + 1);
                } else {
                    rows.push({ type: 'condition', key: `c${child.rowKey}`, path: childPath, depth: depth + 1, node: child });
                }
            });

            rows.push({ type: 'end', key: `e${group.rowKey}`, path, depth, node: group });
        };

        walk(this.tree, [], 0);

        return rows;
    },

    get conditionCount() {
        return this.rows.filter((row) => row.type === 'condition').length;
    },

    isGroup(node) {
        return node !== null && typeof node === 'object' && Array.isArray(node.conditions);
    },

    nodeAt(path) {
        return path.reduce((node, index) => node.conditions[index], this.tree);
    },

    parentOf(path) {
        return this.nodeAt(path.slice(0, -1));
    },

    canAddGroup(row) {
        return row.depth + 1 < MAXIMUM_DEPTH;
    },

    addCondition(path, el) {
        const condition = giveKeys(emptyCondition());

        this.nodeAt(path).conditions.push(condition);
        this.announce(this.wordings.conditionAdded);
        this.focusRow(el, `c${condition.rowKey}`);
    },

    addGroup(path, el) {
        const group = giveKeys({ match: 'any', conditions: [emptyCondition()] });

        this.nodeAt(path).conditions.push(group);
        this.announce(this.wordings.groupAdded);
        this.focusRow(el, `g${group.rowKey}`);
    },

    focusRow(el, key) {
        const builder = el.closest('[data-smart-list-builder]');

        this.$nextTick(() => {
            builder.querySelector(`[data-row="${key}"]`)?.querySelector('select, button:not([disabled])')?.focus();
        });
    },

    // A refused save reloads the page, so focus goes to the condition or the group to correct.
    focusRefusal() {
        const node = this.nodeAt(this.issues[0]?.path ?? []);

        this.focusRow(this.$root, `${this.isGroup(node) ? 'e' : 'c'}${node.rowKey}`);
    },

    move(path, offset, el) {
        const parent = this.parentOf(path);
        const index = path[path.length - 1];
        const target = index + offset;

        if (target < 0 || target >= parent.conditions.length) {
            return;
        }

        const [node] = parent.conditions.splice(index, 1);
        parent.conditions.splice(target, 0, node);
        this.announce(offset < 0 ? this.wordings.movedUp : this.wordings.movedDown);

        this.$nextTick(() => {
            const buttons = [...el.parentElement.querySelectorAll('button')];

            (el.disabled ? buttons.find((button) => !button.disabled) : el)?.focus();
        });
    },

    isFirst(path) {
        return path[path.length - 1] === 0;
    },

    isLast(path) {
        return path[path.length - 1] === this.parentOf(path).conditions.length - 1;
    },

    remove(path, el) {
        const parent = this.parentOf(path);
        const index = path[path.length - 1];
        const neighbour = parent.conditions[index + 1] ?? parent.conditions[index - 1] ?? null;
        const next = neighbour === null ? `e${parent.rowKey}` : `${this.isGroup(neighbour) ? 'g' : 'c'}${neighbour.rowKey}`;

        this.focusRow(el, next);
        parent.conditions.splice(index, 1);
        this.announce(this.wordings.removed);
    },

    receivePreview(detail) {
        this.issues = detail.issues;
        this.reach = detail.reach;
        this.publishFooter();

        if (this.hasPreviewed) {
            this.announce(detail.summary);
        }
    },

    announce(text) {
        this.announcement = '';
        this.$nextTick(() => {
            this.announcement = text;
        });
    },

    criterion(node) {
        return this.catalogue.criteria.find((criterion) => criterion.id === node.criterion) ?? null;
    },

    chooseCriterion(node, id) {
        node.criterion = id === '' ? null : id;
        node.operator = null;
        node.value = null;
        node.fields = [];
        node.parameters = {};
    },

    fieldOf(identity) {
        return this.catalogue.fields.find((field) => identityKey(field.identity) === identityKey(identity)) ?? null;
    },

    fieldLabel(identity) {
        const field = this.fieldOf(identity);

        if (field === null) {
            return this.wordings.unknownField;
        }

        const parent = field.parent_label === null ? '' : ` › ${field.parent_label}`;

        return `${field.section}${parent} › ${field.label}`;
    },

    fieldChoices(node) {
        const chosen = new Set(node.fields.map(identityKey));
        const type = node.fields.length > 0 ? node.fields[0].type : null;

        const first = node.fields.length > 0 ? this.fieldOf(node.fields[0]) : null;
        const comparesItems = ['item', 'items'].includes(this.valueKind(node));

        return this.catalogue.fields.filter((field) => (this.scope === 'all' || field.templates.some((id) => this.templateIds.includes(id)))
            && !chosen.has(identityKey(field.identity))
            && (type === null || field.identity.type === type)
            && (!comparesItems || first === null || field.value_list === first.value_list));
    },

    recordPickerOptions(row, relationship = false) {
        const chosen = (relationship ? row.node.parameters.contact : row.node.value) ?? '';

        return {
            url: relationship ? config.contactChoicesUrl : this.fieldOf(row.node.fields[0])?.records_url,
            listId: `smart-list-${row.key}-${relationship ? 'contacts' : 'records'}`,
            chosen,
            chosenName: chosen === '' ? '' : (this.recordNames[chosen] ?? this.wordings.unavailableRecord),
        };
    },

    chooseRecord(node, { uuid, name }, relationship = false) {
        if (uuid !== '') {
            this.recordNames[uuid] = name;
        }

        if (relationship) {
            node.parameters.contact = uuid;
        } else {
            node.value = uuid || null;
        }
    },

    relationChoicesUrl(node) {
        return node.fields.length > 0 ? this.fieldOf(node.fields[0])?.records_url : null;
    },

    addField(node, key) {
        const field = this.fieldChoices(node).find((candidate) => identityKey(candidate.identity) === key);

        if (field === undefined) {
            return;
        }

        const first = node.fields.length === 0;
        node.fields.push({ ...field.identity });

        if (first && !this.operators(node).some((operator) => operator.id === node.operator)) {
            node.operator = null;
            node.value = null;
            node.parameters = {};
        }
    },

    removeField(node, index) {
        node.fields.splice(index, 1);

        if (node.fields.length === 0) {
            node.operator = null;
            node.value = null;
            node.parameters = {};
        }
    },

    operators(node) {
        if (node.criterion === 'field') {
            const field = node.fields.length > 0 ? this.fieldOf(node.fields[0]) : null;

            if (field === null) {
                return [];
            }

            const types = new Set(node.fields.map((identity) => identity.type));

            return types.size > 1 ? field.operators.filter((operator) => PRESENCE_OPERATORS.has(operator.id)) : field.operators;
        }

        return this.criterion(node)?.operators ?? [];
    },

    operator(node) {
        return this.operators(node).find((operator) => operator.id === node.operator) ?? null;
    },

    valueKind(node) {
        return this.operator(node)?.value ?? 'none';
    },

    chooseOperator(node, id) {
        const before = this.valueKind(node);
        node.operator = id === '' ? null : id;

        if (this.valueKind(node) !== before) {
            node.value = this.blankValue(this.valueKind(node));
        }
    },

    blankValue(kind) {
        switch (kind) {
            case 'number_range':
            case 'date_range':
                return ['', ''];
            case 'duration':
                return { amount: 30, unit: 'days' };
            case 'items':
                return [];
            default:
                return null;
        }
    },

    chooseRelationshipType(node, id) {
        node.parameters.type = id;
        delete node.parameters.role;
    },

    isSymmetric(node) {
        const type = this.catalogue.domains.relationship_types.find((candidate) => candidate.id === node.parameters.type);

        return type === undefined || type.symmetric;
    },

    asksForAddressPart(node) {
        return node.criterion === 'field'
            && node.fields.length > 0
            && node.fields[0].type === 'address'
            && this.valueKind(node) !== 'none';
    },

    isNegative(node) {
        return node.criterion === 'field' && node.fields.length > 1 && ['is_not', 'does_not_contain', 'does_not_equal', 'is_none_of', 'is_not_linked_to', 'contains_none'].includes(node.operator);
    },

    /**
     * The choices a condition picks from: the templates, the items of the
     * value list of its field, or the records a relation field points at.
     */
    choices(node) {
        if (node.criterion === 'template') {
            return this.catalogue.domains.templates;
        }

        if (node.criterion === 'group') {
            return this.catalogue.domains.groups;
        }

        if (node.criterion === 'category') {
            return this.catalogue.domains.categories;
        }

        const field = node.fields.length > 0 ? this.fieldOf(node.fields[0]) : null;

        if (field === null) {
            return [];
        }

        return this.catalogue.domains.value_lists[field.value_list] ?? [];
    },

    toggleItem(node, id) {
        const items = Array.isArray(node.value) ? [...node.value] : [];
        const at = items.indexOf(id);

        if (at === -1) {
            items.push(id);
        } else {
            items.splice(at, 1);
        }

        node.value = items;
    },

    hasItem(node, id) {
        return Array.isArray(node.value) && node.value.includes(id);
    },

    issueOf(path) {
        return this.issues.find((issue) => issue.path.join('.') === path.join('.')) ?? null;
    },

    issueId(path) {
        return `smart-list-issue-${path.length === 0 ? 'root' : path.join('-')}`;
    },

    schedulePreview() {
        clearTimeout(this.timer);
        this.updating = true;
        this.previewFailed = false;
        const revision = ++this.previewRevision;
        this.previewRequest?.abort();
        this.timer = setTimeout(() => this.refreshPreview(revision), 450);
    },

    async refreshPreview(revision) {
        const form = this.$refs.preview;
        const data = new FormData(form);
        this.previewRequest = new AbortController();

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { Accept: 'application/json' },
                signal: this.previewRequest.signal,
            });

            if (!response.ok) {
                throw new Error('Preview request failed');
            }

            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            const preview = html.getElementById('smart-list-preview');

            if (!preview) {
                throw new Error('Preview response is missing its content');
            }

            if (revision === this.previewRevision) {
                this.hasPreviewed = true;
                document.getElementById('smart-list-preview')?.replaceWith(preview);
            }
        } catch {
            if (revision === this.previewRevision) {
                this.previewFailed = true;
            }
        } finally {
            if (revision === this.previewRevision) {
                this.previewRequest = null;
                this.updating = false;
            }
        }
    },
});

export default smartListBuilder;
