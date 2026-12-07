const formRegister = document.querySelector("#form_cadastro");
const mensagem = document.querySelector("#resposta");

formRegister.addEventListener("submit", async (e) => {
  e.preventDefault();
  const resposta = await fetch("../api/functions/register.php", {
    method: "POST",
    body: new FormData(e.target),
  });
  const resultado = await resposta.json();
  mensagem.style.display = "block";
  mensagem.innerText = resultado.mensagem;
});
