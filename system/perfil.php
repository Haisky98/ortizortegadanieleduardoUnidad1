<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../class/class_usuarios_dal.php');

if (!isset($_SESSION['id_usuario'])) {
    exit('<div class="alert alert-warning">Sesión expirada. Inicia sesión nuevamente.</div>');
}

$dal = new class_usuarios_dal();
$dal->ensure_foto_perfil_column();
$usuario = $dal->read_usuario($_SESSION['id_usuario']);

if (!$usuario) {
    exit('<div class="alert alert-danger">No se pudo cargar la información del usuario.</div>');
}

$_SESSION['nombre'] = $usuario['nombre'];
$_SESSION['email'] = $usuario['email'];
$_SESSION['foto_perfil'] = $usuario['foto_perfil'] ?? null;

$foto_perfil = !empty($usuario['foto_perfil'])
    ? $usuario['foto_perfil']
    : 'https://ui-avatars.com/api/?name=' . urlencode($usuario['nombre']) . '&background=0d6efd&color=fff&size=160';

$captcha_numero_1 = rand(1, 9);
$captcha_numero_2 = rand(1, 9);
$_SESSION['captcha_resultado'] = $captcha_numero_1 + $captcha_numero_2;
?>

<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Perfil de usuario</li>
  </ol>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Mi Perfil</div>
                <div class="card-body">
                    <form id="form_perfil" enctype="multipart/form-data">
                        <div class="text-center mb-3">
                            <img src="<?php echo htmlspecialchars($foto_perfil); ?>" id="preview_foto" class="rounded-circle object-fit-cover border" width="120" height="120" alt="Foto de perfil">
                            <input type="file" name="foto" class="form-control mt-3" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Formatos permitidos: JPG, PNG o WEBP. Máximo 2 MB.</small>
                        </div>
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control mb-2" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control mb-3" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                        <hr>
                        <h6 class="text-muted">Cambiar contraseña</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Nueva Contraseña</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Vacío para no cambiar">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirmar Nueva Contraseña</label>
                                <input type="password" id="confirm_password" class="form-control" placeholder="Repetir nueva contraseña">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Datos</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="list-group">
                <button class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#modalBuzon">📧 Contacto / Buzón</button>
                <button id="btn_ayuda" type="button" class="list-group-item list-group-item-action">❓ Ayuda</button>
                <button id="btn_chat" type="button" class="list-group-item list-group-item-action">💬 Chat en vivo</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="modalBuzon" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form_buzon">
                <div class="modal-header"><h5 class="modal-title">Nuevo Mensaje</h5></div>
                <div class="modal-body">
                    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    <input type="text" name="asunto" class="form-control mb-2" placeholder="Asunto" required>
                    <textarea name="mensaje" class="form-control mb-2" placeholder="Mensaje" required></textarea>
                    <label class="form-label">¿Cuánto es <?php echo $captcha_numero_1; ?> + <?php echo $captcha_numero_2; ?>?</label>
                    <input type="number" name="captcha" class="form-control" placeholder="Resultado" required>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-success">Enviar</button></div>
            </form>
        </div>
    </div>
</div>



<script>
    $('#form_perfil input[name="foto"]').on('change', function() {
        const archivo = this.files && this.files[0];
        if (!archivo) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => $('#preview_foto').attr('src', e.target.result);
        reader.readAsDataURL(archivo);
    });

    $('#form_perfil').on('submit', function(e) {
        e.preventDefault();

        const pass = $('#password').val();
        const confirm = $('#confirm_password').val();

        if (pass !== '' && pass !== confirm) {
            Swal.fire('Error', 'Las nuevas contraseñas no coinciden', 'error');
            return;
        }    

        $.ajax({
            url: 'actions/update_perfil.php',
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    if (res.foto_perfil) {
                        $('#preview_foto').attr('src', res.foto_perfil + '?t=' + Date.now());
                    }
                    $('#password, #confirm_password').val('');
                    Swal.fire('Éxito', res.message, 'success');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            },

            error: function() {
                Swal.fire('Error', 'No se pudo actualizar el perfil.', 'error');
            }
        });
    });


    $('#form_buzon').on('submit', function(e) {
        e.preventDefault();

        $.post('actions/create_buzon.php', $(this).serialize(), function(data) {
            if (data.status === 'success') {
                Swal.fire('Éxito', data.message, 'success').then(() => {
                    $('#perfil').trigger('click');
                });
                $('#modalBuzon').modal('hide');
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }, 'json').fail(function() {
            Swal.fire('Error', 'No se pudo enviar el mensaje.', 'error');
        });
    });
</script> 

