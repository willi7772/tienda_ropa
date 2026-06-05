<?php
session_start();


if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'empleado') {
    header('Location: ../index.php');
    exit();
}

include '../templates/header.php';
?>


<h1>Interfaz de vendedor</h1>
<h3 class="mt-3">Bienvenido al Sistema, <strong><?php echo $_SESSION['nombre']; ?></strong>.</h3>

<?php
include '../templates/footer.php';
?>