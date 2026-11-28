// Integrante 2: validación y contador (frontend)

// Ids acordados con el Integrante 1 (cámbialos si son distintos)
const ID_FORM = "formComentario";
const ID_NOMBRE = "nombre";
const ID_COMENTARIO = "comentario";
const ID_CONTADOR = "contadorComentarios";
const ID_LISTA = "listaComentarios";

// Archivos PHP acordados con los Integrantes 3 y 4
const URL_GUARDAR = "guardar.php";
const URL_LEER = "leer.php";

const MAX_NOMBRE = 50;
const MAX_COMENTARIO = 500;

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
        aviso.className = "alert alert-danger mt-2";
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
}

function pintarComentarios(comentarios) {
    const lista = document.getElementById(ID_LISTA);
    if (!lista) return;
    lista.innerHTML = comentarios.map(c => `
        <div class="mb-3">
            <div>${escaparHTML(c.nombre)}</div>
            <div class="p-3 rounded" style="background:#dff0d8;color:#3c763d;">${escaparHTML(c.comentario)}</div>
        </div>
    `).join("");
    actualizarContador(comentarios.length);
}

async function cargarComentarios() {
    try {
        const respuesta = await fetch(URL_LEER);
        if (!respuesta.ok) throw new Error("HTTP " + respuesta.status);
        const comentarios = await respuesta.json();
        pintarComentarios(comentarios);
    } catch (error) {
        console.error("No se pudieron cargar los comentarios:", error);
    }
}

async function enviarComentario(evento) {
    evento.preventDefault();
    limpiarError();

    const inputNombre = document.getElementById(ID_NOMBRE);
    const inputComentario = document.getElementById(ID_COMENTARIO);

    const mensajeError = validar(inputNombre.value, inputComentario.value);
    if (mensajeError) {
        mostrarError(mensajeError);
        return;
    }

    const datos = new FormData();
    datos.append("nombre", inputNombre.value.trim());
    datos.append("comentario", inputComentario.value.trim());

    try {
        const respuesta = await fetch(URL_GUARDAR, { method: "POST", body: datos });
        if (!respuesta.ok) throw new Error("HTTP " + respuesta.status);
        inputNombre.value = "";
        inputComentario.value = "";
        await cargarComentarios();
    } catch (error) {
        mostrarError("No se pudo enviar el comentario. Intenta de nuevo.");
        console.error(error);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const formulario = document.getElementById(ID_FORM);
    if (formulario) formulario.addEventListener("submit", enviarComentario);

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

    cargarComentarios();
});