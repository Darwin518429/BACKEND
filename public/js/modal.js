//HOLA ! MIRA 
const modal = document.getElementById("modal-crear");

document.getElementById("arxiuCrear").addEventListener("click", () => {
  modal.showModal();   // abre el modal
});


document.getElementById("btn-cancelar").addEventListener("click", () => {
  modal.close();       // lo cierra
});
