// ============================================================
// ARKA FARM — Handler Modal & Filter Penggunaan Pakan
// ============================================================

let activeDetailPakan = null;

function openPakanDetail(data) {
    activeDetailPakan = data;

    const setText = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    };

    setText('detPakanSub', data.tanggal_full);
    setText('detPakanTanggal', data.tanggal_full);
    setText('detPakanKandang', data.kandang_nama);
    setText('detPakanJumlah', data.jumlah_fmt + ' kg');
    setText('detPakanCatatan', data.keterangan || '—');
    setText('detPakanUser', data.pencatat || '—');
    setText('detPakanWaktu', data.waktu_catat || '—');

    openModalById('modalDetailPakan');
}

function openPakanEdit(data) {
    const form = document.getElementById('formEditPakan');
    if (!form) return;

    form.action = data.update_url;
    document.getElementById('editPakanActionHidden').value = data.update_url;
    document.getElementById('editPakanSub').textContent = data.tanggal_full;
    document.getElementById('editPakanTanggal').value = data.tanggal_iso;
    document.getElementById('editPakanKandang').value = data.kandang_id;
    document.getElementById('editPakanJumlah').value = data.jumlah_kg;
    document.getElementById('editPakanCatatan').value = data.keterangan || '';

    openModalById('modalEditPakan');
}

function openPakanDelete(data) {
    const form = document.getElementById('formDeletePakan');
    if (!form) return;

    form.action = data.destroy_url;
    document.getElementById('delPakanMsg').innerHTML =
        'Catatan <b>' + escapeHtml(data.jumlah_fmt) + ' kg</b> pada <b>' +
        escapeHtml(data.tanggal_full) + '</b> (' + escapeHtml(data.kandang_nama) +
        ') akan dihapus dan nilai FCR akan dihitung ulang.';

    openModalById('modalHapusPakan');
}

document.addEventListener('DOMContentLoaded', () => {
    // Tombol "Ubah" dari dalam pop-up Detail Penggunaan Pakan
    const btnDetailToEdit = document.getElementById('btnDetailPakanToEdit');
    if (btnDetailToEdit) {
        btnDetailToEdit.addEventListener('click', () => {
            if (!activeDetailPakan) return;
            closeModalById('modalDetailPakan');
            openPakanEdit(activeDetailPakan);
        });
    }

    // Live filter pencarian cepat di tabel Penggunaan Pakan
    const searchInput = document.getElementById('fdQ');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#fdTableBody tr');
            if (!rows.length) return;

            let totalKg = 0;
            rows.forEach((tr) => {
                const match = !term || (tr.dataset.search || '').includes(term);
                tr.style.display = match ? '' : 'none';
                if (match) {
                    totalKg += parseFloat(tr.dataset.kg || '0');
                }
            });

            const summaryEl = document.getElementById('fdSummary');
            if (summaryEl) {
                const formatted = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: totalKg % 1 !== 0 ? 1 : 0,
                    maximumFractionDigits: 2
                }).format(totalKg);
                summaryEl.textContent = 'Total: ' + formatted + ' kg';
            }
        });
    }
});