/**
 * FolkShop Frontend Interactivity (Bootstrap 5 + Vanilla JS)
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Live Flash Sale Countdown (to end of day)
    const countdownEls = document.querySelectorAll('[data-flash-countdown]');
    if (countdownEls.length > 0) {
        const tick = () => {
            const now = new Date();
            const end = new Date();
            end.setHours(23, 59, 59, 999);
            const diff = Math.max(0, Math.floor((end - now) / 1000));
            const h = String(Math.floor(diff / 3600)).padStart(2, '0');
            const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');

            countdownEls.forEach(el => {
                const hEl = el.querySelector('[data-cd-h]');
                const mEl = el.querySelector('[data-cd-m]');
                const sEl = el.querySelector('[data-cd-s]');
                if (hEl) hEl.textContent = h;
                if (mEl) mEl.textContent = m;
                if (sEl) sEl.textContent = s;
            });
        };
        tick();
        setInterval(tick, 1000);
    }

    // 2. Quantity Steppers (Product Detail & Cart)
    document.querySelectorAll('[data-qty-stepper]').forEach(stepper => {
        const input = stepper.querySelector('input[type="number"]');
        const decBtn = stepper.querySelector('[data-qty-dec]');
        const incBtn = stepper.querySelector('[data-qty-inc]');
        if (!input) return;

        const min = parseInt(input.getAttribute('min') || '1', 10);
        const max = parseInt(input.getAttribute('max') || '999', 10);

        const clamp = val => Math.max(min, Math.min(max, isNaN(val) ? min : val));

        decBtn?.addEventListener('click', () => {
            const next = clamp(parseInt(input.value, 10) - 1);
            if (next !== parseInt(input.value, 10)) {
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        incBtn?.addEventListener('click', () => {
            const next = clamp(parseInt(input.value, 10) + 1);
            if (next !== parseInt(input.value, 10)) {
                input.value = next;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // 3. Copy Voucher Code Buttons
    document.querySelectorAll('[data-copy-code]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const code = btn.getAttribute('data-copy-code');
            try {
                await navigator.clipboard.writeText(code);
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
                setTimeout(() => (btn.innerHTML = original), 1600);
            } catch {
                alert('Kode voucher: ' + code);
            }
        });
    });

    // 4. Live Image Upload Preview
    document.querySelectorAll('[data-image-preview-input]').forEach(input => {
        const targetSelector = input.getAttribute('data-image-preview-input');
        const preview = document.querySelector(targetSelector);
        if (!preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // 5. Quick Demo Account Autofill on Login Page
    document.querySelectorAll('[data-demo-fill]').forEach(btn => {
        btn.addEventListener('click', () => {
            const email = btn.getAttribute('data-demo-email');
            const pass = btn.getAttribute('data-demo-pass') || 'password123';
            const emailInput = document.getElementById('loginEmail');
            const passInput = document.getElementById('loginPassword');
            if (emailInput) emailInput.value = email;
            if (passInput) passInput.value = pass;
            emailInput?.focus();
        });
    });

    // 6. Register Role Toggle (Show/Hide Store Fields)
    const roleRadios = document.querySelectorAll('input[name="role"][data-role-toggle]');
    const sellerFields = document.getElementById('sellerStoreFields');
    if (roleRadios.length > 0 && sellerFields) {
        const syncRoleFields = () => {
            const selected = document.querySelector('input[name="role"]:checked')?.value;
            const isSeller = selected === 'seller';
            sellerFields.classList.toggle('d-none', !isSeller);
            sellerFields.querySelectorAll('input').forEach(inp => {
                inp.required = isSeller;
            });
        };
        roleRadios.forEach(r => r.addEventListener('change', syncRoleFields));
        syncRoleFields();
    }

    // 7. Auto-dismiss success alerts after 5s
    document.querySelectorAll('.alert-auto-dismiss').forEach(alertEl => {
        setTimeout(() => {
            if (window.bootstrap?.Alert) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                bsAlert.close();
            }
        }, 5500);
    });
});
