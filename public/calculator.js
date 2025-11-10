document.addEventListener('DOMContentLoaded', () => {
  const select = document.getElementById('formula-select');
  const inputsContainer = document.getElementById('inputs-container');
  const calcBtn = document.getElementById('calc-btn');
  const result = document.getElementById('calc-result');

  const templates = {
    'triangle-area': [
      { id: 'a', label: 'Сторона a (см)', type: 'number' },
      { id: 'h', label: 'Высота h (см)', type: 'number' },
    ],
    'circle-circumference': [{ id: 'R', label: 'Радиус R (см)', type: 'number' }],
    'circle-area': [{ id: 'R', label: 'Радиус R (см)', type: 'number' }],
    'polygon-area': [
      { id: 'n', label: 'Число сторон n', type: 'number' },
      { id: 'a', label: 'Сторона a (см)', type: 'number' },
    ],
  };

  function renderInputs(key) {
    inputsContainer.innerHTML = '';
    templates[key].forEach(field => {
      const wrapper = document.createElement('div');
      wrapper.classList.add('input-group');
      const label = document.createElement('label');
      label.setAttribute('for', field.id);
      label.textContent = field.label;
      const input = document.createElement('input');
      input.type = field.type;
      input.id = field.id;
      input.required = true;
      wrapper.append(label, input);
      inputsContainer.appendChild(wrapper);
    });
    result.textContent = '';
  }

  renderInputs(select.value);
  select.addEventListener('change', () => renderInputs(select.value));

  calcBtn.addEventListener('click', async () => {
    const params = {};
    let valid = true;
    templates[select.value].forEach(field => {
      const el = document.getElementById(field.id);
      const val = el ? el.value : '';
      if (val === '') valid = false;
      params[field.id] = val;
    });
    if (!valid) {
      result.textContent = 'Введите все параметры!';
      result.style.color = 'red';
      return;
    }

    try {
      result.textContent = 'Вычисление...';
      const resp = await fetch('/api/calculator.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ formula: select.value, params })
      });
      const json = await resp.json();
      if (!resp.ok) {
        result.textContent = 'Ошибка: ' + (json.error || 'server error');
        result.style.color = 'red';
        return;
      }
      result.textContent = `Результат: ${Number(json.result).toFixed(2)}`;
      result.style.color = 'black';
    } catch (e) {
      result.textContent = 'Ошибка: ' + e.message;
      result.style.color = 'red';
    }
  });
});