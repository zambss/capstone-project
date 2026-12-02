@extends('layouts.app')

@section('title', 'Manajemen Pengguna — ARKA FARM')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="pengguna-page" id="penggunaPage" data-list-url="{{ route('pengguna.data') }}"
    data-store-url="{{ route('pengguna.store') }}" data-base-url="{{ url('/manajemen-pengguna') }}">

    {{-- Header Halaman --}}
    <div class="page-head">
        <div>
            <h1 class="page-title">Manajemen Pengguna</h1>
            <p class="page-desc">Kelola data akun Owner dan Admin/Asisten beserta perannya.</p>
        </div>
        <button type="button" class="btn btn-primary" id="btnAddUser" onclick="openUserFormModal(null)">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14" />
                <path d="M12 5v14" />
            </svg>
            Tambah Pengguna
        </button>
    </div>

    {{-- Banner Informasi Peran --}}
    <div class="alert-info mb-16">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path
                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
        </svg>
        <span>
            <b>Peran pengguna:</b> Owner memiliki tanggung jawab atas seluruh data operasional dan akun pengguna.
            Admin/Asisten mencatat pakan &amp; produksi telur serta melihat data dan hasil FCR. Perubahan pada akun Anda
            sendiri (<b>Anda</b>) langsung disinkronkan dengan menu profil di pojok kanan atas dan sidebar kiri.
        </span>
    </div>

    {{-- Kartu Tabel Pengguna --}}
    <div class="card">
        <div class="toolbar">
            <div class="search-box">
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="text" id="usQ" placeholder="Cari nama / email / username…" value="{{ $filters['q'] }}">
            </div>

            <select class="input us-role-select" id="usRole" aria-label="Filter Role">
                <option value="all" {{ $filters['role'] === 'all' ? 'selected' : '' }}>Semua Role</option>
                <option value="Owner" {{ $filters['role'] === 'Owner' ? 'selected' : '' }}>Owner</option>
                <option value="Admin" {{ $filters['role'] === 'Admin' ? 'selected' : '' }}>Admin/Asisten</option>
            </select>

            <span class="spacer"></span>
            <span class="small muted" id="usCount">{{ count($users) }} pengguna</span>
        </div>

        <div id="usTableWrap">
            @if (empty($users))
            <div class="empty-state">
                <div class="empty-ico">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div class="empty-title">Tidak ada pengguna yang cocok</div>
                <div class="empty-desc">Coba ubah kata kunci atau filter role.</div>
            </div>
            @else
            <div class="table-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="num">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span
                                        class="avatar {{ $u['role'] === 'Owner' ? 'green' : '' }}">{{ $u['initials'] }}</span>
                                    <span class="meta">
                                        <span class="name">
                                            {{ $u['nama'] }}
                                            @if ($u['isSelf'])
                                            <span class="chip chip-lime ml-4">Anda</span>
                                            @endif
                                        </span>
                                        <span class="mail">{{ $u['email'] }}</span>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $u['username'] }}</td>
                            <td>
                                @if ($u['role'] === 'Owner')
                                <span class="chip chip-dark">
                                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path
                                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                    </svg>
                                    Owner
                                </span>
                                @else
                                <span class="chip chip-lime">
                                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    Admin/Asisten
                                </span>
                                @endif
                            </td>
                            <td>
                                @if ($u['aktif'])
                                <span class="chip chip-green chip-dot">Aktif</span>
                                @else
                                <span class="chip chip-red chip-dot">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $u['createdLabel'] }}</td>
                            <td>
                                <div class="row-actions">
                                    <button type="button" class="act-btn" title="Edit"
                                        onclick="openUserFormModal({{ $u['id'] }})">
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                                        </svg>
                                    </button>
                                    @if (!$u['isSelf'])
                                    <button type="button" class="act-btn lime"
                                        title="{{ $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' }}"
                                        onclick="toggleUserStatus({{ $u['id'] }})">
                                        @if ($u['aktif'])
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                            <path
                                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                            <path
                                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                            <line x1="2" x2="22" y1="2" y2="22" />
                                        </svg>
                                        @else
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                        @endif
                                    </button>
                                    <button type="button" class="act-btn danger" title="Hapus"
                                        onclick="deleteUserAccount({{ $u['id'] }})">
                                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            <line x1="10" x2="10" y1="11" y2="17" />
                                            <line x1="14" x2="14" y1="11" y2="17" />
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tbl-note">
                Menampilkan {{ count($users) }} dari {{ $totalUsers }} akun terdaftar.
            </div>
            @endif
        </div>
    </div>
