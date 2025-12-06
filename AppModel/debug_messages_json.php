<?php
include 'db.php';
header('Content-Type: application/json');

$data = [];

$sql = "SELECT * FROM CHATS ORDER BY ID_CHAT DESC LIMIT 5";
$res = $conn->query($sql);
$chats = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $chats[] = $row;
    }
}
$data['chats'] = $chats;

$sql = "SELECT m.ID_MSJ, m.ID_CHAT, m.ID_REMITENTE, m.MENSAJE, m.FECHA_ENVIO, m.LEIDO 
        FROM MENSAJES m 
        ORDER BY m.ID_MSJ DESC LIMIT 10";
$res = $conn->query($sql);
$mensajes = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $mensajes[] = $row;
    }
}
$data['mensajes'] = $mensajes;

echo json_encode($data, JSON_PRETTY_PRINT);
?>