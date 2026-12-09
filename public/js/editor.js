const EDITOR = document.getElementById("editor");
const FORM  = document.getElementById("form-doc");
const HIDDEN = document.getElementById("textEdit");


FORM.addEventListener("submit", () => {
   // JS QUE S0ENCARREGA D'ENVIAR LES DADES DEL INPUT OCULT(textEdit)
HIDDEN.value = EDITOR.innerHTML;


});

// Botons de la barra: negreta, cursiva, subratllat...
document.querySelectorAll("[data-cmd]").forEach(btn => {
    btn.addEventListener("mousedown", e => {
        e.preventDefault();                  // no perdre el text seleccionat
        document.execCommand(btn.dataset.cmd);
    });
});

// En enganxar: només text, sense el format de l'origen
EDITOR.addEventListener("paste", e => {
    e.preventDefault();
    const text = e.clipboardData.getData("text/plain");
    document.execCommand("insertText", false, text);
});