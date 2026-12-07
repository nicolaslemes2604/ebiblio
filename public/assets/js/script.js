const botoesLista = document.querySelectorAll(".btn--lista");
const acervo = document.getElementById("lista-acervo");
const emprestimos = document.getElementById("lista-emprestimos");

botoesLista.forEach((botao) => {
  botao.addEventListener("click", toggleList);
});

function toggleList(event) {
  const botaoClicado = event.currentTarget;
  const alvo = botaoClicado.value;

  botoesLista.forEach((btn) => {
    btn.classList.toggle("selected", btn === botaoClicado);
  });

  if (alvo === "acervo") {
    acervo.style.display = "table-row-group";
    emprestimos.style.display = "none";
  } else if (alvo === "emprestimos") {
    acervo.style.display = "none";
    emprestimos.style.display = "table-row-group";
  }
}
