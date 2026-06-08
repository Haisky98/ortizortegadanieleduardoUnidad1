<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Buzon de Contacto</li>
  </ol>
</nav>

<table id="tablaBuzon" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre Remitente</th>
            <th>Email Remitente</th>
            <th>Asunto</th>
            <th>Fecha Envio</th>
            <th>Acciones</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="modal_ver_mensaje" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Mensaje</h5>
            </div>
            <div class="modal-body">
                <p><strong>De:</strong> <span id="msj_nombre"></span> (<span id="msj_email"></span>)</p>
                <hr>
                <p><strong>Mensaje:</strong></p>
                <div id="msj_contenido" class="p-2 border bg-light"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {

    $('#tablaBuzon').DataTable({
        "ajax": "actions/read_buzon.php",
        "columns": [
            { "data": "id_mensaje" },
            { "data": "nombre_remitente" },
            { "data": "email_remitente" },
            { "data": "asunto"},
            { "data": "fecha_envio"},
            {
                "data": null,
                "render": function(data, type, row) {
                    return `
                        <button class="btn_ver_msj" data-id="${row.id_usuario}">Ver Mensaje</button>
                    `;
                }
            }
        ]
    });

    $('#tablaBuzon').on('click', '.btn_ver_msj', function() {
        let table = $('#tablaBuzon').DataTable();
        let rowData = table.row($(this).parents('tr')).data();

        $('#msj_nombre').text(rowData.nombre_remitente);
        $('#msj_email').text(rowData.email_remitente);
        $('#msj_contenido').text(rowData.mensaje); 

        let myModal = new bootstrap.Modal(document.getElementById('modal_ver_mensaje'));
        myModal.show();
    });

});
</script>