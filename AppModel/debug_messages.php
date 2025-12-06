<?php
include 'db.php';

echo "<h2>Todos los Chats</h2>";
$sql = "SELECT * FROM CHATS ORDER BY ID_CHAT DESC LIMIT 5";
$res = $conn->query($sql);
if (!$res) {
        echo "Error en CHATS: " . $conn->error;
} else {
        echo "<table border='1'><tr><th>ID Chat</th><th>Producto</th><th>Comprador</th><th>Vendedor</th></tr>";
        while ($row = $res->fetch_assoc()) {
                echo "<tr>
                <td>{$row['ID_CHAT']}</td>
                <td>{$row['ID_PRODUCTO']}</td>
                <td>{$row['ID_COMPRADOR']}</td>
                <td>{$row['ID_VENDEDOR']}</td>
              </tr>";
        }
        echo "</table>";
}

echo "<h2>Últimos 10 Mensajes</h2>";
$sql = "SELECT m.ID_MSJ, m.ID_CHAT, m.ID_REMITENTE, m.MENSAJE, m.FECHA_ENVIO, m.LEIDO 
        FROM MENSAJES m 
        ORDER BY m.ID_MSJ DESC LIMIT 10";
$res = $conn->query($sql);
if (!$res) {
        echo "Error en MENSAJES: " . $conn->error;
} else {
        echo "<table border='1'><tr><th>ID MSJ</th><th>ID Chat</th><th>Remitente</th><th>Mensaje</th><th>Fecha</th><th>Leído</th></tr>";
        while ($row = $res->fetch_assoc()) {
                echo "<tr>
                <td>{$row['ID_MSJ']}</td>
                <td>{$row['ID_CHAT']}</td>
                <td>{$row['ID_REMITENTE']}</td>
                <td>{$row['MENSAJE']}</td>
                <td>{$row['FECHA_ENVIO']}</td>
                <td>{$row['LEIDO']}</td>
              </tr>";
        }
        echo "</table>";
}
?>