<?php


require_once 'config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';
require PROJECT_ROOT . '/fragments/header.php';


$ateliersAffiches = [];
foreach ($ateliers as $atelier) {
    if (!isset($_GET['jour']) || $_GET['jour'] === $atelier['jour']) {
        $ateliersAffiches[] = $atelier;
    }
}


$total = 0;
foreach ($ateliersAffiches as $atelier) {
    $total = $total + placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

?>

    <main>
        <h2>Programme</h2>
        <?php
        if (isset($_GET['jour']) && $_GET['jour'] !== '1' && $_GET['jour'] !== '2') {
            echo '<p>Jour inconnu : choisissez le jour 1 ou le jour 2.</p>';
        }
        ?>

        <p><?php echo 'Nombre d’ateliers affichés : ' . count($ateliersAffiches); ?></p>
        <p><?php echo 'Total des places restantes : ' . $total; ?></p>

        <ul>
            <?php foreach ($ateliersAffiches as $atelier) { ?>
                <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
                <li>
                    <h3><?php echo $atelier['titre']; ?></h3>
                    <p><?php echo 'Jour ' . $atelier['jour']; ?></p>
                    <p><?php echo 'Places restantes : ' . $places . ' (' . statut($places) . ')'; ?></p>
                    <a href="<?php echo BASE_URL; ?>/ateliers/detail.php?id=<?php echo $atelier['id']; ?>">Voir la fiche</a>
                </li>
            <?php } ?>
        </ul>

        <h2>Atelier à découvrir</h2>

        <?php


        $i = 0;
        $titreTrouve = '';
        while ($i < count($ateliersAffiches) && $titreTrouve == '') {
            $atelier = $ateliersAffiches[$i];
            if (placesRestantes($atelier['capacite'], $atelier['inscrits']) > 0) {
                $titreTrouve = $atelier['titre'];
            }
            $i++;
        }

        if ($titreTrouve == '') {
            echo '<p>Aucun atelier disponible pour le moment.</p>';
        } else {
            echo '<p>' . $titreTrouve . '</p>';

        }
        ?>
    </main>

<?php
include PROJECT_ROOT . '/fragments/footer.php';

?>


