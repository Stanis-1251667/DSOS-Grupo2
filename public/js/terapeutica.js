// Formulário das terapêuticas: dados do medicamento, tipo, horas e dias da semana.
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

// Uma terapêutica fixa pede os horários; uma SOS pede os limites. O campo escondido fica desligado,
// para o browser não travar o envio por causa dele.
const horarios = document.getElementById('horarios');
const limitesSos = document.getElementById('limites-sos');
const tipos = [...document.querySelectorAll('input[name="tipo"]')];

function mostrarTipo() {
  const sos = tipos.find((tipo) => tipo.checked)?.value === 'SOS';
  horarios.hidden = sos;
  limitesSos.hidden = !sos;
  limitesSos.querySelectorAll('input').forEach((campo) => { campo.disabled = !sos; });
}

tipos.forEach((tipo) => tipo.addEventListener('change', mostrarTipo));
mostrarTipo();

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
