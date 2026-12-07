lucide.createIcons();
const html = document.documentElement;
const btnTheme = document.querySelector("#tema");
const btnSearch = document.querySelector("#buscar");
const formSearch = document.querySelector("#form_buscar");
const input = document.querySelector("#input_buscar");
const btnClose = document.querySelector("#fechar");
const btnLogout = document.querySelector("#logout");

btnSearch.addEventListener("click", () => toggleSearch(true));
btnClose.addEventListener("click", () => toggleSearch(false));

btnLogout.addEventListener("click", async () => {
  const resposta = await fetch("../api/functions/logout.php", {
    method: "POST",
  });

  const resultado = await resposta.json();

  if (resposta.ok) {
    window.location.reload();
    console.log(resultado.mensagem);
  } else {
    console.error(resultado.mensagem);
  }
});

btnTheme.addEventListener("click", async () => {
  const resposta = await fetch("../api/functions/cookies.php", {
    method: "POST",
    body: new URLSearchParams({
      tema: html.getAttribute("data-theme"),
    }),
  });

  const resultado = await resposta.json();

  if (resposta.ok) {
    console.log("Sucesso na requisição");
    html.setAttribute("data-theme", resultado.mensagem);
    toggleMode();
  } else {
    console.log("Erro na requisição");
  }
});

function toggleMode() {
  if (html.getAttribute("data-theme") === "escuro") {
    btnTheme.innerHTML = '<i data-lucide="moon" width="22" height="22"></i>';
  } else {
    btnTheme.innerHTML = '<i data-lucide="sun" width="22" height="22"></i>';
  }
  lucide.createIcons();
}

function toggleSearch(open) {
  if (open) {
    formSearch.setAttribute("data-open", "true");
    btnSearch.style.display = "none";
    input.focus();
  } else {
    formSearch.removeAttribute("data-open");
    btnSearch.style.display = "flex";
    input.value = "";
  }
}