</div>

{{-- POP-UP TAMBAH / UBAH PENGGUNA --}}
<div class="modal-overlay" id="modalUserForm" style="display:none"
    onclick="if(event.target === this) closeUserFormModal()">
    <div class="modal">
        <div class="modal-head">
            <div>
                <div class="modal-title" id="ufModalTitle">Tambah Pengguna</div>
                <div class="modal-sub" id="ufModalSub">Lengkapi data akun baru</div>
            </div>
            <button type="button" class="modal-x" onclick="closeUserFormModal()" aria-label="Tutup">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <form id="userCrudForm" novalidate>
            <input type="hidden" id="ufUserId" value="">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field full">
                        <label for="ufNama">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" class="input" id="ufNama" placeholder="cth: Andi Pratama">
                        <div class="field-error" id="errUfNama"></div>
                    </div>
                    <div class="field">
                        <label for="ufEmail">Email <span class="req">*</span></label>
                        <input type="email" class="input" id="ufEmail" placeholder="nama@arkafarm.id">
                        <div class="field-error" id="errUfEmail"></div>
                    </div>
                    <div class="field">
                        <label for="ufUser">Username <span class="req">*</span></label>
                        <input type="text" class="input" id="ufUser" placeholder="cth: andi">
                        <div class="field-error" id="errUfUser"></div>
                    </div>
                    <div class="field">
                        <label for="ufPw" id="lblUfPw">Password <span class="req">*</span></label>
                        <input type="password" class="input" id="ufPw" placeholder="Minimal 6 karakter">
                        <div class="form-hint" id="hintUfPw">Minimal 6 karakter.</div>
                        <div class="field-error" id="errUfPw"></div>
                    </div>
                    <div class="field">
                        <label for="ufRole">Role <span class="req">*</span></label>
                        <select class="input" id="ufRole">
                            <option value="Admin">Admin/Asisten</option>
                            <option value="Owner">Owner</option>
                        </select>
                        <div class="form-hint" id="hintUfRole">Owner memiliki akses penuh termasuk manajemen pengguna.
                        </div>
                        <div class="field-error" id="errUfRole"></div>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="closeUserFormModal()">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSaveUser">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- Seed data awal untuk JS --}}
<script id="initialUsersJson" type="application/json">
@json($users)
</script>
@endsection

