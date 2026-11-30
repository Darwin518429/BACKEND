const modal = document.getElementById("modal-crear");
const modal_carpeta = document.getElementById("modal-crear-carpeta")
document.getElementById("arxiuCrear").addEventListener("click", () => {
  modal.showModal();   // abre el modal
});




document.getElementById("btn-cancelar").addEventListener("click", () => {
  modal.close();       // lo cierra
});


document.getElementById("btn-carpeta").addEventListener("click", () => {
  modal_carpeta.showModal();   // abre el modal
});


document.getElementById("btn-cancelar-carpeta").addEventListener("click", () => {
  modal_carpeta.close();       // lo cierra
});