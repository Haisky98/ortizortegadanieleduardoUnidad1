<?php
// 1. session_start() debe ir SIEMPRE en la línea 1, sin espacios antes
session_start();

// 2. Corregir la ruta del config.php (subiendo un nivel con ../)
include_once(__DIR__ . '/../config.php');

$mi_clave_sitio = $_ENV['clave_sitio'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($mi_clave_sitio); ?>"></script>
</head>
<body>

<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a id="bd_home" href="javascript:;">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Registro de Usuario</li>
  </ol>
</nav>

<div class="container-fluid p-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="card-title m-0">Registro de Nuevo Usuario</h2>
        </div>
        <div class="card-body">
            <form id="formRegistro">
                <input type="hidden" name="opcion" value="registro">
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="confirmar_password" class="form-label">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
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

                <button type="submit" class="btn btn-primary">Registrarse</button>
                <a href="index.php" class="btn btn-link">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('formRegistro').addEventListener('submit', function(e) {
    e.preventDefault();
  
    const pass = document.getElementById('password').value;
    const confirm = document.getElementById('confirmar_password').value;

    if (pass !== confirm) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Las contraseñas no coinciden' });
        return;
    }

    grecaptcha.ready(function() {
        // Ejecutar reCAPTCHA v3
        grecaptcha.execute('<?php echo htmlspecialchars($mi_clave_sitio); ?>', {action: 'registro'})
        .then(function(token) {
            // Asignar el token al input oculto
            document.getElementById('g-recaptcha-response').value = token;
            
            const formData = new FormData(document.getElementById('formRegistro'));
          
            fetch('../actions/create_usuario.php', { // Asegúrate que la ruta sea correcta
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
               if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: '¡Registro Exitoso!', text: 'El usuario ha sido creado correctamente.', timer: 2000 });
                    document.getElementById('formRegistro').reset();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Error del sistema', text: 'Error al procesar la petición.' });
            });
        });
    });
});
</script>
</body>
</html>