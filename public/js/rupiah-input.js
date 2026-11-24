/* Format ribuan otomatis untuk input uang: ketik 100000 -> tampil 100.000
   Pakai dengan menambah class "rupiah-input" pada <input type="text">. */
(function () {
    const digits = v => String(v == null ? '' : v).replace(/\D/g, '');

    const withDots = raw => {
        raw = raw.replace(/^0+(?=\d)/, '');            // buang nol di depan: 0500 -> 500
        return raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    // Ambil angka murni dari input: "100.000" -> 100000
    window.rupiahToNumber = el => Number(digits(el.value)) || 0;

    // Isi input dari angka: 100000 -> "100.000"
    window.rupiahSet = (el, n) => {
        el.value = withDots(String(Math.round(Number(n) || 0)));
    };

    function format(el) {
        const caret = el.selectionStart;
        const before = digits(el.value.slice(0, caret)).length;   // jumlah angka sebelum kursor

        el.value = withDots(digits(el.value));

        let seen = 0, i = 0;                                       // kembalikan posisi kursor
        while (i < el.value.length && seen < before) {
            if (/\d/.test(el.value[i])) seen++;
            i++;
        }
        el.setSelectionRange(i, i);
    }

    // Ketik/paste di input mana pun yang ber-class rupiah-input (termasuk baris yang ditambah lewat JS)
    document.addEventListener('input', function (e) {
        if (e.target.matches && e.target.matches('.rupiah-input')) format(e.target);
    });

    // Sebelum form dikirim: hapus titik agar server menerima angka murni (100000)
    document.addEventListener('submit', function (e) {
        const fields = e.target.querySelectorAll('.rupiah-input');
        fields.forEach(el => { el.value = digits(el.value); });

        // Jika submit dibatalkan (mis. validasi JS), tampilkan kembali berformat titik
        setTimeout(() => fields.forEach(el => { el.value = withDots(el.value); }), 0);
    }, true);

    // Nilai awal dari server (mis. 150000.00 pada form edit) -> 150.000
    function init() {
        document.querySelectorAll('.rupiah-input').forEach(el => {
            if (el.value !== '') window.rupiahSet(el, parseFloat(el.value));
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
