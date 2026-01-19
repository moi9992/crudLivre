<?php
$pdo = new PDO("mysql:host=localhost;dbname=gestionLivres", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>