<?php
include 'db.php';
header('Content-Type: application/json');

$data = [];

// Último Producto
$sql = "SELECT p.ID_PRO, p.NOM_PRO, p.ID_USUARIO, u.NIC_USU 
        FROM PRODUCTOS p 
        LEFT JOIN usuarios u ON p.ID_USUARIO = u.ID_USU 
        ORDER BY p.ID_PRO DESC LIMIT 1";
$res = $conn->query($sql);
$productos = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }
}
$data['ultimo_producto'] = $productos;

// Último Chat
$sql = "SELECT c.ID_CHAT, c.ID_PRODUCTO, p.NOM_PRO, 
               c.ID_COMPRADOR, uc.NIC_USU as Comprador,
               c.ID_VENDEDOR, uv.NIC_USU as Vendedor
        FROM CHATS c
        LEFT JOIN PRODUCTOS p ON c.ID_PRODUCTO = p.ID_PRO
        LEFT JOIN usuarios uc ON c.ID_COMPRADOR = uc.ID_USU
        LEFT JOIN usuarios uv ON c.ID_VENDEDOR = uv.ID_USU
        ORDER BY c.ID_CHAT DESC LIMIT 1";
$res = $conn->query($sql);
$chats = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $chats[] = $row;
    }
}
$data['ultimo_chat'] = $chats;

echo json_encode($data, JSON_PRETTY_PRINT);
?>