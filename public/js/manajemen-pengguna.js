/**
 * ARKA FARM — Manajemen Pengguna & Sinkronisasi Profil (Topbar + Sidebar)
 */
(function () {
  "use strict";

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
  const modalRoot = document.getElementById("arkaModalRoot");
  const toastWrap = document.getElementById("arkaToastWrap");

  /* State Operator Aktif (dibaca dari atribut <body> layout) */
  const OperatorState = {
    id: document.body.dataset.operatorId || "",
    nama: document.body.dataset.operatorNama || "Denny Prasetyo",
    email: document.body.dataset.operatorEmail || "owner@arkafarm.id",
    username: document.body.dataset.operatorUsername || "denny",
    role: document.body.dataset.operatorRole || "Owner",
    profileUrl: document.body.dataset.profileUrl || "/profil-operator",
  };

  /* Cache daftar pengguna bila berada di halaman Manajemen Pengguna */
  let usersCache = [];
  const seedEl = document.getElementById("initialUsersJson");
  if (seedEl) {
    try {
      usersCache = JSON.parse(seedEl.textContent || "[]");
    } catch (_) {
      usersCache = [];
    }
  }

  const ICONS = {
    x: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
    xSm: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
    save: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"/><path d="M7 3v4a1 1 0 0 0 1 1h7"/></svg>',
    lock: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
    shield: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>',
    user: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    usersLg: '<svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    edit: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"/></svg>',
    eyeOff: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>',
    checkCircle: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
    alertCircle: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>',
    trash: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>',
    trashLg: '<svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>',
    helpLg: '<svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>',
  };

  function escapeHtml(s) {
    return String(s == null ? "" : s)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function getInitials(name) {
    return String(name || "?")
      .trim()
      .split(/\s+/)
      .slice(0, 2)
      .map((w) => w[0] || "")
      .join("")
      .toUpperCase();
  }

  /* ---------- Toast Notification ---------- */
  function showToast(type, message) {
    if (!toastWrap) return;
    const t = document.createElement("div");
    t.className = `toast ${type || "success"}`;
    const ico = type === "error" ? ICONS.alertCircle : ICONS.checkCircle;
    t.innerHTML = `
      <span class="t-ico">${ico}</span>
      <div class="t-msg">${escapeHtml(message)}</div>
      <button type="button" class="t-close" aria-label="Tutup">${ICONS.xSm}</button>
    `;
    const dismiss = () => {
      t.classList.add("out");
      setTimeout(() => t.remove(), 250);
    };
    t.querySelector(".t-close").addEventListener("click", dismiss);
    toastWrap.appendChild(t);
    setTimeout(dismiss, 3400);
  }

  /* ---------- Modal Helper ---------- */
  function closeModal() {
    if (modalRoot) modalRoot.innerHTML = "";
  }

  function openModal(html) {
    if (!modalRoot) return null;
    modalRoot.innerHTML = `
      <div class="modal-overlay" id="activeModalOverlay">
        <div class="modal" role="dialog" aria-modal="true">
          ${html}
        </div>
      </div>
    `;
    const ov = document.getElementById("activeModalOverlay");
    ov.addEventListener("mousedown", (e) => {
      if (e.target === ov) closeModal();
    });
    ov.querySelectorAll("[data-close-modal]").forEach((btn) => {
      btn.addEventListener("click", closeModal);
    });
    const focusEl = ov.querySelector("[data-autofocus]");
    if (focusEl) setTimeout(() => focusEl.focus(), 50);
    return ov;
  }

  function confirmDialog({ title, message, confirmText, danger = true }) {
    return new Promise((resolve) => {
      const ov = openModal(`
        <div class="modal-body" style="padding-top:22px">
          <div class="confirm-ico ${danger ? "" : "is-info"}">${danger ? ICONS.trashLg : ICONS.helpLg}</div>
          <div class="confirm-title">${escapeHtml(title)}</div>
          <div class="confirm-msg">${escapeHtml(message)}</div>
          <div class="modal-actions-end">
            <button type="button" class="btn btn-ghost" data-confirm-no>Batal</button>
            <button type="button" class="btn ${danger ? "btn-danger" : "btn-dark"}" data-confirm-yes>${escapeHtml(confirmText || "Ya, Lanjutkan")}</button>
          </div>
        </div>
      `);
      ov.querySelector("[data-confirm-no]").addEventListener("click", () => {
        closeModal();
        resolve(false);
      });
      ov.querySelector("[data-confirm-yes]").addEventListener("click", () => {
        closeModal();
        resolve(true);
      });
    });
  }

  function clearFieldErrors(scope) {
    scope.querySelectorAll(".field.has-error").forEach((f) => f.classList.remove("has-error"));
    scope.querySelectorAll(".input.invalid").forEach((el) => el.classList.remove("invalid"));
  }

  function setFieldError(inputId, msg) {
    const el = document.getElementById(inputId);
    if (!el) return;
    const field = el.closest(".field");
    if (!field) return;
    field.classList.add("has-error");
    el.classList.add("invalid");
    const errBox = field.querySelector(".field-error");
    if (errBox) errBox.textContent = msg;
  }

  /* ============================================================
     SINKRONISASI IDENTITAS OPERATOR (TOPBAR + SIDEBAR + TABEL)
     ============================================================ */
  function syncOperatorUI(op) {
    if (!op) return;
    OperatorState.id = String(op.id ?? OperatorState.id);
    OperatorState.nama = op.nama || OperatorState.nama;
    OperatorState.email = op.email || OperatorState.email;
    OperatorState.username = op.username || OperatorState.username;
    OperatorState.role = op.role || OperatorState.role;

    const initials = op.initials || getInitials(OperatorState.nama);

    // Update avatar, nama, dan role di Topbar pojok kanan atas & Sidebar kiri
    document.querySelectorAll("[data-operator-initials]").forEach((el) => {
      el.textContent = initials;
    });
    document.querySelectorAll("[data-operator-name]").forEach((el) => {
      el.textContent = OperatorState.nama;
    });
    document.querySelectorAll("[data-operator-role]").forEach((el) => {
      el.textContent = OperatorState.role;
    });

    // Simpan ke dataset body
    document.body.dataset.operatorNama = OperatorState.nama;
    document.body.dataset.operatorEmail = OperatorState.email;
    document.body.dataset.operatorUsername = OperatorState.username;
    document.body.dataset.operatorRole = OperatorState.role;
  }

  /* ============================================================
     POP-UP PENGATURAN PROFIL (Topbar Kanan Atas & Sidebar Kiri)
     ============================================================ */
  function openProfileModal() {
    const initials = getInitials(OperatorState.nama);
    const ov = openModal(`
      <div class="modal-head">
        <div>
          <div class="modal-title">Pengaturan Profil</div>
          <div class="modal-sub">Perbarui data akun operator aktif</div>
        </div>
        <button type="button" class="modal-x" data-close-modal aria-label="Tutup">${ICONS.x}</button>
      </div>
      <div class="modal-body">
        <form id="profileModalForm" novalidate>
          <div class="profile-summary-banner">
            <span class="avatar green profile-avatar-lg">${escapeHtml(initials)}</span>
            <div>
              <div class="profile-banner-name">${escapeHtml(OperatorState.nama)}</div>
              <div class="small muted">${escapeHtml(OperatorState.role)} · ${escapeHtml(OperatorState.username)}</div>
            </div>
          </div>

          <div class="form-grid">
            <div class="field full">
              <label for="profNama">Nama Lengkap <span class="req">*</span></label>
              <input type="text" class="input" id="profNama" value="${escapeHtml(OperatorState.nama)}" data-autofocus>
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="profEmail">Email <span class="req">*</span></label>
              <input type="email" class="input" id="profEmail" value="${escapeHtml(OperatorState.email)}">
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="profUser">Username <span class="req">*</span></label>
              <input type="text" class="input" id="profUser" value="${escapeHtml(OperatorState.username)}">
              <div class="field-error"></div>
            </div>
            <div class="field full">
              <label for="profPw">Password Baru</label>
              <input type="password" class="input" id="profPw" placeholder="Kosongkan jika tidak ingin mengganti">
              <div class="form-hint">Minimal 6 karakter.</div>
              <div class="field-error"></div>
            </div>
            <div class="field full">
              <label for="profPw2">Konfirmasi Password Baru</label>
              <input type="password" class="input" id="profPw2" placeholder="Ulangi password baru">
              <div class="field-error"></div>
            </div>
          </div>

          <div class="form-hint mt-12">
            ${ICONS.lock} Perubahan profil memperbarui data akun operator aktif di topbar, sidebar, dan daftar pengguna.
          </div>
        </form>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" data-close-modal>Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveProfile">${ICONS.save} Simpan Profil</button>
      </div>
    `);

    const form = ov.querySelector("#profileModalForm");
    const btnSave = ov.querySelector("#btnSaveProfile");

    async function submitProfile() {
      clearFieldErrors(form);
      const nama = document.getElementById("profNama").value.trim();
      const email = document.getElementById("profEmail").value.trim().toLowerCase();
      const username = document.getElementById("profUser").value.trim().toLowerCase();
      const password = document.getElementById("profPw").value;
      const passwordConfirmation = document.getElementById("profPw2").value;

      let invalid = false;
      if (!nama) {
        setFieldError("profNama", "Nama wajib diisi.");
        invalid = true;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setFieldError("profEmail", "Format email tidak valid.");
        invalid = true;
      }
      if (password && password.length < 6) {
        setFieldError("profPw", "Password minimal 6 karakter.");
        invalid = true;
      } else if (password && password !== passwordConfirmation) {
        setFieldError("profPw2", "Konfirmasi password tidak sama.");
        invalid = true;
      }
      if (invalid) return;

      btnSave.disabled = true;
      try {
        const res = await fetch(OperatorState.profileUrl, {
          method: "PUT",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "X-Requested-With": "XMLHttpRequest",
          },
          body: JSON.stringify({
            nama,
            email,
            username,
            password: password || null,
            password_confirmation: passwordConfirmation || null,
          }),
        });

        const json = await res.json();
        if (!res.ok || !json.valid) {
          if (json.errors) {
            if (json.errors.nama) setFieldError("profNama", json.errors.nama[0]);
            if (json.errors.email) setFieldError("profEmail", json.errors.email[0]);
            if (json.errors.username) setFieldError("profUser", json.errors.username[0]);
            if (json.errors.password) setFieldError("profPw", json.errors.password[0]);
          } else {
            showToast("error", json.message || "Gagal memperbarui profil.");
          }
          return;
        }

        syncOperatorUI(json.operator);
        closeModal();
        showToast("success", json.message || "Profil berhasil diperbarui.");

        // Jika sedang membuka halaman Manajemen Pengguna, muat ulang tabel agar baris "(Anda)" ikut ter-update
        if (typeof reloadUsersTable === "function") {
          reloadUsersTable();
        }
      } catch (err) {
        console.error(err);
        showToast("error", "Terjadi kesalahan jaringan saat menyimpan profil.");
      } finally {
        btnSave.disabled = false;
      }
    }

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      submitProfile();
    });
    btnSave.addEventListener("click", submitProfile);
  }

  /* Pasang trigger global pada semua tombol [data-open-profile] (Topbar kanan atas & Sidebar kiri) */
  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-open-profile]");
    if (!trigger) return;
    e.preventDefault();
    // Tutup drawer sidebar mobile jika sedang terbuka
    document.getElementById("sidebar")?.classList.remove("open");
    document.getElementById("overlay")?.classList.remove("show");
    openProfileModal();
  });

  /* ============================================================
     MODUL HALAMAN MANAJEMEN PENGGUNA
     ============================================================ */
  const page = document.getElementById("penggunaPage");
  if (!page) return;

  const listUrl = page.dataset.listUrl;
  const storeUrl = page.dataset.storeUrl;
  const baseUrl = page.dataset.baseUrl;

  const inputQ = document.getElementById("usQ");
  const selectRole = document.getElementById("usRole");
  const countEl = document.getElementById("usCount");
  const tableWrap = document.getElementById("usTableWrap");
  const btnAddUser = document.getElementById("btnAddUser");

  function renderUsersTable(users, totalUsers) {
    usersCache = users || [];
    if (countEl) countEl.textContent = `${usersCache.length} pengguna`;

    if (!usersCache.length) {
      tableWrap.innerHTML = `
        <div class="empty-state">
          <div class="empty-ico">${ICONS.usersLg}</div>
          <div class="empty-title">Tidak ada pengguna yang cocok</div>
          <div class="empty-desc">Coba ubah kata kunci atau filter role.</div>
        </div>
      `;
      return;
    }

    const rowsHtml = usersCache.map((u) => {
      const roleBadge = u.role === "Owner"
        ? `<span class="chip chip-dark">${ICONS.shield} Owner</span>`
        : `<span class="chip chip-lime">${ICONS.user} Admin/Asisten</span>`;

      const statusBadge = u.aktif
        ? `<span class="chip chip-green chip-dot">Aktif</span>`
        : `<span class="chip chip-red chip-dot">Nonaktif</span>`;

      const selfActions = u.isSelf ? "" : `
        <button type="button" class="act-btn lime" title="${u.aktif ? "Nonaktifkan" : "Aktifkan"}" data-toggle-user="${u.id}">
          ${u.aktif ? ICONS.eyeOff : ICONS.checkCircle}
        </button>
        <button type="button" class="act-btn danger" title="Hapus" data-delete-user="${u.id}">
          ${ICONS.trash}
        </button>
      `;

      return `
        <tr>
          <td>
            <div class="user-cell">
              <span class="avatar ${u.role === "Owner" ? "green" : ""}">${escapeHtml(u.initials)}</span>
              <span class="meta">
                <span class="name">
                  ${escapeHtml(u.nama)}
                  ${u.isSelf ? '<span class="chip chip-lime ml-4">Anda</span>' : ""}
                </span>
                <span class="mail">${escapeHtml(u.email)}</span>
              </span>
            </div>
          </td>
          <td>${escapeHtml(u.username)}</td>
          <td>${roleBadge}</td>
          <td>${statusBadge}</td>
          <td>${escapeHtml(u.createdLabel)}</td>
          <td>
            <div class="row-actions">
              <button type="button" class="act-btn" title="Edit" data-edit-user="${u.id}">
                ${ICONS.edit}
              </button>
              ${selfActions}
            </div>
          </td>
        </tr>
      `;
    }).join("");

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
          <tbody>${rowsHtml}</tbody>
        </table>
      </div>
      <div class="tbl-note">
        Menampilkan ${usersCache.length} dari ${totalUsers ?? usersCache.length} akun terdaftar.
      </div>
    `;
  }

  async function reloadUsersTable() {
    try {
      const url = new URL(listUrl, window.location.origin);
      url.searchParams.set("q", inputQ.value.trim());
      url.searchParams.set("role", selectRole.value);

      const res = await fetch(url.toString(), {
        headers: {
          "Accept": "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      });
      const json = await res.json();
      if (res.ok && json.valid) {
        if (json.operator) syncOperatorUI(json.operator);
        renderUsersTable(json.users, json.totalUsers);
      }
    } catch (err) {
      console.error("Gagal memuat daftar pengguna:", err);
    }
  }

  /* Modal Tambah / Edit Pengguna */
  function openUserModal(userId = null) {
    const user = userId ? usersCache.find((x) => String(x.id) === String(userId)) : null;
    const isEdit = Boolean(user);
    const isSelf = Boolean(user && user.isSelf);

    const ov = openModal(`
      <div class="modal-head">
        <div>
          <div class="modal-title">${isEdit ? "Ubah Data Pengguna" : "Tambah Pengguna"}</div>
          <div class="modal-sub">${isEdit ? escapeHtml(user.nama) : "Lengkapi data akun baru"}</div>
        </div>
        <button type="button" class="modal-x" data-close-modal aria-label="Tutup">${ICONS.x}</button>
      </div>
      <div class="modal-body">
        <form id="userCrudForm" novalidate>
          <div class="form-grid">
            <div class="field full">
              <label for="ufNama">Nama Lengkap <span class="req">*</span></label>
              <input type="text" class="input" id="ufNama" placeholder="cth: Andi Pratama" value="${isEdit ? escapeHtml(user.nama) : ""}" data-autofocus>
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="ufEmail">Email <span class="req">*</span></label>
              <input type="email" class="input" id="ufEmail" placeholder="nama@arkafarm.id" value="${isEdit ? escapeHtml(user.email) : ""}">
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="ufUser">Username <span class="req">*</span></label>
              <input type="text" class="input" id="ufUser" placeholder="cth: andi" value="${isEdit ? escapeHtml(user.username) : ""}">
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="ufPw">${isEdit ? "Password Baru" : 'Password <span class="req">*</span>'}</label>
              <input type="password" class="input" id="ufPw" placeholder="${isEdit ? "Isi hanya jika ingin mengganti" : "Minimal 6 karakter"}">
              <div class="form-hint">${isEdit ? "Kosongkan bila tidak diganti." : "Minimal 6 karakter."}</div>
              <div class="field-error"></div>
            </div>
            <div class="field">
              <label for="ufRole">Role <span class="req">*</span></label>
              <select class="input" id="ufRole" ${isSelf ? "disabled" : ""}>
                <option value="Admin" ${isEdit && user.role === "Admin" ? "selected" : ""}>Admin/Asisten</option>
                <option value="Owner" ${isEdit && user.role === "Owner" ? "selected" : ""}>Owner</option>
              </select>
              <div class="form-hint">${isSelf ? "Role akun Anda sendiri tidak dapat diubah." : "Owner memiliki akses penuh termasuk manajemen pengguna."}</div>
              <div class="field-error"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" data-close-modal>Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveUser">${ICONS.save} ${isEdit ? "Simpan Perubahan" : "Buat Akun"}</button>
      </div>
    `);

    const form = ov.querySelector("#userCrudForm");
    const btnSave = ov.querySelector("#btnSaveUser");

    async function submitUser() {
      clearFieldErrors(form);
      const nama = document.getElementById("ufNama").value.trim();
      const email = document.getElementById("ufEmail").value.trim().toLowerCase();
      const username = document.getElementById("ufUser").value.trim().toLowerCase();
      const password = document.getElementById("ufPw").value;
      const role = isSelf ? user.role : document.getElementById("ufRole").value;

      let invalid = false;
      if (!nama) {
        setFieldError("ufNama", "Nama lengkap wajib diisi.");
        invalid = true;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setFieldError("ufEmail", "Format email tidak valid.");
        invalid = true;
      invalid = true;
      }
      if (!isEdit && password.length < 6) {
        setFieldError("ufPw", "Password minimal 6 karakter.");
        invalid = true;
      } else if (isEdit && password && password.length < 6) {
        setFieldError("ufPw", "Password baru minimal 6 karakter.");
        invalid = true;
      }
      if (invalid) return;

      btnSave.disabled = true;
      try {
        const targetUrl = isEdit ? `${baseUrl}/${user.id}` : storeUrl;
        const method = isEdit ? "PUT" : "POST";

        const res = await fetch(targetUrl, {
          method,
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "X-Requested-With": "XMLHttpRequest",
          },
          body: JSON.stringify({
            nama,
            email,
            username,
            password: password || null,
            role,
          }),
        });

        const json = await res.json();
        if (!res.ok || !json.valid) {
          if (json.errors) {
            if (json.errors.nama) setFieldError("ufNama", json.errors.nama[0]);
            if (json.errors.email) setFieldError("ufEmail", json.errors.email[0]);
            if (json.errors.username) setFieldError("ufUser", json.errors.username[0]);
            if (json.errors.password) setFieldError("ufPw", json.errors.password[0]);
          } else {
            showToast("error", json.message || "Gagal menyimpan data pengguna.");
          }
          return;
        }

        // Jika yang diedit adalah akun operator sendiri, sinkronkan Topbar & Sidebar
        if (json.isSelf && json.operator) {
          syncOperatorUI(json.operator);
        }

        closeModal();
        showToast("success", json.message);
        await reloadUsersTable();
      } catch (err) {
        console.error(err);
        showToast("error", "Gagal terhubung ke server.");
      } finally {
        btnSave.disabled = false;
      }
    }

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      submitUser();
    });
    btnSave.addEventListener("click", submitUser);
  }

  /* Toggle Aktif / Nonaktif */
  async function handleToggleUser(userId) {
    const user = usersCache.find((x) => String(x.id) === String(userId));
    if (!user) return;

    const yes = await confirmDialog({
      title: user.aktif ? `Nonaktifkan akun ${user.nama}?` : `Aktifkan akun ${user.nama}?`,
      message: user.aktif
        ? "Akun akan ditandai sebagai nonaktif pada daftar pengguna."
        : "Akun akan ditandai kembali sebagai aktif.",
      confirmText: user.aktif ? "Ya, Nonaktifkan" : "Ya, Aktifkan",
      danger: user.aktif,
    });
    if (!yes) return;

    try {
      const res = await fetch(`${baseUrl}/${user.id}/toggle-status`, {
        method: "PATCH",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          "X-Requested-With": "XMLHttpRequest",
        },
      });
      const json = await res.json();
      if (!res.ok || !json.valid) {
        showToast("error", json.message || "Gagal mengubah status pengguna.");
        return;
      }
      showToast("success", json.message);
      await reloadUsersTable();
    } catch (err) {
      console.error(err);
      showToast("error", "Terjadi kesalahan jaringan.");
    }
  }

  /* Hapus Pengguna */
  async function handleDeleteUser(userId) {
    const user = usersCache.find((x) => String(x.id) === String(userId));
    if (!user) return;

    const yes = await confirmDialog({
      title: `Hapus akun ${user.nama}?`,
      message: "Akun akan dihapus permanen dari daftar pengguna. Data operasional yang pernah dicatat tetap tersimpan.",
      confirmText: "Ya, Hapus",
      danger: true,
    });
    if (!yes) return;

    try {
      const res = await fetch(`${baseUrl}/${user.id}`, {
        method: "DELETE",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          "X-Requested-With": "XMLHttpRequest",
        },
      });
      const json = await res.json();
      if (!res.ok || !json.valid) {
        showToast("error", json.message || "Gagal menghapus pengguna.");
        return;
      }
      showToast("success", json.message);
      await reloadUsersTable();
    } catch (err) {
      console.error(err);
      showToast("error", "Terjadi kesalahan jaringan.");
    }
  }

  /* Event Bindings */
  let searchTimer = null;
  inputQ?.addEventListener("input", () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(reloadUsersTable, 220);
  });
  selectRole?.addEventListener("change", reloadUsersTable);
  btnAddUser?.addEventListener("click", () => openUserModal(null));

  tableWrap?.addEventListener("click", (e) => {
    const editBtn = e.target.closest("[data-edit-user]");
    if (editBtn) {
      openUserModal(editBtn.dataset.editUser);
      return;
    }
    const toggleBtn = e.target.closest("[data-toggle-user]");
    if (toggleBtn) {
      handleToggleUser(toggleBtn.dataset.toggleUser);
      return;
    }
    const delBtn = e.target.closest("[data-delete-user]");
    if (delBtn) {
      handleDeleteUser(delBtn.dataset.deleteUser);
    }
  });
})();