<?php
include 'db.php';
$r = $conn->query('DESCRIBE CHATS');
while ($row = $r->fetch_assoc()) {
    print_r($row);
}
?>