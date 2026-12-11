<?php


require_once '../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';
require PROJECT_ROOT . '/fragments/header.php';

$id = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
    }
} else {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }
}

$atelier = chercherAtelier($ateliers, $id);

$places = 0;
if ($atelier !== null) {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$erreurs = [];
$valide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $atelier !== null && $places > 0) {
    $prenom = '';
    if (isset($_POST['prenom']) && is_string($_POST['prenom'])) {
        $prenom = trim($_POST['prenom']);
    }

    $nombre = '';
    if (isset($_POST['nombre'])) {
        $nombre = $_POST['nombre'];
    }

    if ($prenom === '') {
        $erreurs[] = 'Le prénom est vide : écrivez votre prénom.';
    }

    if (!ctype_digit($nombre) || $nombre < 1 || $nombre > 3) {
        $erreurs[] = 'Le nombre de places doit être un entier entre 1 et 3.';
    } elseif ($nombre > $places) {
        $erreurs[] = 'Il reste seulement ' . $places . ' places : demandez-en moins.';
    }

    if (count($erreurs) === 0) {
        $valide = true;
    }
}
?>

    <main>
        <h2>Demande de participation</h2>

        <?php if ($atelier === null) { ?>
            <p>Atelier introuvable.</p>
        <?php } else { ?>
            <h3><?php echo $atelier['titre']; ?></h3>

            <?php if ($places === 0) { ?>
                <p>Cet atelier est complet.</p>
            <?php } elseif ($valide) { ?>
                <p>Votre demande est valide.</p>
                <p>Prénom : <?php echo htmlspecialchars($prenom); ?></p>
                <p>Atelier : <?php echo $atelier['titre']; ?></p>
                <p>Nombre de places demandées : <?php echo htmlspecialchars($nombre); ?></p>
            <?php } else { ?>
                <?php
                foreach ($erreurs as $erreur) {
                    echo '<p>' . $erreur . '</p>';
                }
                ?>

                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $atelier['id']; ?>">

                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" id="prenom">

                    <label for="nombre">Nombre de places</label>
                    <input type="text" name="nombre" id="nombre">

                    <button type="submit">Envoyer</button>
                </form>
            <?php } ?>
        <?php } ?>
    </main>

<?php
include PROJECT_ROOT . '/fragments/footer.php';


?>