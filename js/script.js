document.addEventListener('DOMContentLoaded', () => {
    const navToggles = document.querySelectorAll('[data-nav-toggle]');
    navToggles.forEach((navToggle) => {
        const scope = navToggle.closest('header, aside, .navbar, .admin-sidebar') || document;
        const navLinks = scope.querySelector('[data-nav-links]') || document.querySelector('[data-nav-links]');
        if (!navLinks) return;

        navToggle.setAttribute('aria-expanded', navLinks.classList.contains('open') ? 'true' : 'false');

        navToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        document.querySelectorAll('[data-nav-links].open').forEach((navLinks) => {
            navLinks.classList.remove('open');
            const scope = navLinks.closest('header, aside, .navbar, .admin-sidebar') || document;
            const navToggle = scope.querySelector('[data-nav-toggle]');
            if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
        });
    });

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
