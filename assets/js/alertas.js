function mostrarAlerta(tipo, mensagem) {
    const alerta = document.createElement("div");
    alerta.classList.add("alert");

    if (tipo === "sucesso") alerta.classList.add("alert-success");
    else if (tipo === "erro") alerta.classList.add("alert-error");
    else alerta.classList.add("alert-info");

    alerta.textContent = mensagem;
    document.body.appendChild(alerta);

    setTimeout(() => alerta.remove(), 3500);
}