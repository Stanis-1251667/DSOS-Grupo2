// Ao escolher a terapêutica SOS, preenche a quantidade receitada.
const quantidade = document.getElementById('quantidade');

document.querySelectorAll('input[name="id_terapeutica"]').forEach((opcao) => {
  opcao.addEventListener('change', () => { quantidade.value = opcao.dataset.quantidade; });
});
