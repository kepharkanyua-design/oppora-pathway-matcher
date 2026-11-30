document.addEventListener('DOMContentLoaded', () => {
  const addButton = document.querySelector('[data-add-grade-row]');
  const rows = document.querySelector('[data-grade-rows]');
  if (addButton && rows) {
    addButton.addEventListener('click', () => {
      const template = rows.querySelector('.grade-input-row');
      if (!template) return;
      const clone = template.cloneNode(true);
      clone.querySelectorAll('select').forEach((select) => select.selectedIndex = 0);
      clone.querySelector('.remove-grade-row').hidden = false;
      rows.appendChild(clone);
    });
    rows.addEventListener('click', (event) => {
      const button = event.target.closest('.remove-grade-row');
      if (button && rows.querySelectorAll('.grade-input-row').length > 1) button.closest('.grade-input-row').remove();
    });
  }
});
