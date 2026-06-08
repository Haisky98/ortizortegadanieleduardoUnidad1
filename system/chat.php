<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    exit('<div class="alert alert-warning">Sesión expirada. Inicia sesión nuevamente.</div>');
}
?>

<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Chat</li>
  </ol>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Chat de soporte interno</h4>
        </div>
        <div class="card-body">
            <div id="chat_mensajes" class="border rounded bg-light p-3 mb-3" style="height: 360px; overflow-y: auto;">
                <div class="text-muted">Cargando mensajes...</div>
            </div>

            <form id="form_chat" class="d-flex gap-2">
                <input type="text" name="texto" id="chat_texto" class="form-control" placeholder="Escribe tu mensaje..." maxlength="1000" required>
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        </div>
    </div>
</div>

<script>
    if (window.chatInterval) {
        clearInterval(window.chatInterval);
    }

    function escaparHtml(texto) {
        return $('<div>').text(texto).html();
    }

    function cargarChat() {
        $.getJSON('actions/read_chat.php', function(res) {
            if (res.status !== 'success') {
                $('#chat_mensajes').html('<div class="alert alert-warning mb-0">' + escaparHtml(res.message) + '</div>');
                return;
            }

            if (!res.data.length) {
                $('#chat_mensajes').html('<div class="text-muted">Aún no hay mensajes.</div>');
                return;
            }

            let html = '';

            res.data.forEach(function(mensaje) {
                html += `
                    <div class="mb-3">
                        <div class="small text-muted">
                            <strong>${escaparHtml(mensaje.nombre)}</strong> · ${escaparHtml(mensaje.fecha)}
                        </div>
                        <div class="bg-white border rounded p-2">${escaparHtml(mensaje.texto)}</div>
                    </div>
                `;
            });

            const contenedor = $('#chat_mensajes');
            contenedor.html(html);
            contenedor.scrollTop(contenedor[0].scrollHeight);
        }).fail(function() {
            $('#chat_mensajes').html('<div class="alert alert-danger mb-0">No se pudieron cargar los mensajes.</div>');
        });
    }

    $('#form_chat').on('submit', function(e) {
        e.preventDefault();

        $.post('actions/send_chat.php', $(this).serialize(), function(res) {
            if (res.status === 'success') {
                $('#chat_texto').val('');
                cargarChat();
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json').fail(function() {
            Swal.fire('Error', 'No se pudo enviar el mensaje.', 'error');
        });
    });

    cargarChat();
    window.chatInterval = setInterval(cargarChat, 3000);
</script>