@push('scripts')
<script>
(function() {
    const page = document.getElementById('penggunaPage');
    const modalEl = document.getElementById('modalUserForm');
    const formEl = document.getElementById('userCrudForm');
    const tableWrap = document.getElementById('usTableWrap');
    const countEl = document.getElementById('usCount');
    const inputQ = document.getElementById('usQ');
    const selectRole = document.getElementById('usRole');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const listUrl = page.dataset.listUrl;
    const storeUrl = page.dataset.storeUrl;
    const baseUrl = page.dataset.baseUrl;

    let usersCache = [];
    try {
        usersCache = JSON.parse(document.getElementById('initialUsersJson')?.textContent || '[]');
    } catch (_) {}

    function esc(s) {
        return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g,
            '&quot;');
    }

    function notify(type, msg) {
        const wrap = document.getElementById('arkaToastWrap') || document.getElementById('toastWrap');
        if (!wrap) {
            alert(msg);
            return;
        }
        const t = document.createElement('div');
        t.className = `toast ${type}`;
        t.innerHTML =
            `<div class="t-msg">${esc(msg)}</div><button type="button" class="t-close" onclick="this.closest('.toast').remove()">✕</button>`;
        wrap.appendChild(t);
        setTimeout(() => t.remove(), 3500);
    }

    function resetErrors() {
        ['errUfNama', 'errUfEmail', 'errUfUser', 'errUfPw', 'errUfRole'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = '';
                el.style.display = 'none';
            }
        });
    }

    function showErr(id, msg) {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = msg;
            el.style.display = 'block';
        }
    }

    /* Buka Modal Tambah / Edit */
    window.openUserFormModal = function(userId) {
        resetErrors();
        const user = userId ? usersCache.find(u => String(u.id) === String(userId)) : null;
        const isEdit = Boolean(user);
        const isSelf = Boolean(user && user.isSelf);

        document.getElementById('ufUserId').value = isEdit ? user.id : '';
        document.getElementById('ufModalTitle').textContent = isEdit ? 'Ubah Data Pengguna' : 'Tambah Pengguna';
        document.getElementById('ufModalSub').textContent = isEdit ? user.nama : 'Lengkapi data akun baru';
        document.getElementById('ufNama').value = isEdit ? user.nama : '';
        document.getElementById('ufEmail').value = isEdit ? user.email : '';
        document.getElementById('ufUser').value = isEdit ? user.username : '';
        document.getElementById('ufPw').value = '';
        document.getElementById('ufPw').placeholder = isEdit ? 'Isi hanya jika ingin mengganti' :
            'Minimal 6 karakter';
        document.getElementById('lblUfPw').innerHTML = isEdit ? 'Password Baru' :
            'Password <span class="req">*</span>';
        document.getElementById('hintUfPw').textContent = isEdit ? 'Kosongkan bila tidak diganti.' :
            'Minimal 6 karakter.';
        document.getElementById('ufRole').value = isEdit ? user.role : 'Admin';
        document.getElementById('ufRole').disabled = isSelf;
        document.getElementById('hintUfRole').textContent = isSelf ?
            'Role akun Anda sendiri tidak dapat diubah.' :
            'Owner memiliki akses penuh termasuk manajemen pengguna.';
        document.getElementById('btnSaveUser').textContent = isEdit ? 'Simpan Perubahan' : 'Buat Akun';

        modalEl.style.display = 'flex';
        setTimeout(() => document.getElementById('ufNama').focus(), 50);
    };

    window.closeUserFormModal = function() {
        modalEl.style.display = 'none';
    };

    /* Render Ulang Tabel */
    function renderTable(users, total) {
        usersCache = users || [];
        if (countEl) countEl.textContent = `${usersCache.length} pengguna`;

        if (!usersCache.length) {
            tableWrap.innerHTML = `
                <div class="empty-state">
                    <div class="empty-title">Tidak ada pengguna yang cocok</div>
                    <div class="empty-desc">Coba ubah kata kunci atau filter role.</div>
                </div>`;
            return;
        }

        const rows = usersCache.map(u => `
            <tr>
                <td>
                    <div class="user-cell">
                        <span class="avatar ${u.role === 'Owner' ? 'green' : ''}">${esc(u.initials)}</span>
                        <span class="meta">
                            <span class="name">${esc(u.nama)} ${u.isSelf ? '<span class="chip chip-lime ml-4">Anda</span>' : ''}</span>
                            <span class="mail">${esc(u.email)}</span>
                        </span>
                    </div>
                </td>
                <td>${esc(u.username)}</td>
                <td>${u.role === 'Owner' ? '<span class="chip chip-dark">Owner</span>' : '<span class="chip chip-lime">Admin/Asisten</span>'}</td>
                <td>${u.aktif ? '<span class="chip chip-green chip-dot">Aktif</span>' : '<span class="chip chip-red chip-dot">Nonaktif</span>'}</td>
                <td>${esc(u.createdLabel)}</td>
                <td>
                    <div class="row-actions">
                        <button type="button" class="act-btn" title="Edit" onclick="openUserFormModal(${u.id})">✎</button>
                        ${u.isSelf ? '' : `
                            <button type="button" class="act-btn lime" title="${u.aktif ? 'Nonaktifkan' : 'Aktifkan'}" onclick="toggleUserStatus(${u.id})">${u.aktif ? '⊘' : '✓'}</button>
                            <button type="button" class="act-btn danger" title="Hapus" onclick="deleteUserAccount(${u.id})">🗑</button>
                        `}
                    </div>
                </td>
            </tr>
        `).join('');

        tableWrap.innerHTML = `
            <div class="table-scroll">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="num">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
            <div class="tbl-note">Menampilkan ${usersCache.length} dari ${total ?? usersCache.length} akun terdaftar.</div>
        `;
    }

    async function refreshUsers() {
        const url = new URL(listUrl, window.location.origin);
        url.searchParams.set('q', inputQ.value.trim());
        url.searchParams.set('role', selectRole.value);
        const res = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const json = await res.json();
        if (res.ok && json.valid) renderTable(json.users, json.totalUsers);
    }

    /* Submit Tambah / Edit */
    formEl.addEventListener('submit', async function(e) {
        e.preventDefault();
        resetErrors();

        const id = document.getElementById('ufUserId').value;
        const isEdit = Boolean(id);
        const nama = document.getElementById('ufNama').value.trim();
        const email = document.getElementById('ufEmail').value.trim().toLowerCase();
        const username = document.getElementById('ufUser').value.trim().toLowerCase();
        const password = document.getElementById('ufPw').value;
        const role = document.getElementById('ufRole').value;
        const btn = document.getElementById('btnSaveUser');

        btn.disabled = true;
        try {
            const res = await fetch(isEdit ? `${baseUrl}/${id}` : storeUrl, {
                method: isEdit ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    nama,
                    email,
                    username,
                    password: password || null,
                    role
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.valid) {
                const errs = json.errors || {};
                if (errs.nama) showErr('errUfNama', errs.nama[0]);
                if (errs.email) showErr('errUfEmail', errs.email[0]);
                if (errs.username) showErr('errUfUser', errs.username[0]);
                if (errs.password) showErr('errUfPw', errs.password[0]);
                if (json.message && !Object.keys(errs).length) notify('error', json.message);
                return;
            }

            if (json.isSelf && json.operator) {
                document.querySelectorAll('[data-operator-initials]').forEach(el => el.textContent =
                    json.operator.initials);
                document.querySelectorAll('[data-operator-name]').forEach(el => el.textContent = json
                    .operator.nama);
                document.querySelectorAll('[data-operator-role]').forEach(el => el.textContent = json
                    .operator.role);
            }

            closeUserFormModal();
            notify('success', json.message);
            await refreshUsers();
        } finally {
            btn.disabled = false;
        }
    });

    window.toggleUserStatus = async function(id) {
        const u = usersCache.find(x => String(x.id) === String(id));
        if (!u || !confirm(`${u.aktif ? 'Nonaktifkan' : 'Aktifkan'} akun ${u.nama}?`)) return;
        const res = await fetch(`${baseUrl}/${id}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const json = await res.json();
        notify(res.ok && json.valid ? 'success' : 'error', json.message);
        if (res.ok && json.valid) await refreshUsers();
    };

    window.deleteUserAccount = async function(id) {
        const u = usersCache.find(x => String(x.id) === String(id));
        if (!u || !confirm(`Hapus permanen akun ${u.nama}?`)) return;
        const res = await fetch(`${baseUrl}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const json = await res.json();
        notify(res.ok && json.valid ? 'success' : 'error', json.message);
        if (res.ok && json.valid) await refreshUsers();
    };

    let timer = null;
    inputQ.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(refreshUsers, 220);
    });
    selectRole.addEventListener('change', refreshUsers);
})();
</script>
@endpush