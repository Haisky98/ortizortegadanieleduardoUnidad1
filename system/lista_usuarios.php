<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item"><a id="bd_registro_usuario" href="javascript:;">Registrar Usuario</a></li>
    <li class="breadcrumb-item"><a id="bd_perfil_usuario" href="javascript:;">Perfil de Usuario</a></li>
    <li class="breadcrumb-item active" aria-current="page">Lista de Usuarios</li>
  </ol>
</nav>

<table id="tablaUsuarios" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Fecha de Registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="modal_editar_usuario" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="form_editar_usuario">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label>Nombre de Usuario</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Ingrese su nuevo Correo">
                    </div>
                    <div class="mb-3">
                        <label>Nueva Contraseña (Dejar vacío para no cambiarla)</label>
                        <input type="password" name="password" class="form-control" placeholder="Escriba su nueva Contraseña">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
$(document).ready(function() {
    $('#tablaUsuarios').DataTable({
        "ajax": "actions/read_usuarios.php",
        "columns": [
            { "data": "id_usuario" },
            { "data": "nombre" },
            { "data": "email" },
            { "data": "fecha_registro"},
            {
                "data": null,
                "render": function(data, type, row) {
                    return `
                        <button class="btn-modificar" data-id="${row.id_usuario}">Modificar</button>
                        <button class="btn-borrar" data-id="${row.id_usuario}">Borrar</button>
                    `;
                }
            }
        ]
    });

    $('#tablaUsuarios').on('click', '.btn-modificar', function() {
        let id = $(this).data('id');
        let table = $('#tablaUsuarios').DataTable();
        let rowData = table.row($(this).parents('tr')).data();
        
        $('#edit_id').val(rowData.id_usuario);
        $('#edit_username').val(rowData.nombre);
        $('input[name="email"]').val(rowData.email);
       
        let myModal = new bootstrap.Modal(document.getElementById('modal_editar_usuario'));
        myModal.show();
    });

    $('#tablaUsuarios').on('click', '.btn-borrar', function() {
    let id = $(this).data('id');
    
    Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, borrarlo'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('actions/delete_usuario.php', { id: id }, function(response) {
                    let res = JSON.parse(response);
                    if (res.status === 'success') {
                        $('#tablaUsuarios').DataTable().ajax.reload();
                        Swal.fire('¡Eliminado!', 'El usuario ha sido borrado.', 'success');
                    } else {
                        Swal.fire('Error', res.message || 'No se pudo borrar el usuario.', 'error');
                    }
                });
            }
        });
    });
 
    $('#form_editar_usuario').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Guardando...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.post('actions/update_usuario.php', $(this).serialize(), function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                $('#modal_editar_usuario').modal('hide');
                $('#tablaUsuarios').DataTable().ajax.reload();

                Swal.fire({
                icon: 'success',
                title: '¡Actualizado!',
                text: 'El usuario ha sido modificado exitosamente.',
                timer: 2000,
                showConfirmButton: false
            });

            } else {
                Swal.fire({
                icon: 'error',
                title: 'Error',
                text: res.message || 'No se pudo actualizar el usuario.'
            });
            }
        });
    });



   
});
</script>