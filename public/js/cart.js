// ===== BowlMate - keranjang tanpa reload =====
document.addEventListener('DOMContentLoaded', () => {
  const token = document.querySelector('meta[name="csrf-token"]')?.content;

  function showFlash(message, type = 'success') {
    const box = document.getElementById('ajax-flash');

    if (!box || !message) {
      return;
    }

    const alert = document.createElement('div');
    alert.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show`;
    alert.setAttribute('role', 'alert');
    alert.textContent = message;
    box.replaceChildren(alert);

    window.setTimeout(() => {
      if (alert.isConnected) {
        alert.remove();
      }
    }, 3500);
  }

  function validationMessage(data) {
    if (data.message) {
      return data.message;
    }

    if (data.errors) {
      const first = Object.values(data.errors).flat()[0];

      if (first) {
        return first;
      }
    }

    return 'Keranjang gagal diperbarui.';
  }

  function updateCart(data) {
    const count = Number(data.cart_count || 0);
    const badge = document.getElementById('cart-count');

    if (badge) {
      badge.textContent = count;
      badge.classList.toggle('d-none', count === 0);
    }

    const content = document.getElementById('cart-content');

    if (content && typeof data.content === 'string') {
      content.innerHTML = data.content;
    }

    const bar = document.getElementById('cart-bar-slot');

    if (bar && typeof data.cart_bar === 'string') {
      bar.innerHTML = data.cart_bar;
    }
  }

  document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!form.matches('[data-cart-form], [data-cart-update], [data-cart-delete]')) {
      return;
    }

    if (event.defaultPrevented) {
      return;
    }

    event.preventDefault();

    const button = form.querySelector('button');
    const previousLabel = button?.innerHTML;

    if (button) {
      button.disabled = true;
      button.innerHTML = 'Memproses...';
    }

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        showFlash(validationMessage(data), 'error');
        return;
      }

      updateCart(data);
      showFlash(data.message, data.type);
    } catch (error) {
      showFlash('Koneksi bermasalah. Coba lagi.', 'error');
    } finally {
      if (button?.isConnected) {
        button.disabled = false;
        button.innerHTML = previousLabel;
      }
    }
  });
});
