const formAdd = document.querySelector("#form_adicionar");
const formDel = document.querySelectorAll(".form_deletar");
const btnEdit = document.querySelectorAll(".form--editar");
const formEdit = document.querySelector("#form_editar");
const overlay = document.querySelector("#overlay");
const closeBtn = document.querySelector("#close");

formAdd.addEventListener("submit", async (e) => {
  e.preventDefault();
  const dados = new FormData(formAdd);
  const resposta = await fetch("../api/functions/livros.php?acao=adicionar", {
    method: "POST",
    body: dados,
  });
  const resultado = await resposta.json();
  if (resposta.ok) {
    window.location.reload();
  } else {
    console.error(resultado.mensagem);
  }
});

formDel.forEach((e) => {
  e.addEventListener("submit", async (el) => {
    el.preventDefault();
    const dados = new FormData(e);
    const resposta = await fetch("../api/functions/livros.php?acao=deletar", {
      method: "POST",
      body: dados,
    });
    const resultado = await resposta.json();
    if (resposta.ok) {
      window.location.reload();
    } else {
      console.error(resultado.mensagem);
    }
  });
});

btnEdit.forEach((e) => {
  e.addEventListener("submit", (el) => {
    el.preventDefault();
    const btn = el.currentTarget;
    const livro = {
      id: btn.querySelector('input[name="id"]').value,
      titulo: btn.querySelector('input[name="titulo"]').value,
      autor: btn.querySelector('input[name="autor"]').value,
      categoria: btn.querySelector('input[name="categoria"]').value,
    };
    overlay.style.display = "flex";
    formEdit.style.display = "flex";
    formEdit.querySelector('input[name="id"').value = livro["id"];
    formEdit.querySelector('input[name="titulo"').value = livro["titulo"];
    formEdit.querySelector('input[name="autor"').value = livro["autor"];
    formEdit.querySelector('input[name="categoria"').value = livro["categoria"];
  });
});

closeBtn.addEventListener("click", () => {
  console.log("teste");
  overlay.style.display = "none";
  formEdit.style.display = "none";
});
