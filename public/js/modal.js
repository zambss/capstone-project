// Toggle Sidebar pada layar <= 1024px
function toggleSidebar(open) {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('overlay');
    if (!sb) return;
    const willOpen = open === undefined ? !sb.classList.contains('open') : open;
    sb.classList.toggle('open', willOpen);
    if (ov) ov.classList.toggle('show', willOpen && window.innerWidth <= 1024);
}

// Buka & Tutup Modal berdasarkan ID
function openModalById(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}

function closeModalById(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

// Tutup semua pop-up yang terbuka saat menekan tombol ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay').forEach((modal) => {
            modal.style.display = 'none';
        });
    }
});

// Otomatis sembunyikan toast setelah 3,5 detik
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.querySelector('#toastWrap .toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('out');
            setTimeout(() => toast.remove(), 260);
        }, 3500);
    }
});