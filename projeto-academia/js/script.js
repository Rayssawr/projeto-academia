const formCad = document.getElementById("form-cadastro");
if (formCad) {
    formCad.addEventListener("submit", function (e) {
        const nome = document.getElementById("nome").value.trim();
        const tel = document.getElementById("telefone").value.trim();
        const plano = document.getElementById("plano").value;
        const obj = document.getElementById("objetivo").value.trim();
        const erro = document.getElementById("erro-js");

        if (!nome || !tel || !plano || !obj) {
            e.preventDefault();
            erro.textContent = "Preencha todos os campos.";
        }
    });
}

document.querySelectorAll(".btn-excluir").forEach(function (link) {
    link.addEventListener("click", function (e) {
        if (!confirm("Deseja excluir este aluno?")) {
            e.preventDefault();
        }
    });
});

const filtro = document.getElementById("filtro-aluno");
if (filtro) {
    filtro.addEventListener("keyup", function () {
        const termo = filtro.value.toLowerCase();
        document.querySelectorAll("#tabela-alunos tbody tr").forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(termo) ? "" : "none";
        });
    });
}

const btnTema = document.getElementById("btn-tema");
if (btnTema) {
    btnTema.addEventListener("click", function () {
        document.body.classList.toggle("modo-dark");
    });

const btnTema = document.getElementById("btn-tema");

if (btnTema) {
    btnTema.addEventListener("click", function () {
        document.body.classList.toggle("modo-claro");

        if (document.body.classList.contains("modo-claro")) {
            btnTema.textContent = "Modo Escuro";
        } else {
            btnTema.textContent = "Modo Claro";
        }
    });
}

}