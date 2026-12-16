/* global $ */
// ============================================================
// GESTIONAR USUARIS amb AJAX (jQuery: $.ajax)
// 1. Demana els usuaris a l'API i omple la taula
// 2. Esborra un usuari sense recarregar la pàgina
// Necessita jQuery carregat ABANS d'aquest arxiu (mira la vista)
// ============================================================

const API = '/Practicas/Backend/pt04_Darwin_Biag/app/controller/api/';
const URL_LLISTAR  = API + 'Llistausers.php';      // ← el nom del teu arxiu
const URL_ESBORRAR = API + 'esborrarUsuari.php';


// ── Missatge de dalt (verd = bé, vermell = error) ──
function mostrarMissatge(text, esError) {
  $('#missatgeAdmin')
    .text(text)
    .removeClass('hidden bg-green-100 text-green-800 bg-red-100 text-red-800')
    .addClass(esError ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800');
}

// ── Una fila amb un sol missatge (buit, error...) ──
function filaMissatge(text) {
  const td = $('<td>', { colspan: 4, class: 'rounded-[12px] bg-white px-4 py-6 text-center opacity-70' }).text(text);
  $('#taulaUsuaris').empty().append($('<tr>').append(td));
}

// ── Crear la fila d'un usuari ──
// .text() (i no .html()) per a les dades: si algú té "<script>" al nom, no s'executa
function crearFila(u) {
  const esAdmin = Number(u.admin) === 1;
  const nomComplet = u.nom + ' ' + (u.cognom || '');

  // 1. Usuari: inicial + nom
  const inicial = $('<span>', {
    class: 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[var(--color-deep-mocha)] font-bold text-[var(--color-parchment)]'
  }).text((u.nom || '?').charAt(0).toUpperCase());
  const nom = $('<span>', { class: 'font-medium' }).text(nomComplet);
  const tdNom = $('<td>', { class: 'rounded-l-[12px] px-4 py-3' })
    .append($('<div>', { class: 'flex items-center gap-3' }).append(inicial, nom));

  // 2. Email
  const tdEmail = $('<td>', { class: 'px-4 py-3 text-sm opacity-80' }).text(u.email);

  // 3. Rol (etiqueta)
  const etiqueta = $('<span>', {
    class: esAdmin
      ? 'rounded-full bg-[var(--color-deep-mocha)] px-3 py-1 text-xs font-semibold text-[var(--color-parchment)]'
      : 'rounded-full bg-[var(--color-bone)] px-3 py-1 text-xs font-semibold'
  }).text(esAdmin ? 'Admin' : 'Usuari');
  const tdRol = $('<td>', { class: 'px-4 py-3' }).append(etiqueta);

  // 4. Botó Esborrar (guardem l'id a data-id)
  const boto = $('<button>', {
    type: 'button',
    class: 'btn-esborrar cursor-pointer rounded-full border border-red-300 px-4 py-1.5 text-sm text-red-700 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40',
    'data-id': u.id_usuari,
    'aria-label': 'Esborrar ' + nomComplet
  }).text('Esborrar');
  const tdAccio = $('<td>', { class: 'rounded-r-[12px] px-4 py-3 text-right' }).append(boto);

  return $('<tr>', { class: 'bg-white' }).append(tdNom, tdEmail, tdRol, tdAccio);
}

// ── 1. CARREGAR I PINTAR (AJAX GET) ──
function carregar() {
  $.ajax({
    url: URL_LLISTAR,
    method: 'GET',
    dataType: 'json',               // la resposta és JSON → jQuery ja la converteix en objecte

    success: function (dades) {     // ha anat bé
      if (!dades.ok) {
        filaMissatge(dades.error);
        return;
      }
      if (dades.usuaris.length === 0) {
        filaMissatge('No hi ha usuaris.');
      } else {
        $('#taulaUsuaris').empty();
        dades.usuaris.forEach(function (u) {
          $('#taulaUsuaris').append(crearFila(u));
        });
      }
      $('#totalUsuaris').text(dades.usuaris.length + ' usuaris');
    },

    error: function (xhr) {         // error del servidor (403, 500...)
      const msg = xhr.responseJSON && xhr.responseJSON.error;
      filaMissatge(msg || "No s'han pogut carregar els usuaris.");
    }
  });
}

// ── 2. ESBORRAR (AJAX POST) ──
// Un sol "click" per a tots els botons, encara que es creïn després (delegació)
$('#taulaUsuaris').on('click', '.btn-esborrar', function () {
  const boto = $(this);
  const fila = boto.closest('tr');
  const id = boto.data('id');

  if (!confirm("Segur que vols esborrar aquest usuari? També s'esborraran els seus documents.")) return;

  boto.prop('disabled', true);      // evita doble clic mentre s'esborra

  $.ajax({
    url: URL_ESBORRAR,
    method: 'POST',
    data: { id: id },               // s'envia com $_POST['id']
    dataType: 'json',

    success: function (dades) {
      if (dades.ok) {
        fila.remove();              // només treu aquesta fila
        $('#totalUsuaris').text($('#taulaUsuaris tr').length + ' usuaris');
        mostrarMissatge('Usuari esborrat correctament.', false);
      } else {
        boto.prop('disabled', false);
        mostrarMissatge(dades.error, true);
      }
    },

    error: function (xhr) {         // 400, 403, 500... (el PHP envia {"ok":false,"error":...})
      boto.prop('disabled', false);
      const msg = xhr.responseJSON && xhr.responseJSON.error;
      mostrarMissatge(msg || "No s'ha pogut esborrar l'usuari.", true);
    }
  });
});

// Quan la pàgina està llesta → carregar els usuaris
$(carregar);