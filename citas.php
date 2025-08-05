<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Citas Médicas</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/script1.js"></script>
</head>

<body>
    <?php include("components/citas.php") ?>
    <h2>Gestión de Citas Médicas</h2>

    <form id="citasForm">
        <input type="hidden" name="id" id="id">
        <input type="text" name="nombre_paciente" id="nombre_paciente" placeholder="Nombre del paciente" required>
        <input type="date" name="fecha" id="fecha" placeholder="fecha" required>
        <input type="time" name="hora" id="hora" placeholder="hora" required>
        
        <label for="estado">Estado de la Cita:</label><br>
        <select id="estado" name="estado">
            <option value="pendiente">Pendiente</option>
            <option value="confirmada">Confirmada</option>
            <option value="cancelada">Cancelada</option>
        </select><br><br>
        
        <input type="text" name="nombre_usuario" id="nombre_usuario" placeholder="Nombre de usuario" required>
        <button type="submit">Guardar</button>
        <button type="button" id="cancelEdit" style="display:none;">Cancelar</button>
    </form>

    <div id="citasResult"></div>

    <h3>Lista de Citas</h3>
    <table border="1" cellpadding="5" cellspacing="0" id="citasTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Paciente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="7"></td></tr>
        </tbody>
    </table>

</body>
</html>
