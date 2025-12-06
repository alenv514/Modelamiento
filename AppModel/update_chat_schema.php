<?php
include 'db.php';

// Añadir columnas para borrado lógico si no existen
$cols = ['visible_comprador', 'visible_vendedor'];
foreach ($cols as $col) {
    try {
        $check = $conn->query("SHOW COLUMNS FROM CHATS LIKE '$col'");
        if ($check->num_rows == 0) {
            $sql = "ALTER TABLE CHATS ADD COLUMN $col BOOLEAN DEFAULT TRUE";
            if ($conn->query($sql)) {
                echo "Columna $col añadida correctamente.<br>";
            } else {
                echo "Error añadiendo $col: " . $conn->error . "<br>";
            }
        } else {
            echo "Columna $col ya existe.<br>";
        }
    } catch (Exception $e) {
        echo "Excepción: " . $e->getMessage() . "<br>";
    }
}
echo "Esquema actualizado.";
?>