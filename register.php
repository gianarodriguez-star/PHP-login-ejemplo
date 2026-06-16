<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: /');
}

require 'database.php';

$message = '';

if (!empty($_POST['email']) && !empty($_POST['password'])) {
    
    // 1. Primero verificamos si el correo ya existe en la base de datos
    $check_email = 'SELECT id FROM users WHERE email = :email';
    $check_stmt = $conn->prepare($check_email);
    $check_stmt->bindParam(':email', $_POST['email']);
    $check_stmt->execute();

    // rowCount() nos dice cuántas filas coincidieron con la consulta
    if ($check_stmt->rowCount() > 0) {
        // Si es mayor a 0, el correo ya está registrado
        $message = 'El usuario ya existe en la base de datos. Por favor, cree el usuario con otras credenciales.';
    } else {
        // 2. Si no existe, procedemos a insertar el nuevo usuario
        $sql = "INSERT INTO users (email, password) VALUES (:email, :password)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':password', password_hash($_POST['password'], PASSWORD_BCRYPT));

        if ($stmt->execute()) {
            $message = 'Nuevo usuario creado con éxito';
        } else {
            $message = 'Disculpe, debe de haber ocurrido un problema al crear la cuenta';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Regístrese a continuación</title>
    <link rel="stylesheet" type="text/css" href="assets-css/style.css">
    <link href="http://fonts.googleapis.com/css?family=Comfortaa" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="header">
        <a href="/">App: NetFaceBloc</a>
    </div>

    <?php if(!empty($message)): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <h1>Registro</h1>
    <span>o <a href="login.php">Iniciar sesión</a></span>

    <form action="register.php" method="POST">
        <input type="text" placeholder="Ingrese su email" name="email" required>
        <input type="password" placeholder="Ingrese password" name="password" required>
        <input type="password" placeholder="Confirme password" name="confirm_password" required>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>