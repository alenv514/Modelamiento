<?php
include 'db.php';
$r = $conn->query('DESCRIBE MENSAJES');
while ($row = $r->fetch_assoc()) {
    print_r($row);
}
?>