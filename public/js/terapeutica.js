// Formulário das terapêuticas: dados do medicamento, horas e dias da semana.
const medicamento = document.getElementById('id_medicamento');
const horas = document.getElementById('horas');
const juntarHora = document.getElementById('juntar-hora');
const todosOsDias = document.getElementById('todos-os-dias');
const dias = [...document.querySelectorAll('input[name="dias[]"]')];

function mostrarMedicamento() {
  const dados = medicamento.selectedOptions[0].dataset;
  document.getElementById('dose').value = dados.dose ?? '';
  document.getElementById('via').value = dados.via ?? '';
  document.getElementById('forma').value = dados.forma ?? '';
}

medicamento.addEventListener('change', mostrarMedicamento);
mostrarMedicamento();

juntarHora.addEventListener('click', () => {
  const nova = horas.querySelector('.hora').cloneNode(true);
  const campo = nova.querySelector('input');
  campo.value = '';
  horas.insertBefore(nova, juntarHora);
  campo.focus();
});

horas.addEventListener('click', (evento) => {
  if (!evento.target.classList.contains('tirar-hora')) {
    return;
  }
  const hora = evento.target.closest('.hora');
  // Fica sempre pelo menos um campo, para se poder escrever.
  if (horas.querySelectorAll('.hora').length > 1) {
    hora.remove();
  } else {
    hora.querySelector('input').value = '';
  }
});

todosOsDias.addEventListener('change', () => {
  dias.forEach((dia) => { dia.checked = todosOsDias.checked; });
});

dias.forEach((dia) => dia.addEventListener('change', () => {
  todosOsDias.checked = dias.every((outro) => outro.checked);
}));
