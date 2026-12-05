document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navLinks = document.querySelector('[data-nav-links]');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (event) => {
            const msg = el.getAttribute('data-confirm') || 'Apakah Anda yakin?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });

    // Payment method switcher on checkout page
    const methodRadios = document.querySelectorAll('input[name="metode"]');
    const methodNote = document.getElementById('metode-info');
    if (methodRadios.length && methodNote) {
        const updateNote = () => {
            const selected = document.querySelector('input[name="metode"]:checked');
            if (!selected) return;
            if (selected.value === 'qris') {
                methodNote.textContent = 'Simulasi QRIS: Anda akan diarahkan ke halaman kode QR simulasi untuk konfirmasi pembayaran.';
            } else {
                methodNote.textContent = 'Tunai di Koperasi: Pesanan dicatat dengan status menunggu dan dibayar langsung di kasir koperasi.';
            }
        };
        methodRadios.forEach((r) => r.addEventListener('change', updateNote));
        updateNote();
    }

    // Print buttons
    document.querySelectorAll('[data-print]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
});
