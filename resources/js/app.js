import './bootstrap';
import './navbar';
/* resources/js/app.js */

// Attach events for a single row
function attachRowEvents(row) {
    const edit = row.querySelector('.edit-btn');
    const del = row.querySelector('.delete-btn');

    edit?.addEventListener('click', () => {
        const nameCell = row.children[1];
        const emailCell = row.children[2];

        const newName = prompt('Edit name', nameCell.textContent.trim());
        if (newName === null) return;

        const newEmail = prompt('Edit email', emailCell.textContent.trim());
        if (newEmail === null) return;

        nameCell.textContent = newName;
        emailCell.textContent = newEmail;
    });

    del?.addEventListener('click', () => {
        const nm = row.children[1].textContent.trim();
        if (confirm(`Delete ${nm}?`)) row.remove();
    });
}


function attachAllRows() {
document.querySelectorAll('#usersTable tbody tr').forEach(tr => attachRowEvents(tr));
}


function addUser() {
const name = prompt('Name:'); if (!name) return;
const email = prompt('Email:'); if (!email) return;
const tbody = document.querySelector('#usersTable tbody');
const tr = createRow({name, email});
tbody.appendChild(tr);
attachRowEvents(tr);
}


function bulkDelete() {
const rows = Array.from(document.querySelectorAll('.row-checkbox'))
.filter(ch => ch.checked)
.map(ch => ch.closest('tr'));
if (!rows.length) { alert('No rows selected'); return; }
if (!confirm(`Delete ${rows.length} selected row(s)?`)) return;
rows.forEach(r => r.remove());
}


// Shortcuts
function initShortcuts() {
document.addEventListener('keydown', (e) => {
if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA')) return;
if (e.key === 'h' || e.key === 'H') window.location.href = '/';
if (e.key === 'u' || e.key === 'U') window.location.href = '/users';
if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
const search = document.querySelector('#globalSearch');
if (search) { e.preventDefault(); search.focus(); }
}
});
}


// Select all checkbox handler
function initSelectAll() {
const sel = document.getElementById('selectAll');
sel?.addEventListener('change', () => {
document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = sel.checked);
});
}


// DOM ready
window.addEventListener('DOMContentLoaded', () => {
initTheme(); initLang();
document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
document.getElementById('langSelect')?.addEventListener('change', (e) => setLang(e.target.value));
document.getElementById('addUserBtn')?.addEventListener('click', addUser);
document.getElementById('bulkDeleteBtn')?.addEventListener('click', bulkDelete);
attachAllRows(); initShortcuts(); initSelectAll();
});
