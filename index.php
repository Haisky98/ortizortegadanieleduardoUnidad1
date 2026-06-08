<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include('template/head.php');
?>

<body>
    <div class="wrapper d-flex flex-column flex-row-fluid">
        <?php include('template/navbar.php'); ?>

        <div class="d-flex flex-column flex-root">
            <div class="page d-flex flex-row flex-column-fluid">

                <?php include('template/menu.php'); ?>

                <div class="content d-flex flex-column flex-column-fluid" id="principal">
                    <?php include('system/home.php'); ?>
                </div>
            </div>
        </div>
    </div>
</body>
<?php include("template/footer.php"); ?>
