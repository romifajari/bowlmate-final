(() => {
  const rows = document.getElementById('stock-rows');
  const template = document.getElementById('stock-row-template');
  const addButton = document.getElementById('stock-add');

  if (!rows || !template || !addButton) {
    return;
  }

  let nextIndex = rows.querySelectorAll('.stock-row').length;

  addButton.addEventListener('click', () => {
    const markup = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
    const wrapper = document.createElement('div');
    wrapper.innerHTML = markup.trim();
    rows.appendChild(wrapper.firstElementChild);
    nextIndex += 1;
  });

  rows.addEventListener('click', (event) => {
    const button = event.target.closest('.stock-remove');

    if (!button) {
      return;
    }

    if (rows.querySelectorAll('.stock-row').length === 1) {
      return;
    }

    button.closest('.stock-row').remove();
  });
})();
