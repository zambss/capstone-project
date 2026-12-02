/**
 * ARKA FARM — Modul Rekap Operasional
 * Menangani filter periode, preset tanggal cepat, validasi rentang tanggal,
 * dan pembaruan ringkasan serta tabel rekap harian via AJAX.
 */
(function () {
  "use strict";

  const page = document.getElementById("rekapPage");
  if (!page) return;

  const endpoint = page.dataset.endpoint;
  const pakanUrl = page.dataset.pakanUrl || "/penggunaan-pakan";

  const form = document.getElementById("rekapFilterForm");
  const selectKdg = document.getElementById("rkKdg");
  const inputFrom = document.getElementById("rkFrom");
  const inputTo = document.getElementById("rkTo");
  const bodyEl = document.getElementById("rekapBody");

  /* Format angka gaya Indonesia (1.234,56) */
  const NF0 = new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 });
  const NF1 = new Intl.NumberFormat("id-ID", { minimumFractionDigits: 0, maximumFractionDigits: 1 });
  const NF2 = new Intl.NumberFormat("id-ID", { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  function fmtNum(n, dec) {
    if (n == null || isNaN(n)) return "—";
    if (dec === 2) return NF2.format(n);
    if (dec === 1) return NF1.format(n);
    return NF0.format(n);
  }

  function fmtFCR(n) {
    return n == null || isNaN(n) ? "—" : NF2.format(n);
  }

  function escapeHtml(str) {
    return String(str == null ? "" : str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function toISO(dateObj) {
    const pad = (n) => String(n).padStart(2, "0");
    return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}`;
  }

  function todayISO() {
    return toISO(new Date());
  }

  function addDaysISO(iso, days) {
    const [y, m, d] = iso.split("-").map(Number);
    const dt = new Date(y, m - 1, d);
    dt.setDate(dt.getDate() + days);
    return toISO(dt);
  }

  /* Ikon SVG inline sesuai standar Lucide */
  const ICONS = {
    wheat: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 22 16 8"/><path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z"/></svg>',
    egg: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8 2 4 8.5 4 13.5a8 8 0 0 0 16 0C20 8.5 16 2 12 2Z"/></svg>',
    box: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
    scale: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>',
    alert: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>',
    clipboard: '<svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>',
    plus: '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>'
  };

  function renderError(message) {
    bodyEl.innerHTML = `
      <div class="card-pad">
        <div class="alert-error">
          ${ICONS.alert}
          <span>${escapeHtml(message)}</span>
        </div>
      </div>`;
  }

  function renderSkeleton() {
    bodyEl.innerHTML = `
      <div class="card-pad">
        <div class="sk sk-line w40"></div>
        <div class="sk sk-big"></div>
        <div class="sk sk-line w80"></div>
        <div class="sk sk-line w60"></div>
      </div>`;
  }

  function renderRekap(payload) {
    const s = payload.summary;
    const miniCards = [
      { label: "Rekap Penggunaan Pakan", val: `${fmtNum(s.totalPakan, s.totalPakan % 1 ? 1 : 0)} kg`, icon: ICONS.wheat, color: "lime" },
      { label: "Rekap Produksi Telur", val: `${fmtNum(s.totalButir, 0)} butir`, icon: ICONS.egg, color: "dark" },
      { label: "Rekap Berat Telur", val: `${fmtNum(s.totalBerat, s.totalBerat % 1 ? 1 : 0)} kg`, icon: ICONS.box, color: "green" },
      { label: "Rekap Nilai FCR", val: fmtFCR(s.fcr), icon: ICONS.scale, color: "plain" }
    ];

    let html = `
      <div class="card-pad pb-14">
        <div class="stat-grid rk-stat-grid">
          ${miniCards.map((m) => `
            <div class="card stat-card rk-mini-card">
              <div class="stat-top">
                <span class="stat-label">${m.label}</span>
                <span class="stat-icon ${m.color}">${m.icon}</span>
              </div>
              <div class="stat-value rk-mini-val">${m.val}</div>
            </div>
          `).join("")}
        </div>
      </div>`;

    if (!payload.daily || !payload.daily.length) {
      html += `
        <div class="empty-state">
          <div class="empty-ico">${ICONS.clipboard}</div>
          <div class="empty-title">Belum ada data operasional</div>
          <div class="empty-desc">
            Tidak ada catatan untuk ${escapeHtml(payload.kandangLabel)} pada rentang ${escapeHtml(payload.fromLabel)} – ${escapeHtml(payload.toLabel)}. Coba ubah filter atau tambahkan catatan baru.
          </div>
          <a href="${escapeHtml(pakanUrl)}" class="btn btn-primary">${ICONS.plus} Catat Pakan</a>
        </div>`;
      bodyEl.innerHTML = html;
      return;
    }

    const rowsHtml = payload.daily.map((d) => `
      <tr>
        <td>
          <span class="strong">${escapeHtml(d.tanggalLabel)}</span>
          <div class="cell-sub">${escapeHtml(d.hariLabel)}</div>
        </td>
        <td class="num">${fmtNum(d.pakan, d.pakan % 1 ? 1 : 0)} kg</td>
        <td class="num">${fmtNum(d.butir, 0)} butir</td>
        <td class="num">${fmtNum(d.berat, d.berat % 1 ? 1 : 0)} kg</td>
        <td class="num">
          <span class="chip ${d.fcr !== null ? "chip-lime" : "chip-gray"}">${fmtFCR(d.fcr)}</span>
        </td>
      </tr>
    `).join("");

    html += `
      <div class="table-scroll">
        <table class="tbl">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th class="num">Penggunaan Pakan</th>
              <th class="num">Produksi Telur</th>
              <th class="num">Berat Telur</th>
              <th class="num">Nilai FCR</th>
            </tr>
          </thead>
          <tbody>${rowsHtml}</tbody>
          <tfoot>
            <tr>
              <td>Total Periode</td>
              <td class="num">${fmtNum(s.totalPakan, 1)} kg</td>
              <td class="num">${fmtNum(s.totalButir, 0)} butir</td>
              <td class="num">${fmtNum(s.totalBerat, 1)} kg</td>
              <td class="num">${fmtFCR(s.fcr)}</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="tbl-note">
        Rekap untuk ${escapeHtml(payload.kandangLabel)} · ${s.nDays} hari dengan catatan · ${s.nFeed} catatan pakan &amp; ${s.nEggs} catatan produksi.
      </div>`;

    bodyEl.innerHTML = html;
  }

  async function fetchAndRender() {
    const from = inputFrom.value;
    const to = inputTo.value;
    const kandangId = selectKdg.value;

    if (from && to && from > to) {
      renderError("Rentang tanggal tidak valid — tanggal awal melebihi tanggal akhir.");
      return;
    }

    // Perbarui query string di URL browser tanpa reload halaman
    const url = new URL(window.location.href);
    url.searchParams.set("kandang_id", kandangId);
    url.searchParams.set("from", from);
    url.searchParams.set("to", to);
    window.history.replaceState({}, "", url);

    if (!endpoint) {
      form.submit();
      return;
    }

    renderSkeleton();

    try {
      const apiUrl = new URL(endpoint, window.location.origin);
      apiUrl.searchParams.set("kandang_id", kandangId);
      apiUrl.searchParams.set("from", from);
      apiUrl.searchParams.set("to", to);

      const res = await fetch(apiUrl.toString(), {
        headers: {
          "Accept": "application/json",
          "X-Requested-With": "XMLHttpRequest"
        }
      });

      const json = await res.json();
      if (!res.ok || !json.valid) {
        renderError(json.message || "Terjadi kesalahan saat memuat data rekap.");
        return;
      }

      renderRekap(json.data);
    } catch (err) {
      console.error("Gagal memuat rekap operasional:", err);
      renderError("Gagal terhubung ke server. Silakan muat ulang halaman.");
    }
  }

  /* Event listeners */
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    fetchAndRender();
  });

  selectKdg.addEventListener("change", fetchAndRender);

  /* Preset 7 hari & 30 hari */
  page.querySelectorAll("[data-quick-days]").forEach((btn) => {
    btn.addEventListener("click", function () {
      const n = parseInt(this.dataset.quickDays, 10);
      const today = todayISO();
      inputFrom.value = addDaysISO(today, -(n - 1));
      inputTo.value = today;
      fetchAndRender();
    });
  });

  /* Preset Bulan ini */
  const btnMonth = page.querySelector("[data-quick-month]");
  if (btnMonth) {
    btnMonth.addEventListener("click", function () {
      const today = todayISO();
      inputFrom.value = today.slice(0, 8) + "01";
      inputTo.value = today;
      fetchAndRender();
    });
  }
})();