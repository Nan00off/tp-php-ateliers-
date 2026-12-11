<?php


require_once '../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = '';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$atelier = chercherAtelier($ateliers, $id);

if ($atelier === null) {
    http_response_code(404);
}

require PROJECT_ROOT . '/fragments/header.php';
?>

    <main>
        <h2>Détail de l'atelier</h2>
        <?php

        if ($atelier === null) {
            echo '<p>Atelier introuvable.</p>';
        } else {
            $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);

            echo '<h3>' . $atelier['titre'] . '</h3>';
            echo '<p>Jour ' . $atelier['jour'] . '</p>';
            echo '<p>Capacité : ' . $atelier['capacite'] . '</p>';
            echo '<p>Inscrits : ' . $atelier['inscrits'] . '</p>';
            echo '<p>Places restantes : ' . $places . ' (' . statut($places) . ')</p>';

            if ($places > 0) {
                echo '<a href="' . BASE_URL . '/ateliers/participation.php?id=' . $atelier['id'] . '">Demander à participer</a>';
            }
        }
        ?>
    </main>

<?php
include PROJECT_ROOT . '/fragments/footer.php';


?>



