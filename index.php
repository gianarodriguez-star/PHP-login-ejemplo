<?php
session_start();
require 'database.php';

if (isset($_SESSION['user_id'])) {
    $records = $conn->prepare("SELECT id, email, password FROM users WHERE id = :id");
    $records->bindParam(':id', $_SESSION['user_id']);
    $records->execute();
    $results = $records->fetch(PDO::FETCH_ASSOC);

    $user = null;

    if (count($results) > 0) {
        $user = $results;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bienvenido a este sitio web</title>
    <link rel="stylesheet" type="text/css" href="assets-css/style.css">
    <link href='http://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet' type='text/css'>
</head>
<body>
    <div class="header">
        <a href="/">App: NetFaceBloc</a>
    </div>

    <?php if(!empty($user)): ?>
        <br>Bienvenido <?= $user['email']; ?>
        <br /><br />¡Has iniciado sesión exitosamente!
        <a href="logout.php">Salir</a>
    <?php else: ?>
        <h1>Por favor inicie sesión o regístrese</h1>
        <a href="login.php">Iniciar sesión</a> o
        <a href="register.php">Registro</a>
    <?php endif; ?>
</body>
</html>