<?php
session_start();
$loginIn = $_SESSION["email"] ?? '' != '' ? true : false;
?>

<header>
    <h1>Citas Clinica</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="citas.php">Citas</a>
        <?php if (!$loginIn) { ?><a href="login.php">Login</a> <?php  } ?>
        <?php if ($loginIn) { ?><a href="logout.php">Salir</a> <?php  } ?>
    </nav>
</header>