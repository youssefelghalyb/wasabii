/* Wassabii dashboards: small, dependency-free behaviours driven by data attributes. */

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];

/* Sidebar (mobile) */
const sidebar = $('#sidebar');
const backdrop = $('#sidebar-backdrop');
const setSidebar = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    backdrop?.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
};
document.addEventListener('click', (e) => {
    if (e.target.closest('[data-sidebar-toggle]')) {
        setSidebar(sidebar.classList.contains('-translate-x-full'));
    }
});

/* Modals: <button data-modal-open="id"> opens <dialog id="id"> */
document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-modal-open]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.modalOpen);
        // Optional: data-fill='{"field":"value"}' prefills inputs, data-action sets the form action.
        if (opener.dataset.fill) {
            const data = JSON.parse(opener.dataset.fill);
            Object.entries(data).forEach(([name, value]) => {
                const field = dialog.querySelector(`[name="${name}"]`);
                if (!field) return;
                if (field.type === 'checkbox') field.checked = !!value;
                else field.value = value ?? '';
            });
        }
        if (opener.dataset.action) {
            const form = dialog.querySelector('form');
            if (form) form.action = opener.dataset.action;
        }
        if (opener.dataset.method) {
            const spoof = dialog.querySelector('input[name="_method"]');
            if (spoof) spoof.value = opener.dataset.method;
        }
        if (opener.dataset.title) {
            const heading = dialog.querySelector('h3');
            if (heading) heading.textContent = opener.dataset.title;
        }
        dialog.showModal();
    }
    if (e.target.closest('[data-modal-close]')) {
        e.target.closest('dialog')?.close();
    }
    // Click on the backdrop closes the dialog
    if (e.target instanceof HTMLDialogElement) {
        const r = e.target.getBoundingClientRect();
        const inside = e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
        if (!inside) e.target.close();
    }
});

/* Re-open a dialog after a validation error: <dialog data-open-on-error> */
$$('dialog[data-open-on-error]').forEach((d) => d.showModal());

/* Confirm destructive actions: <form data-confirm="Are you sure?"> */
document.addEventListener('submit', (e) => {
    const message = e.target.dataset?.confirm;
    if (message && !window.confirm(message)) e.preventDefault();
});

/* Auto-submit selects: <select data-autosubmit> inside a form */
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form?.requestSubmit();
});

/* Copy text: <button data-copy="text"> */
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    try {
        await navigator.clipboard.writeText(btn.dataset.copy);
        const old = btn.textContent;
        btn.textContent = 'Copied';
        setTimeout(() => (btn.textContent = old), 1400);
    } catch {
        /* clipboard unavailable */
    }
});

/* Tabs: <div data-tabs data-default="plan"> with [data-tab] buttons and sibling [data-panel] sections */
$$('[data-tabs]').forEach((root) => {
    const tabs = $$('[data-tab]', root);
    const panels = $$('[data-panel]', root.parentElement);
    const show = (name, push = true) => {
        tabs.forEach((t) => t.classList.toggle('active', t.dataset.tab === name));
        panels.forEach((p) => (p.hidden = p.dataset.panel !== name));
        if (push) history.replaceState(null, '', '#' + name);
    };
    tabs.forEach((t) => t.addEventListener('click', () => show(t.dataset.tab)));
    const initial = location.hash.slice(1);
    show(tabs.some((t) => t.dataset.tab === initial) ? initial : root.dataset.default || tabs[0]?.dataset.tab, false);
});

/* Invoice line items builder */
const items = $('[data-items]');
if (items) {
    const body = $('[data-items-body]', items);
    const template = $('template', items);
    const fmt = (n) => new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);
    const taxInput = document.querySelector('[name="tax_rate"]');

    const recalc = () => {
        let subtotal = 0;
        $$('[data-item-row]', body).forEach((row) => {
            const qty = parseFloat($('[data-qty]', row).value) || 0;
            const price = parseFloat($('[data-price]', row).value) || 0;
            const line = qty * price;
            subtotal += line;
            $('[data-line]', row).textContent = fmt(line);
        });
        const tax = subtotal * ((parseFloat(taxInput?.value) || 0) / 100);
        $('[data-subtotal]', items).textContent = fmt(subtotal);
        $('[data-tax]', items).textContent = fmt(tax);
        $('[data-total]', items).textContent = fmt(subtotal + tax);
    };
    const reindex = () => {
        $$('[data-item-row]', body).forEach((row, i) => {
            $$('[name]', row).forEach((f) => (f.name = f.name.replace(/items\[[^\]]*\]/, `items[${i}]`)));
        });
    };
    const addRow = () => {
        body.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__i__', body.children.length));
        reindex();
        recalc();
    };
    $('[data-add-item]', items).addEventListener('click', addRow);
    items.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('[data-remove-item]');
        if (removeBtn && body.children.length > 1) {
            removeBtn.closest('[data-item-row]').remove();
            reindex();
            recalc();
        }
    });
    items.addEventListener('input', recalc);
    taxInput?.addEventListener('input', recalc);
    if (!body.children.length) addRow();
    recalc();
}
