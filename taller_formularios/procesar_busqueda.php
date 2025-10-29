<?php
header('Content-Type: text/html; charset=UTF-8');

if (isset($_GET['termino_busqueda'])) {
    $termino = htmlspecialchars($_GET['termino_busqueda']);
} else {
    $termino = "Ningún término introducido";
}

echo "<h1>Resultado de la búsqueda</h1>";
echo "<p>Has buscado: <strong>$termino</strong></p>";
?>
