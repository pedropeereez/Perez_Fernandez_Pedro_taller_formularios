<?php

header('Content-Type: text/html; charset=UTF-8');


$nombre = isset($_POST['nombre_contacto']) ? htmlspecialchars($_POST['nombre_contacto']) : "Desconocido";
$email  = isset($_POST['email_contacto']) ? htmlspecialchars($_POST['email_contacto']) : "No especificado";
$mensaje = isset($_POST['mensaje_contacto']) ? htmlspecialchars($_POST['mensaje_contacto']) : "(Sin mensaje)";


echo "<h1>Mensaje recibido correctamente</h1>";
echo "<p>Gracias por tu mensaje, <strong>$nombre</strong> (<em>$email</em>).</p>";
echo "<p>Lo procesaremos pronto.</p>";
?>
