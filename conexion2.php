<?php
    $host = 'localhost'; // o la IP de tu servidor
    $dbname = 'datosusuario'; // Reemplaza con el nombre de tu base de datos
    $username = 'melissa'; // o tu nombre de usuario
    $password = 'melissa25'; // Reemplaza con tu contraseña

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Conexión exitosa!";
    } catch(PDOException $e) {
        echo "Conexión fallida: " . $e->getMessage();
    }

    
    $sql = "SELECT ID, Nombre, Numero telefonico, Correo FROM informacion WHERE id = 1";
    $preparar = $conn->prepare($sql);

    if (!$preparar) {
        die ("La sentencia no se ejecuto: ". $conn->error);
    }

    while ($row = $result->fetch_assoc()) {
    echo "<br> <p> ID: " . $row["ID"] . " - Nombre: " . $row["Nombre"] . " Numero telefonico: ". $row["Numero telefonico"]. " Correo: " .$row["Correo"]. "</p>";
}

    echo "Despues de la consulta";
    ?>