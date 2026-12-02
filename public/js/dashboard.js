// ============================================================
// ARKA FARM — Handler Filter, Grafik & Sinkronisasi Real-Time Dashboard
// ============================================================

function navigateDashboard(params) {
    const url = new URL(window.location.href);
    Object.entries(params).forEach(([key, val]) => {
        if (val === null || val === undefined || val === '') {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, val);
        }
    });
    window.location.href = url.toString();
}

function selectPeriod(periodKey) {
    if (periodKey === 'custom') {
        openModalById('modalPilihPeriode');
        return;
    }

    navigateDashboard({
        period: periodKey,
        from: null,
        to: null,
    });
}

function selectChartTab(modeKey) {
    navigateDashboard({
        egg_mode: modeKey,
    });
}

function renderDeltaBadge(elId, diff) {
    const el = document.getElementById(elId);
    if (!el) return;

    if (diff === null || diff === undefined) {
        el.style.display = 'none';
        return;
    }

    const isUp = diff >= 0;
    const absFmt = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
    }).format(Math.abs(diff));

    const polyPoints = isUp
        ? '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>'
        : '<polyline points="22 17 13.5 8.5 8.5 13.5 2 7"/><polyline points="16 17 22 17 22 11"/>';

    el.style.display = 'inline-flex';
    el.innerHTML =
        '<svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            polyPoints +
        '</svg> ' +
        absFmt + '%';
}

function renderEggChartSvg(buckets) {
    const svg = document.getElementById('dashEggChartSvg');
    if (!svg || !Array.isArray(buckets) || buckets.length === 0) return;

    const nf0 = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const nf1 = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

    const maxVal = Math.max(...buckets.map((b) => Number(b.value || 0)), 0);
    const scaleMax = maxVal > 0 ? maxVal * 1.12 : 100;

    let peakIdx = -1;
    let peakVal = 0;
    buckets.forEach((b, idx) => {
        const v = Number(b.value || 0);
        if (v > peakVal) {
            peakVal = v;
            peakIdx = idx;
        }
    });

    const plotLeft = 56;
    const plotRight = 624;
    const plotWidth = plotRight - plotLeft;
    const baseY = 216;
    const topY = 42;
    const plotHeight = baseY - topY;
    const count = buckets.length;
    const slotW = plotWidth / count;
    const barW = Math.min(28, Math.max(12, Math.round(slotW * 0.68)));
    const labelStep = count > 12 ? 2 : 1;

    const yTicks = [
        { y: 42, val: scaleMax * 0.75 },
        { y: 100, val: scaleMax * 0.50 },
        { y: 158, val: scaleMax * 0.25 },
    ];

    let html =
        '<defs>' +
            '<linearGradient id="limeBarGrad" x1="0" y1="0" x2="0" y2="1">' +
                '<stop offset="0%" stop-color="#a3e635" />' +
                '<stop offset="100%" stop-color="#84cc16" />' +
            '</linearGradient>' +
        '</defs>';

    yTicks.forEach((t) => {
        html +=
            '<line x1="56" y1="' + t.y + '" x2="624" y2="' + t.y + '" stroke="#e8eae2" stroke-dasharray="3 3" />' +
            '<text x="46" y="' + (t.y + 4) + '" text-anchor="end" font-size="11" fill="#7d8a76">' + nf1.format(t.val) + '</text>';
    });

    html +=
        '<line x1="56" y1="216" x2="624" y2="216" stroke="#e8eae2" />' +
        '<text x="46" y="220" text-anchor="end" font-size="11" fill="#7d8a76">0</text>';

    buckets.forEach((b, idx) => {
        const val = Number(b.value || 0);
        const cx = plotLeft + slotW * idx + slotW / 2;
        const bx = Math.round(cx - barW / 2);
        const rawH = val > 0 ? Math.max(6, Math.round((val / scaleMax) * plotHeight)) : 0;
        const by = baseY - rawH;
        const isPeak = idx === peakIdx && val > 0;

        if (rawH > 0) {
            html +=
                '<rect x="' + bx + '" y="' + by + '" width="' + barW + '" height="' + rawH + '" rx="6" fill="' +
                (isPeak ? 'url(#limeBarGrad)' : '#e4e7de') + '">' +
                '<title>' + escapeHtml(b.label) + ': ' + nf0.format(val) + ' butir</title>' +
                '</rect>';
        }

        if (isPeak) {
            const badgeText = nf0.format(val) + ' butir';
            const badgeW = Math.max(74, badgeText.length * 6.8 + 18);
            const badgeX = Math.max(56, Math.min(624 - badgeW, Math.round(cx - badgeW / 2)));
            const badgeY = Math.max(6, by - 34);

            html +=
                '<rect x="' + badgeX + '" y="' + badgeY + '" width="' + badgeW + '" height="24" rx="12" fill="#16290f" />' +
                '<text x="' + Math.round(badgeX + badgeW / 2) + '" y="' + (badgeY + 16) + '" text-anchor="middle" font-size="11" font-weight="700" fill="#f2fbe4">' +
                    escapeHtml(badgeText) +
                '</text>';
        }

        if (isPeak || idx % labelStep === 0) {
            html +=
                '<text x="' + Math.round(cx) + '" y="234" text-anchor="middle" font-size="10.5"' +
                (isPeak ? ' font-weight="700" fill="#1c2a1c"' : ' fill="#7d8a76"') + '>' +
                    escapeHtml(b.label) +
                '</text>';
        }
    });

    svg.innerHTML = html;
}

