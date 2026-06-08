<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Iniciar Sesión</title>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow" style="width: 100%; max-width: 400px;">
        <div class="card-header bg-primary text-white text-center">
            <h3>Iniciar Sesión</h3>
        </div>
        <div class="card-body">
            <form id="formLogin">
                <div class="mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>
            <div class="mt-3 text-center">
                <a href="crear_cuenta.php">¿No tienes cuenta? Regístrate</a>
                <br>
                <a href="recuperar_password.php">Se te olvido tu contraseña?</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#formLogin').on('submit', function(e) {
    e.preventDefault();
    $.post('actions/login_usuario.php', $(this).serialize(), function(response) {
        let res = response;
        if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Bienvenido',
                text: 'Redirigiendo...',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'index.php';
            });
        } else {
            Swal.fire('Error', res.message, 'error');
        }
    }, 'json');
});
</script>
</body>
</html>