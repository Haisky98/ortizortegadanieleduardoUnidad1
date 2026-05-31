$(document).ready(function(){

    function cargarPagina(url) {
        $("#principal").fadeOut(400, function() {
            $(this).load(url, function() {
                $(this).fadeIn(400);
            });
        });
    }
    
    $(document).on('click', '#home', function(){
        cargarPagina('system/home.php');
    });

    $(document).on('click', '#registro, #btn_registro', function(){
        cargarPagina('system/registro.php');
    });
});