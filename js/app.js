// Frontend: validación del formulario, contador de caracteres
// y actualización automática de los comentarios.

const ID_FORM = "formComentario";
const ID_NOMBRE = "nombre";
const ID_COMENTARIO = "comentario";
const ID_CONTADOR = "contadorComentarios";
const ID_BADGE = "badgeComentarios";
const ID_LISTA = "listaComentarios";

const URL_LEER = "leer.php";
const INTERVALO_ACTUALIZACION = 10000; // cada 10 segundos

const MAX_NOMBRE = 50;
const MAX_COMENTARIO = 500;

let ultimoContenido = null; // evita repintar si no hay cambios

function escaparHTML(texto) {
    const div = document.createElement("div");
    div.textContent = texto;
    return div.innerHTML;
}

function mostrarError(mensaje) {
    let aviso = document.getElementById("avisoError");
    if (!aviso) {
        aviso = document.createElement("div");
        aviso.id = "avisoError";
        aviso.className = "alert alert-danger mt-3 mb-0";
        document.getElementById(ID_FORM).appendChild(aviso);
    }
    aviso.textContent = mensaje;
}

function limpiarError() {
    const aviso = document.getElementById("avisoError");
    if (aviso) aviso.remove();
}

function validar(nombre, comentario) {
    if (nombre.trim().length < 2) {
        return "El nombre debe tener al menos 2 caracteres.";
    }
    if (nombre.length > MAX_NOMBRE) {
        return "El nombre no puede pasar de " + MAX_NOMBRE + " caracteres.";
    }
    if (comentario.trim().length < 3) {
        return "El comentario debe tener al menos 3 caracteres.";
    }
    if (comentario.length > MAX_COMENTARIO) {
        return "El comentario no puede pasar de " + MAX_COMENTARIO + " caracteres.";
    }
    return null;
}

function actualizarContador(total) {
    const contador = document.getElementById(ID_CONTADOR);
    if (contador) {
        contador.textContent = total + (total === 1 ? " comentario" : " comentarios");
    }
    const badge = document.getElementById(ID_BADGE);
    if (badge) badge.textContent = total;
}

function pintarComentarios(comentarios) {
    const lista = document.getElementById(ID_LISTA);
    if (!lista) return;

    if (comentarios.length === 0) {
        lista.innerHTML = '<div class="alert alert-secondary">Aún no hay comentarios. ¡Sé el primero en opinar!</div>';
    } else {
        lista.innerHTML = comentarios.map(c => `
            <div class="comentario mb-4">
                <div class="autor">${escaparHTML(c.nombre)}<small class="text-muted ms-2">${escaparHTML(c.fecha)}</small></div>
                <div class="alert alert-success mb-0">${escaparHTML(c.comentario)}</div>
            </div>
        `).join("");
    }
    actualizarContador(comentarios.length);
}

async function cargarComentarios() {
    if (document.hidden) return; // no consulta si la pestaña no se está viendo
    try {
        // el parámetro "t" evita que el navegador use una copia guardada
        const respuesta = await fetch(URL_LEER + "?t=" + Date.now(), { cache: "no-store" });
        if (!respuesta.ok) throw new Error("HTTP " + respuesta.status);
        const texto = await respuesta.text();
        if (texto === ultimoContenido) return; // nada nuevo
        ultimoContenido = texto;
        pintarComentarios(JSON.parse(texto));
    } catch (error) {
        console.error("No se pudieron actualizar los comentarios:", error);
    }
}

// Valida antes de enviar. Si todo está bien, el formulario se envía normal
// (guardar.php) y la página se recarga mostrando el comentario nuevo.
function validarAntesDeEnviar(evento) {
    limpiarError();
    const nombre = document.getElementById(ID_NOMBRE).value;
    const comentario = document.getElementById(ID_COMENTARIO).value;

    const mensajeError = validar(nombre, comentario);
    if (mensajeError) {
        evento.preventDefault();
        mostrarError(mensajeError);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const formulario = document.getElementById(ID_FORM);
    if (formulario) formulario.addEventListener("submit", validarAntesDeEnviar);

    const comentario = document.getElementById(ID_COMENTARIO);
    if (comentario) {
        comentario.setAttribute("maxlength", MAX_COMENTARIO);
        comentario.addEventListener("input", function () {
            const restantes = MAX_COMENTARIO - comentario.value.length;
            let ayuda = document.getElementById("ayudaCaracteres");
            if (!ayuda) {
                ayuda = document.createElement("small");
                ayuda.id = "ayudaCaracteres";
                ayuda.className = "text-muted";
                comentario.insertAdjacentElement("afterend", ayuda);
            }
            ayuda.textContent = restantes + " caracteres restantes";
        });
    }

    // Actualización automática: los comentarios de otras personas aparecen solos
    cargarComentarios();
    setInterval(cargarComentarios, INTERVALO_ACTUALIZACION);
});