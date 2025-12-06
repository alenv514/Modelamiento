<?php
include 'db.php';

echo "<h2>Últimos 10 Productos</h2>";
$sql = "SELECT p.ID_PRO, p.NOM_PRO, p.ID_USUARIO, u.NIC_USU 
        FROM PRODUCTOS p 
        LEFT JOIN usuarios u ON p.ID_USUARIO = u.ID_USU 
        ORDER BY p.ID_PRO DESC LIMIT 10";
$res = $conn->query($sql);
if (!$res) {
    echo "Error SQL Productos: " . $conn->error;
} else {
    echo "<table border='1'><tr><th>ID Prod</th><th>Nombre</th><th>ID Dueño</th><th>Nick Dueño</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr><td>{$row['ID_PRO']}</td><td>{$row['NOM_PRO']}</td><td>{$row['ID_USUARIO']}</td><td>{$row['NIC_USU']}</td></tr>";
    }
    echo "</table>";
}

echo "<h2>Todos los Chats</h2>";
$sql = "SELECT c.ID_CHAT, c.ID_PRODUCTO, p.NOM_PRO, 
               c.ID_COMPRADOR, uc.NIC_USU as Comprador,
               c.ID_VENDEDOR, uv.NIC_USU as Vendedor
        FROM CHATS c
        LEFT JOIN PRODUCTOS p ON c.ID_PRODUCTO = p.ID_PRO
        LEFT JOIN usuarios uc ON c.ID_COMPRADOR = uc.ID_USU
        LEFT JOIN usuarios uv ON c.ID_VENDEDOR = uv.ID_USU
        ORDER BY c.ID_CHAT DESC";
$res = $conn->query($sql);
if (!$res) {
    echo "Error SQL Chats: " . $conn->error;
} else {
    echo "<table border='1'><tr><th>ID Chat</th><th>Producto</th><th>Comprador (ID)</th><th>Vendedor (ID)</th></tr>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['ID_CHAT']}</td>
                <td>{$row['NOM_PRO']} (ID: {$row['ID_PRODUCTO']})</td>
                <td>{$row['Comprador']} ({$row['ID_COMPRADOR']})</td>
                <td>{$row['Vendedor']} ({$row['ID_VENDEDOR']})</td>
            </tr>";
    }
    echo "</table>";
}
?>