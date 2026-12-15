// HAMBURGUESA nomes movil 

const btnHamburguesa = document.getElementById('btnHamburguesa');
const menuMovil = document.getElementById('menuMovil');

if (btnHamburguesa && menuMovil) {
  btnHamburguesa.addEventListener('click', () => {
    const abierto = menuMovil.classList.toggle('abierto');
    btnHamburguesa.setAttribute('aria-expanded', String(abierto));
  });

  // Si se ensancha la ventana a escritorio, reseteamos el estado
  window.matchMedia('(min-width: 640px)').addEventListener('change', (e) => {
    if (e.matches) {
      menuMovil.classList.remove('abierto');
      btnHamburguesa.setAttribute('aria-expanded', 'false');
    }
  });
}


// DESPLEGABLES: MANTENIR ELS ESTATS 
document.querySelectorAll('.desplegable').forEach((d) => {
  const boton = d.querySelector('button');
  const set = (abierto) => boton.setAttribute('aria-expanded', String(abierto));

  d.addEventListener('focusin', () => set(true));
  d.addEventListener('mouseenter', () => set(true));
  d.addEventListener('focusout', (e) => {
    if (!d.contains(e.relatedTarget)) set(false);
  });
  d.addEventListener('mouseleave', () => set(false));
});


// ESCAPE: cierra desplegables y, si está abierta, la hamburguesa
document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;

  document.querySelectorAll('.desplegable button[aria-expanded="true"]').forEach((b) => {
    b.setAttribute('aria-expanded', 'false');
    b.blur(); // quita el foco, y con él se cierra el menú (:focus-within)
  });

  if (menuMovil && menuMovil.classList.contains('abierto')) {
    menuMovil.classList.remove('abierto');
    btnHamburguesa.setAttribute('aria-expanded', 'false');
    btnHamburguesa.focus();
  }
});