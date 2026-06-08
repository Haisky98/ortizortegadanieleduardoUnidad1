<?php
session_start();
include_once('config.php');
$mi_clave_sitio = $_ENV['clave_sitio'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($mi_clave_sitio); ?>"></script>
    <title>Registro de Usuario</title>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow" style="width: 100%; max-width: 450px;">
        <div class="card-header bg-success text-white text-center"><h3>Crear Cuenta</h3></div>
        <div class="card-body">
            <form id="formRegistro">
                <div class="mb-3">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Pregunta de Seguridad</label>
                    <select name="pregunta" class="form-select" required>
                        <option value="mascota">¿Nombre de tu primera mascota?</option>
                        <option value="escuela">¿Nombre de tu primera escuela?</option>
                        <option value="color">¿Cuál es tu color favorito?</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Respuesta</label>
                    <input type="text" name="respuesta" class="form-control" required>
                </div>
                
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

                <button type="submit" class="btn btn-success w-100">Registrarse</button>
            </form>
            <div class="mt-3 text-center">
                <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#formRegistro').on('submit', function(e) {
    e.preventDefault();

    if ($('#password').val() !== $('#confirm_password').val()) {
        Swal.fire('Error', 'Las contraseñas no coinciden', 'error');
        return;
    }

    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo htmlspecialchars($mi_clave_sitio); ?>', {action: 'registro'})
        .then(function(token) {
         
            $('#g-recaptcha-response').val(token);
        
            $.post('actions/create_usuario.php', $('#formRegistro').serialize(), function(res) {
                if (res.status === 'success') {
                    Swal.fire('¡Éxito!', 'Cuenta creada correctamente', 'success')
                    .then(() => window.location.href = 'login.php');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }, 'json');
        });
    });
});
</script>
</body>
</html>