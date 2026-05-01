/**
 * Batam 1 Hotel - Authentication Core Script
 * Menangani efek loading, validasi, dan notifikasi otomatis
 */

document.addEventListener('DOMContentLoaded', function () {
    const authForm = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');

    // --- 1. HANDLING FORM SUBMISSION & LOADING STATE ---
    if (authForm && submitBtn) {
        authForm.addEventListener('submit', function (e) {
            // Validasi Password jika di halaman Register/Reset
            const password = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');

            if (password && confirm) {
                if (password.value !== confirm.value) {
                    return; // Biarkan browser menangani error validation
                }
            }

            // Mencegah Double Click
            if (submitBtn.disabled) return;

            // Mengubah tampilan tombol menjadi state loading
            submitBtn.innerHTML = `
                <span class="flex items-center justify-center">
                    <i class="fas fa-circle-notch fa-spin mr-3"></i>
                    MEMPROSES...
                </span>
            `;

            // Matikan tombol agar tidak terjadi double submit
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            submitBtn.style.pointerEvents = 'none';
        });
    }

    // --- 2. AUTO-CLOSE NOTIFICATIONS (FUNGSI BARU) ---
    // Mencari semua elemen notifikasi baik yang melayang maupun inline
    const notifications = document.querySelectorAll('.hotel-notify, .hotel-notify-inline');

    notifications.forEach(note => {
        // Set waktu tunggu 5 detik (5000ms)
        setTimeout(() => {
            // Animasi memudar
            note.style.opacity = '0';
            note.style.transform = 'translateY(-10px)';
            note.style.transition = 'all 0.5s ease-in-out';

            // Hapus elemen sepenuhnya setelah animasi selesai
            setTimeout(() => {
                note.remove();
            }, 500);
        }, 5000);
    });

    // --- 3. EFEK INTERAKTIF PADA INPUT (FOCUS STATE) ---
    const inputs = document.querySelectorAll('.hotel-input');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            const parent = input.parentElement;
            parent.classList.add('scale-[1.01]');
            parent.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
        });

        input.addEventListener('blur', () => {
            input.parentElement.classList.remove('scale-[1.01]');
        });
    });
});
