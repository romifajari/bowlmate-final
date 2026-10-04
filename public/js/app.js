// ===== BowlMate - JS umum =====
document.addEventListener('DOMContentLoaded', () => {
  // 1. Konfirmasi sebelum submit form yang punya data-confirm (hapus data, dll)
  document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');

    if (form && !confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });

  // 2. Tombol tambah/kurang jumlah: <div class="qty" data-qty> ... <button data-step="-1"> ... <input>
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-step]');

    if (!button) {
      return;
    }

    const box = button.closest('[data-qty]');
    const input = box?.querySelector('input');

    if (!input) {
      return;
    }

    const min = parseInt(input.min || '1', 10);
    const max = input.max ? parseInt(input.max, 10) : Infinity;
    const next = Math.min(max, Math.max(min, (parseInt(input.value, 10) || min) + parseInt(button.dataset.step, 10)));

    if (next === parseInt(input.value, 10)) {
      return;
    }

    input.value = next;

    if (box.dataset.autosubmit !== undefined) {
      box.closest('form').requestSubmit();
    }
  });

  // 3. Pencarian menu: kirim otomatis setelah berhenti mengetik 600 ms
  const search = document.querySelector('[data-autosearch]');
  if (search) {
    let t;
    search.addEventListener('input', () => {
      clearTimeout(t);
      t = setTimeout(() => search.form.submit(), 600);
    });
  }

  // 4. Hint metode pembayaran di halaman checkout
  document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('[data-pay-hint]').forEach(h => {
        h.classList.toggle('d-none', h.dataset.payHint !== radio.value);
      });
    });
  });

  // 5. Pratinjau foto profil sebelum disimpan (maks 2 MB)
  const photoInput = document.querySelector('[data-avatar-input]');
  const photoBox = document.querySelector('[data-avatar-preview]');
  if (photoInput && photoBox) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        photoInput.value = '';
        return;
      }
      const size = photoBox.dataset.size || 88;
      const img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      img.alt = 'Pratinjau foto';
      img.className = 'avatar';
      img.style.cssText = `width:${size}px;height:${size}px`;
      photoBox.replaceChildren(img);
    });
  }
});
