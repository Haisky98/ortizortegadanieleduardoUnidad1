<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Recuperar Acceso</title>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 450px; border-radius: 15px;">
        <div class="card-header bg-primary text-white text-center py-4" style="border-radius: 15px 15px 0 0;">
            <i class="bi bi-shield-lock display-6"></i>
            <h4 class="mb-0 mt-2">Recuperar Contraseña</h4>
        </div>
        <div class="card-body p-4">
            <form id="formRecuperar" novalidate>
                
                <div id="paso1">
                    <p class="text-muted text-center">Ingresa tu correo para verificar tu cuenta.</p>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control" placeholder="usuario@ejemplo.com" required>
                    </div>
                    <button type="button" class="btn btn-primary w-100 fw-bold" onclick="buscarPregunta()">
                        Verificar Cuenta <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
                
                <div id="paso2" style="display:none;">
                    <p class="fw-bold mb-2 text-center" id="labelPregunta"></p>
                    <input type="hidden" name="email_confirmado" id="email_confirmado">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-question-circle"></i></span>
                        <input type="text" name="respuesta" id="respuesta" class="form-control" placeholder="Tu respuesta secreta" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Validar Respuesta</button>
                </div>

                <div id="paso3" style="display:none;">
                    <p class="text-muted text-center">Escribe tu nueva contraseña.</p>
                    <div class="mb-3">
                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Nueva contraseña" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirmar contraseña" required>
                    </div>
                    <button type="button" class="btn btn-primary w-100 fw-bold" onclick="finalizarCambio()">
                        Guardar Contraseña
                    </button>
                </div>
            </form>
            <div class="mt-4 text-center">
                <a href="login.php" class="text-decoration-none text-muted small">Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function buscarPregunta() {
        let email = $('#email').val();
        if(!email) return Swal.fire('Error', 'Ingresa un correo', 'warning');
        
        $.post('actions/verificar_email.php', {email: email}, function(res) {
            if(res.status === 'success') {
                $('#paso1').fadeOut(300, () => {
                    $('#labelPregunta').text(res.pregunta);
                    $('#email_confirmado').val(email);
                    $('#paso2').fadeIn(300);
                });
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json');
    }

    $('#formRecuperar').on('submit', function(e) {
        e.preventDefault();
        $.post('actions/validar_recuperacion.php', $(this).serialize(), function(res) {
            if(res.status === 'success') {
                $('#paso2').fadeOut(300, () => $('#paso3').fadeIn(300));
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json');
    });

    function finalizarCambio() {
        let pass = $('#new_password').val();
        let confirm = $('#confirm_password').val();
        
        if(!pass || !confirm) return Swal.fire('Error', 'Completa ambos campos', 'warning');
        if(pass !== confirm) return Swal.fire('Error', 'Las contraseñas no coinciden', 'error');

        $.post('actions/guardar_nueva_password.php', {
            email: $('#email_confirmado').val(),
            password: pass
        }, function(res) {
            if(res.status === 'success') {
                Swal.fire('Éxito', 'Contraseña actualizada', 'success')
                .then(() => window.location.href = 'login.php');
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json');
    }
</script>
</body>
</html>