<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ateliers d'initiation</title>
   
</head>
<body>
    <header>
        <h1>Ateliers d'initiation</h1>
        <nav>
            <a href="<?php echo BASE_URL; ?>/index.php">Programme</a>
            <a href="<?php echo BASE_URL; ?>/index.php">Tous les jours</a>
            <?php
            for ($numero = 1; $numero <= 2; $numero++) {
                echo '<a href="' . BASE_URL . '/index.php?jour=' . $numero . '">Jour ' . $numero . '</a> ';
            }
            ?>
        </nav>
    </header>
