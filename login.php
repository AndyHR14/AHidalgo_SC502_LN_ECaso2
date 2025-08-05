<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante - Login</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/script1.js"></script>
</head>
<body>
    <?php include("components/citas.php") ?>
    
    <main>
        <h2>Iniciar sesión</h2>
        
        <form id="login-form">
            <label>Correo:</label><br>
            <input type="email" name="correo" required><br><br>
            
            <label>Contraseña:</label><br>
            <input type="password" name="contrasena" required><br><br>
            
            <button type="submit">Entrar</button>
        </form>
        
        <div id="loginResult" style="margin-top: 15px; font-weight: bold;"></div>
    </main>
    
    <div id="footer-container"></div>
</body>
</html>