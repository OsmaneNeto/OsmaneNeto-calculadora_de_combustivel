function parseNumeroBR(valor) {
  if (typeof valor !== "string") return NaN;
  const normalizado = valor.trim().replace(',', '.');
  return Number(normalizado);
}

document.getElementById('formCombustivel').addEventListener('submit', function (e) {
  const alcoolEl = document.getElementById('alcool');
  const gasolinaEl = document.getElementById('gasolina');
  const erroAlcool = document.getElementById('erroAlcool');
  const erroGasolina = document.getElementById('erroGasolina');

  let ok = true;

  const alcool = parseNumeroBR(alcoolEl.value);
  const gasolina = parseNumeroBR(gasolinaEl.value);

  // Validações
  if (!isFinite(alcool) || alcool <= 0) {
    erroAlcool.textContent = 'Informe um valor numérico válido (> 0) para o álcool.';
    ok = false;
  } else {
    erroAlcool.textContent = '';
  }

  if (!isFinite(gasolina) || gasolina <= 0) {
    erroGasolina.textContent = 'Informe um valor numérico válido (> 0) para a gasolina.';
    ok = false;
  } else {
    erroGasolina.textContent = '';
  }

  if (!ok) {
    e.preventDefault();
  } else {
   
    alcoolEl.value = alcool.toString();
    gasolinaEl.value = gasolina.toString();
  }
});