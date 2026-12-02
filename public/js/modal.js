// ============================================================
// ARKA FARM — Global UI, Modal, Toast & Data Kandang Handlers
// ============================================================

// 1. Toggle Sidebar pada layar <= 1024px
function toggleSidebar(open) {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('overlay');
    if (!sb) return;
    const willOpen = open === undefined ? !sb.classList.contains('open') : open;
    sb.classList.toggle('open', willOpen);
    if (ov) ov.classList.toggle('show', willOpen && window.innerWidth <= 1024);
}

// 2. Buka & Tutup Modal berdasarkan ID
function openModalById(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}

function closeModalById(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

// 3. Helper Escape HTML & Format Angka Indonesia
function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

const arkaNf0 = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
const arkaNf1 = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
const arkaNf2 = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// 4. Toast Notifikasi Dinamis
function showToast(type, msg) {
    if (!msg) return;
    let wrap = document.getElementById('toastWrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.id = 'toastWrap';
        wrap.className = 'toast-wrap';
        document.body.appendChild(wrap);
    }

    const isErr = type === 'error';
    const el = document.createElement('div');
    el.className = 'toast ' + (isErr ? 'error' : 'success');
    el.innerHTML =
        '<span class="t-ico">' +
            (isErr
                ? '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>'
                : '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>') +
        '</span>' +
        '<div class="t-msg">' + escapeHtml(msg) + '</div>' +
        '<button type="button" class="t-close" aria-label="Tutup" onclick="this.closest(\'.toast\').remove()">' +
            '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>' +
        '</button>';

    wrap.appendChild(el);
    setTimeout(() => {
        el.classList.add('out');
        setTimeout(() => el.remove(), 260);
    }, 3500);
}

// 5. Handler Modal CRUD Data Kandang
let activeDetailKandang = null;

function openKandangDetail(data) {
    activeDetailKandang = data;
    const chipClass = data.status === 'Aktif' ? 'chip-green' : 'chip-gray';

    const headerSub = document.getElementById('detKdgHeaderSub');
    if (headerSub) {
        headerSub.innerHTML =
            escapeHtml(data.kode) + ' · <span class="chip ' + chipClass + ' chip-dot">' + escapeHtml(data.status) + '</span>';
    }

    const setText = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    };

    setText('detKdgNama', data.nama);
    setText('detKdgKode', data.kode);
    setText('detKdgStatus', data.status);
    setText('detKdgKapasitas', data.kapasitas > 0 ? arkaNf0.format(data.kapasitas) + ' ekor' : '—');
    setText('detKdgKet', data.keterangan || '—');
    setText('detKdgDibuat', data.dibuat);

    setText('detPakan30', arkaNf1.format(data.pakan_30d));
    setText('detButir30', arkaNf0.format(data.butir_30d));
    setText('detBerat30', arkaNf1.format(data.berat_30d));
    setText('detFcr30', data.fcr_30d !== null ? arkaNf2.format(data.fcr_30d) : '—');

    openModalById('modalDetailKandang');
}

function openKandangEdit(data) {
    const form = document.getElementById('formEditKandang');
    if (!form) return;

    form.action = data.update_url;
    document.getElementById('editActionHidden').value = data.update_url;
    document.getElementById('editKdgSub').textContent = data.kode;
    document.getElementById('editKode').value = data.kode;
    document.getElementById('editStatus').value = data.status;
    document.getElementById('editNama').value = data.nama;
    document.getElementById('editKapasitas').value = data.kapasitas > 0 ? data.kapasitas : '';
    document.getElementById('editKeterangan').value = data.keterangan || '';

    openModalById('modalEditKandang');
}

function openKandangDelete(data) {
    const form = document.getElementById('formDeleteKandang');
    if (!form) return;

    form.action = data.destroy_url;
    document.getElementById('delKdgTitle').textContent = 'Hapus ' + data.nama + '?';

    let msg = 'Data kandang yang dihapus tidak dapat dikembalikan.';
    if ((data.pakan_count + data.telur_count) > 0) {
        msg += '<br><br><b>Perhatian:</b> ' + data.pakan_count + ' catatan pakan dan ' + data.telur_count + ' catatan produksi telur pada kandang ini juga akan terhapus.';
    }
    document.getElementById('delKdgMsg').innerHTML = msg;

    openModalById('modalHapusKandang');
}

// 6. Inisialisasi Event Listener Global (Aman dari pemanggilan ganda)
if (!window.__arkaModalInitialized) {
    window.__arkaModalInitialized = true;

    // Tutup semua pop-up yang terbuka saat menekan tombol ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay').forEach((modal) => {
                modal.style.display = 'none';
            });
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Otomatis sembunyikan toast bawaan HTML setelah 3,5 detik
        const existingToast = document.querySelector('#toastWrap .toast');
        if (existingToast) {
            setTimeout(() => {
                existingToast.classList.add('out');
                setTimeout(() => existingToast.remove(), 260);
            }, 3500);
        }

        // Baca data flash & modal error validasi dari atribut #pageFlashData
        const flashEl = document.getElementById('pageFlashData');
        if (flashEl) {
            if (flashEl.dataset.modal) {
                openModalById(flashEl.dataset.modal);
            }
            if (flashEl.dataset.toastMsg && !document.querySelector('#toastWrap .toast')) {
                showToast(flashEl.dataset.toastType, flashEl.dataset.toastMsg);
            }
        }

        // Tombol "Ubah Kandang" dari dalam modal Detail Kandang
        const btnDetailToEdit = document.getElementById('btnDetailToEdit');
        if (btnDetailToEdit) {
            btnDetailToEdit.addEventListener('click', () => {
                if (!activeDetailKandang) return;
                closeModalById('modalDetailKandang');
                openKandangEdit(activeDetailKandang);
            });
        }

        // Live filter pencarian di tabel Data Kandang
        const searchInput = document.getElementById('kdgQ');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                const rows = document.querySelectorAll('#kdgTableBody tr');
                if (!rows.length) return;

                let visible = 0;
                rows.forEach((tr) => {
                    const match = !term || (tr.dataset.search || '').includes(term);
                    tr.style.display = match ? '' : 'none';
                    if (match) visible++;
                });

                const countEl = document.getElementById('kdgCount');
                if (countEl) countEl.textContent = visible + ' kandang';
            });
        }
    });
}