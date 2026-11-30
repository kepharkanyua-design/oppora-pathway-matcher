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

  const gradeForm = document.querySelector('[data-grade-review-form]');
  const reviewPanel = gradeForm?.querySelector('[data-grade-review]');
  const reviewButton = gradeForm?.querySelector('[data-review-grades]');
  const confirmation = gradeForm?.querySelector('[data-grade-confirmation]');
  const confirmButton = gradeForm?.querySelector('[data-confirm-grade-save]');
  if (gradeForm && reviewPanel && reviewButton && confirmation && confirmButton && rows) {
    let allowSubmit = false;
    const resetReview = () => {
      if (reviewPanel.hidden) return;
      reviewPanel.hidden = true;
      reviewButton.hidden = false;
      confirmation.checked = false;
      confirmation.required = false;
      allowSubmit = false;
    };

    gradeForm.addEventListener('submit', (event) => {
      if (allowSubmit) return;
      event.preventDefault();

      const fileInput = gradeForm.querySelector('input[name="result_slip"]');
      const meanGrade = gradeForm.querySelector('select[name="mean_grade_id"]');
      reviewPanel.querySelector('[data-review-file]').textContent = fileInput.files[0]?.name || 'No file selected';
      reviewPanel.querySelector('[data-review-mean]').textContent = meanGrade.selectedOptions[0]?.textContent.trim() || 'Not selected';

      const list = reviewPanel.querySelector('[data-review-subjects]');
      list.replaceChildren();
      rows.querySelectorAll('.grade-input-row').forEach((row) => {
        const subject = row.querySelector('select[name="subject_id[]"]').selectedOptions[0]?.textContent.trim();
        const grade = row.querySelector('select[name="grade_id[]"]').selectedOptions[0]?.textContent.trim();
        if (!subject || !grade) return;
        const item = document.createElement('li');
        item.textContent = `${subject}: ${grade}`;
        list.appendChild(item);
      });
      if (!list.children.length) {
        const item = document.createElement('li');
        item.textContent = 'No subject grades entered';
        list.appendChild(item);
      }

      reviewButton.hidden = true;
      reviewPanel.hidden = false;
      confirmation.required = true;
      reviewPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    confirmButton.addEventListener('click', (event) => {
      if (!confirmation.checked) {
        event.preventDefault();
        confirmation.reportValidity();
        return;
      }
      allowSubmit = true;
    });

    gradeForm.querySelector('[data-edit-grades]').addEventListener('click', resetReview);
    gradeForm.addEventListener('input', (event) => {
      if (event.target !== confirmation) resetReview();
    });
    gradeForm.addEventListener('change', (event) => {
      if (event.target !== confirmation) resetReview();
    });
  }
});
