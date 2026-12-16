(function () {
    'use strict';

    // Konfirmasi sebelum aksi penting: <form data-confirm="..."> atau <button data-confirm="...">
    document.addEventListener('submit', function (ev) {
        const form = ev.target;
        const btn = ev.submitter;
        const msg = (btn && btn.dataset.confirm) || form.dataset.confirm;
        if (msg && !window.confirm(msg)) {
            ev.preventDefault();
            return;
        }
        // Cegah kirim ganda.
        if (!ev.defaultPrevented && btn && !btn.hasAttribute('data-no-lock') && form.target !== '_blank' && form.method.toLowerCase() === 'post') {
            setTimeout(() => { btn.disabled = true; }, 0);
        }
    });

    const fmt = (n) => new Intl.NumberFormat('id-ID').format(Math.round(n));
    const parse = (s) => {
        s = String(s || '').replace(/[^0-9,]/g, '').replace(',', '.');
        const n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    };

    // Input rupiah: tampilkan pemisah ribuan saat mengetik.
    document.addEventListener('input', (ev) => {
        const el = ev.target;
        if (!el.classList || !el.classList.contains('input-rupiah')) return;
        const raw = el.value.replace(/[^0-9]/g, '');
        el.value = raw === '' ? '' : fmt(parseInt(raw, 10));
        el.dispatchEvent(new CustomEvent('rupiah-change', { bubbles: true }));
    });

    // Absensi: tombol "semua hadir" dan penanda status.
    document.querySelectorAll('[data-set-semua]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const kode = btn.dataset.setSemua;
            document.querySelectorAll('.absen-table input[type=radio][value="' + kode + '"]').forEach((r) => { r.checked = true; });
            hitungAbsen();
        });
    });
    const hitungAbsen = () => {
        const box = document.querySelector('[data-absen-ringkas]');
        if (!box) return;
        const n = {};
        document.querySelectorAll('.absen-table input[type=radio]:checked').forEach((r) => { n[r.value] = (n[r.value] || 0) + 1; });
        box.querySelectorAll('[data-kode]').forEach((s) => { s.textContent = n[s.dataset.kode] || 0; });
    };
    document.addEventListener('change', (ev) => { if (ev.target.closest && ev.target.closest('.absen-table')) hitungAbsen(); });
    hitungAbsen();

    // Pembayaran: total otomatis & tombol "lunasi".
    const bayarForm = document.querySelector('[data-bayar-form]');
    if (bayarForm) {
        const totalEl = bayarForm.querySelector('[data-total]');
        const hitung = () => {
            let t = 0;
            bayarForm.querySelectorAll('.input-rupiah[data-sisa]').forEach((i) => { t += parse(i.value); });
            totalEl.textContent = 'Rp ' + fmt(t);
        };
        bayarForm.addEventListener('rupiah-change', hitung);
        bayarForm.querySelectorAll('[data-lunasi]').forEach((b) => {
            b.addEventListener('click', () => {
                const i = bayarForm.querySelector('#' + b.dataset.lunasi);
                i.value = i.value === '' ? fmt(parseFloat(i.dataset.sisa)) : '';
                hitung();
            });
        });
        const semua = bayarForm.querySelector('[data-lunasi-semua]');
        if (semua) {
            semua.addEventListener('click', () => {
                bayarForm.querySelectorAll('.input-rupiah[data-sisa]').forEach((i) => { i.value = fmt(parseFloat(i.dataset.sisa)); });
                hitung();
            });
        }
        hitung();
    }

    // Centang semua.
    document.querySelectorAll('[data-check-all]').forEach((master) => {
        master.addEventListener('change', () => {
            document.querySelectorAll(master.dataset.checkAll).forEach((c) => { c.checked = master.checked; });
        });
    });

    // Form tagihan: tampilkan pilihan bulan hanya untuk jenis bulanan & isi nominal bawaan.
    const jenisSel = document.querySelector('[data-jenis-select]');
    if (jenisSel) {
        const bulanBox = jenisSel.form.querySelector('[data-bulan-box]');
        const nominal = jenisSel.form.querySelector('[name=nominal]');
        const apply = (isiNominal) => {
            const o = jenisSel.selectedOptions[0];
            if (!o) return;
            bulanBox.hidden = o.dataset.tipe !== 'bulanan';
            if (isiNominal && o.dataset.nominal) nominal.value = fmt(parseFloat(o.dataset.nominal));
        };
        jenisSel.addEventListener('change', () => apply(true));
        apply(nominal && nominal.value === '');
    }

    // Modal form serbaguna: tombol dengan data-edit='{"id":1,...}' mengisi form di dalam modal.
    document.querySelectorAll('[data-modal-form]').forEach((modal) => {
        modal.addEventListener('show.bs.modal', (ev) => {
            const btn = ev.relatedTarget;
            const form = modal.querySelector('form');
            form.reset();
            form.querySelectorAll('input[type=hidden][data-reset]').forEach((h) => { h.value = ''; });
            const title = modal.querySelector('.modal-title');
            if (title) title.textContent = (btn && btn.dataset.title) || title.dataset.default || title.textContent;
            if (btn && btn.dataset.edit) {
                const data = JSON.parse(btn.dataset.edit);
                Object.keys(data).forEach((k) => {
                    const el = form.elements[k];
                    if (!el) return;
                    if (el.type === 'checkbox') el.checked = !!Number(data[k]);
                    else if (el.classList && el.classList.contains('input-rupiah')) el.value = data[k] === null ? '' : fmt(parseFloat(data[k]));
                    else el.value = data[k] === null ? '' : data[k];
                });
            }
        });
    });
})();
