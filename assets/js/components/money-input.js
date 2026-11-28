(() => {
  function cleanMoney(value) {
    const input = String(value).replace(/[^\d,]/g, '');
    const separator = input.indexOf(',');
    const whole = (separator < 0 ? input : input.slice(0, separator)).slice(0, 12);
    const fraction = separator < 0 ? '' : input.slice(separator + 1).replace(/,/g, '').slice(0, 2);
    return {whole, fraction, hasDecimal: separator >= 0};
  }

  function formatValue(value, canonical = false) {
    let source = String(value);
    if (canonical && /^\d{1,12}(?:\.\d{1,2})?$/.test(source)) {
      source = source.replace('.', ',');
    }
    const {whole, fraction, hasDecimal} = cleanMoney(source);
    const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return grouped + (hasDecimal ? ',' + fraction : '');
  }

  function formatField(field, canonical = false) {
    const beforeCaret = field.value.slice(0, field.selectionStart ?? field.value.length);
    const digitsBeforeCaret = (canonical ? beforeCaret.replace(/\D/g, '') : beforeCaret.replace(/[^\d]/g, '')).length;
    const hadDecimalBeforeCaret = beforeCaret.includes(',');
    field.value = formatValue(field.value, canonical);

    if (document.activeElement === field) {
      let position = 0;
      let digitsToPass = digitsBeforeCaret;
      while (position < field.value.length && digitsToPass > 0) {
        if (/\d/.test(field.value[position])) digitsToPass--;
        position++;
      }
      if (digitsToPass === 0 && hadDecimalBeforeCaret) {
        const decimalPosition = field.value.indexOf(',');
        if (decimalPosition >= 0 && position <= decimalPosition) position = decimalPosition + 1;
      }
      field.setSelectionRange(position, position);
    }
  }

  function parseValue(value) {
    const {whole, fraction, hasDecimal} = cleanMoney(value);
    if (!whole || (hasDecimal && !fraction)) return null;
    return whole + (hasDecimal ? '.' + fraction : '');
  }

  window.moneyInput = {
    format: formatField,
    parse: parseValue,
  };

  document.querySelectorAll('[data-money-input]').forEach(field => {
    field.addEventListener('input', () => formatField(field));
    field.addEventListener('blur', () => formatField(field));
  });
})();
