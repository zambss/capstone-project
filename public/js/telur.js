// ============================================================
// ARKA FARM — Handler Modal & Filter Produksi Telur
// ============================================================

let activeDetailTelur = null;

function formatGramPerButir(butir, beratKg) {
    const b = parseFloat(butir || '0');
    const kg = parseFloat(beratKg || '0');
    if (b <= 0 || kg <= 0) return '—';
    const gram = (kg * 1000) / b;
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1
    }).format(gram) + ' g/butir';
}

function openTelurDetail(data) {
    activeDetailTelur = data;

    const setText = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    };

    setText('detTelurSub', data.tanggal_full);
    setText('detTelurTanggal', data.tanggal_full);
    setText('detTelurKandang', data.kandang_nama);
    setText('detTelurButir', data.butir_fmt + ' butir');
    setText('detTelurBerat', data.berat_fmt + ' kg');
    setText('detTelurRata', formatGramPerButir(data.jumlah_butir, data.berat_kg));
    setText('detTelurRusak', data.telur_rusak > 0 ? data.rusak_fmt + ' butir' : '0 butir');
    setText('detTelurCatatan', data.keterangan || '—');
    setText('detTelurUser', data.pencatat || '—');
    setText('detTelurWaktu', data.waktu_catat || '—');

    openModalById('modalDetailTelur');
}

function openTelurEdit(data) {
    const form = document.getElementById('formEditTelur');
    if (!form) return;

    form.action = data.update_url;
    document.getElementById('editTelurActionHidden').value = data.update_url;
    document.getElementById('editTelurSub').textContent = data.tanggal_full;
    document.getElementById('editTelurTanggal').value = data.tanggal_iso;
    document.getElementById('editTelurKandang').value = data.kandang_id;
    document.getElementById('editTelurButir').value = data.jumlah_butir;
    document.getElementById('editTelurBerat').value = data.berat_kg;
    document.getElementById('editTelurRusak').value = data.telur_rusak ?? 0;
    document.getElementById('editTelurCatatan').value = data.keterangan || '';

    updateAvgPreview('editTelurButir', 'editTelurBerat', 'editTelurAvgHint');
    openModalById('modalEditTelur');
}

function openTelurDelete(data) {
    const form = document.getElementById('formDeleteTelur');
    if (!form) return;

    form.action = data.destroy_url;
    document.getElementById('delTelurMsg').innerHTML =
        'Catatan <b>' + escapeHtml(data.butir_fmt) + ' butir (' + escapeHtml(data.berat_fmt) + ' kg)</b> pada <b>' +
        escapeHtml(data.tanggal_full) + '</b> (' + escapeHtml(data.kandang_nama) +
        ') akan dihapus dan nilai FCR akan dihitung ulang.';

    openModalById('modalHapusTelur');
}

function updateAvgPreview(butirId, beratId, hintId) {
    const butirEl = document.getElementById(butirId);
    const beratEl = document.getElementById(beratId);
    const hintEl = document.getElementById(hintId);
    if (!butirEl || !beratEl || !hintEl) return;

    const avgText = formatGramPerButir(butirEl.value, beratEl.value);
    hintEl.textContent = avgText !== '—'
        ? 'Rata-rata bobot: ' + avgText
        : 'Rata-rata bobot otomatis dihitung dari jumlah butir & berat bersih.';
}

document.addEventListener('DOMContentLoaded', () => {
    // Tombol "Ubah" dari dalam pop-up Detail Produksi Telur
    const btnDetailToEdit = document.getElementById('btnDetailTelurToEdit');
    if (btnDetailToEdit) {
        btnDetailToEdit.addEventListener('click', () => {
            if (!activeDetailTelur) return;
            closeModalById('modalDetailTelur');
            openTelurEdit(activeDetailTelur);
        });
    }

    // Pratinjau rata-rata gram/butir pada form Tambah & Edit
    ['addTelurButir', 'addTelurBerat'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', () => updateAvgPreview('addTelurButir', 'addTelurBerat', 'addTelurAvgHint'));
    });

    ['editTelurButir', 'editTelurBerat'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', () => updateAvgPreview('editTelurButir', 'editTelurBerat', 'editTelurAvgHint'));
    });

    // Live filter pencarian cepat di tabel Produksi Telur
    const searchInput = document.getElementById('egQ');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#egTableBody tr');
            if (!rows.length) return;

            let totalButir = 0;
            let totalBerat = 0;

            rows.forEach((tr) => {
                const match = !term || (tr.dataset.search || '').includes(term);
                tr.style.display = match ? '' : 'none';
                if (match) {
                    totalButir += parseInt(tr.dataset.butir || '0', 10);
                    totalBerat += parseFloat(tr.dataset.berat || '0');
                }
            });

            const summaryEl = document.getElementById('egSummary');
            if (summaryEl) {
                const fmtButir = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(totalButir);
                const fmtBerat = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: totalBerat % 1 !== 0 ? 1 : 0,
                    maximumFractionDigits: 2
                }).format(totalBerat);
                summaryEl.textContent = 'Total: ' + fmtButir + ' butir · ' + fmtBerat + ' kg';
            }
        });
    }
});