function renderKandangSummary(kandangs) {
    const wrap = document.getElementById('dashKandangList');
    if (!wrap || !Array.isArray(kandangs)) return;

    if (kandangs.length === 0) {
        wrap.innerHTML = '<div class="muted small" style="padding:12px 0">Belum ada data kandang terdaftar.</div>';
        return;
    }

    const nf0 = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const nf1 = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

    wrap.innerHTML = kandangs
        .map((k) => {
            const isAktif = k.status === 'Aktif';
            const beratFmt = Number(k.berat_hari_ini || 0) > 0 ? nf1.format(k.berat_hari_ini) : '0';
            return (
                '<div class="kdg-row">' +
                    '<div class="kdg-thumb">' + escapeHtml(k.kode) + '</div>' +
                    '<div class="kdg-meta">' +
                        '<div class="kdg-name">' + escapeHtml(k.nama) + '</div>' +
                        '<div class="kdg-sub">Hari ini: ' + nf0.format(k.butir_hari_ini || 0) + ' butir · ' + beratFmt + ' kg</div>' +
                    '</div>' +
                    '<span class="chip ' + (isAktif ? 'chip-green' : 'chip-gray') + ' chip-dot">' + escapeHtml(k.status) + '</span>' +
                '</div>'
            );
        })
        .join('');
}

async function syncDashboardRealtime() {
    try {
        const res = await fetch(window.location.href, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!res.ok) return;
        const data = await res.json();

        const setHtml = (id, html) => {
            const el = document.getElementById(id);
            if (el) el.innerHTML = html;
        };
        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) el.textContent = text;
        };

        setHtml('kpiPakanVal', data.kpi.pakan_fmt + '<span class="unit">kg</span>');
        setHtml('kpiButirVal', data.kpi.butir_fmt + '<span class="unit">butir</span>');
        setHtml('kpiBeratVal', data.kpi.berat_fmt + '<span class="unit">kg</span>');
        setText('kpiFcrVal', data.kpi.fcr_fmt);

        setText('kpiPakanPeriod', data.periodLabel);
        setText('kpiButirPeriod', data.periodLabel);
        setText('kpiBeratPeriod', data.periodLabel);
        setText('kpiFcrPeriod', data.periodLabel + ' · pakan ÷ berat telur');

        renderDeltaBadge('kpiPakanDelta', data.kpi.diff_pakan);
        renderDeltaBadge('kpiButirDelta', data.kpi.diff_butir);
        renderDeltaBadge('kpiBeratDelta', data.kpi.diff_berat);

        renderEggChartSvg(data.eggChart);
        renderKandangSummary(data.kandangs);
    } catch (_) {
        // Abaikan gangguan jaringan sementara
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Validasi rentang tanggal pada pop-up Pilih Periode
    const customForm = document.getElementById('formCustomPeriod');
    if (customForm) {
        customForm.addEventListener('submit', (e) => {
            const fromVal = document.getElementById('customPeriodFrom')?.value;
            const toVal = document.getElementById('customPeriodTo')?.value;
            if (fromVal && toVal && fromVal > toVal) {
                e.preventDefault();
                showToast('error', 'Tanggal awal tidak boleh melebihi tanggal akhir.');
            }
        });
    }

    // Auto-sync real-time setiap 15 detik & saat pengguna kembali membuka tab Dashboard
    setInterval(() => {
        if (!document.hidden) {
            syncDashboardRealtime();
        }
    }, 15000);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            syncDashboardRealtime();
        }
    });
});