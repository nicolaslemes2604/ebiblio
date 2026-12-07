const formLogin = document.querySelector("#form-login");
const mensagem = document.querySelector("#resposta");

formLogin.addEventListener("submit", async (e) => {
  e.preventDefault();

  const dados = new FormData(formLogin);
  const resposta = await fetch("../api/functions/login.php", {
    method: "POST",
    body: dados,
  });
  const resultado = await resposta.json();
  if (resultado) {
    mensagem.style.display = "block";
    mensagem.innerText = resultado.mensagem;
  }
  if (resposta.ok) {
    window.location.href = "index.php";
  } else {
    console.error("Erro na requisição");
  }
});
