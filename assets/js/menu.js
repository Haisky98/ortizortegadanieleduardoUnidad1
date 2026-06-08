$(document).ready(function(){

    function cargarPagina(url) {
        $("#principal").fadeOut(400, function() {
            $(this).load(url, function() {
                $(this).fadeIn(400);
            });
        });
    }
    
    $(document).on('click', '#home, #bd_home, #mapa_home', function(){
        cargarPagina('system/home.php');
    });

    $(document).on('click', '#mapa_sitio', function(){
        cargarPagina('system/mapa_sitio.php');
    });

    $(document).on('click', '#perfil, #bd_perfil_usuario, #mapa_perfil_usuario', function(){
        cargarPagina('system/perfil.php');
    });

    $(document).on('click', '#btn_perfil_buzon', function(){
        cargarPagina('system/perfil.php');
    });

    $(document).on('click', '#registro, #btn_registro, #bd_registro_usuario', function(){
        cargarPagina('system/registro.php');
    });

    $(document).on('click', '#lista_usuarios, #mapa_lista_usuarios', function(){
        cargarPagina('system/lista_usuarios.php');
    });

    $(document).on('click', '#buzon, #mapa_buzon', function(){
        cargarPagina('system/buzon.php');
    });

    $(document).on('click', '#ayuda, #btn_ayuda, #mapa_ayuda', function(){
        cargarPagina('system/ayuda.php');
    });

    $(document).on('click', '#chat, #btn_chat, #mapa_chat', function(){
        cargarPagina('system/chat.php');
    });

    $(document).on('submit', '#form_busqueda', function(e){
        e.preventDefault();

        function escaparHtml(texto) {
            return $('<div>').text(texto).html();
        }

        $.post('actions/create_busqueda.php', $(this).serialize(), function(res){
            if (res.status !== 'success') {
                Swal.fire('Error', res.message, 'error');
                return;
            }

            let html = `
                <div class="container mt-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Resultados de búsqueda</h4>
                        </div>
                        <div class="card-body">
            `;

            if (!res.data.length) {
                html += '<div class="alert alert-warning mb-0">No se encontraron resultados.</div>';
            } else {
                html += '<div class="list-group">';

                res.data.forEach(function(item){
                    html += `
                        <button type="button" class="list-group-item list-group-item-action resultado-busqueda" data-url="${escaparHtml(item.url)}">
                            ${escaparHtml(item.nombre)}
                            <small class="d-block text-muted">${escaparHtml(item.descripcion || 'Abrir sección del sistema.')}</small>
                        </button>
                    `;
                });

                html += '</div>';
            }

            html += `
                        </div>
                    </div>
                </div>
            `;

            $('#principal').html(html);
        }, 'json').fail(function(){
            Swal.fire('Error', 'No se pudo realizar la búsqueda.', 'error');
        });
    });

    $(document).on('click', '.resultado-busqueda', function(){
        cargarPagina($(this).data('url'));
    });
});
