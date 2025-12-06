<?php
include 'db.php';

// Añadir columnas para soporte de imágenes
$cols = [
    'TIPO_MENSAJE' => "ENUM('texto', 'imagen') DEFAULT 'texto'",
    'URL_ARCHIVO' => "VARCHAR(255) DEFAULT NULL"
];

foreach ($cols as $col => $def) {
    try {
        $check = $conn->query("SHOW COLUMNS FROM MENSAJES LIKE '$col'");
        if ($check->num_rows == 0) {
            $sql = "ALTER TABLE MENSAJES ADD COLUMN $col $def";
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
echo "Esquema de MENSAJES actualizado.";
?>