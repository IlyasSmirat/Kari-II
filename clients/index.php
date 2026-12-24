
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

$errors = [];

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['nom'], $_POST['prenom'], $_POST['telephone'])
) {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];

    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire.";
    }

    if (empty($prenom)) {
        $errors[] = "Le prénom est obligatoire.";
    }

    if (empty($telephone)) {
        $errors[] = "Le téléphone est obligatoire.";
    }

    if (!empty($telephone) && !preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = "Le numéro de téléphone doit commencer par 06 et contenir 10 chiffres.";
    }

    if (!empty($nom) && (strlen($nom) < 2 || strlen($nom) > 40)) {
        $errors[] = "Nom invalide.";
    }

    if (!empty($prenom) && (strlen($prenom) < 2 || strlen($prenom) > 40)) {
        $errors[] = "Prénom invalide.";
    }

    if (empty($errors)) {
        try{
            if(isset($_POST['client_id']))
            {
                $sql = 'UPDATE client SET NOM = :nom, PRENOM = :prenom, TELEPHONE = :telephone
                    WHERE client_id = :id';
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'telephone' => $telephone,
                    'id' => $_POST['client_id']
                ]);

                echo '<p class="successMessage">Client modifier avec succes.</p>';
            }
            else{
            $sql = 'INSERT INTO client (NOM, PRENOM, TELEPHONE)
                VALUES (:nom, :prenom, :telephone)';
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'telephone' => $telephone
                ]);

                $id = $pdo->lastInsertId();

                echo '<p class = "successMessage">Client ajouté avec ID : </p>' . e($id);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Une erreur est survenue.";
        }
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];
    
    $sql = 'SELECT COUNT(*) FROM reservation WHERE client_id = :id';
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        'id' => $id
    ]);
    $reservationCount = $stmt->fetchColumn();
    if ($reservationCount > 0){
        $errors[] = "Impossible de supprimer ce client car il possède des réservations.";
    }
    else{
        $sql = 'DELETE FROM CLIENT WHERE client_id = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
        echo '<p class="successMessage">Client supprimé avec succès.</p>';
    }
}

$sql = "SELECT * FROM client ORDER BY CLIENT_ID DESC";

$stmt = $pdo->query($sql);

$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

$clientToEdit = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $sql = "SELECT * FROM client WHERE CLIENT_ID = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $clientToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel = "stylesheet" href="../assets/css/styles.css">
    <title>Ajouter un client</title>
</head>
<body>

    <header>
        <h2 id="client-logo">🚗 Kari</h2>
        <nav id="nav-container">
            <a id="Acceuil-nav">Acceuil</a>
            <a id="Clients-nav">Clients</a>
            <a id="Véhicules-nav">Véhicules</a>
            <a id="Réservations-nav">Réservations</a>
            <a id="Paiements-nav">Paiements</a>
            <a id="Entretiens-nav">Entretiens</a>
        </nav>
    </header>
    <form id="form" method="POST" action="">
        <h1 id="client-title">Insertion des clients</h1>
        <?php foreach ($errors as $error): ?>
        <p class ="error-message"><?= e($error) ?></p>
        <?php endforeach; ?>
        <label class="labels">Nom :</label>
        <input class="inputs"type="text" name="nom" value="<?= $clientToEdit ? e($clientToEdit['NOM']) : '' ?>">

        <label class="labels">Prénom :</label>
        <input class="inputs" type="text" name="prenom" value="<?= $clientToEdit ? e($clientToEdit['PRENOM']) : '' ?>">

        <label class="labels">Téléphone :</label>
        <input class="inputs" type="text" name="telephone" value="<?= $clientToEdit ? e($clientToEdit['TELEPHONE']) : '' ?>">

        <button type="submit">Ajouter</button>
            <?php if ($clientToEdit): ?>
                <input type="hidden" name="client_id"
                       value="<?= e($clientToEdit['CLIENT_ID']) ?>">
            <?php endif; ?>
    </form>
    
    <h2 id="liste-title">Liste des clients</h2>
    <table id="client-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
            </tr>
        </thead>

        <tbody id = "table">

            <?php foreach ($clients as $client): ?>

                <tr>
                    <td><?= e($client['CLIENT_ID']) ?></td>
                    <td><?= e($client['NOM']) ?></td>
                    <td><?= e($client['PRENOM']) ?></td>
                    <td><?= e($client['TELEPHONE']) ?></td>
                    <td>
                        <a href="index.php?edit=<?= e($client['CLIENT_ID']) ?>">
                            <button id="button-modifier" type="button">Modifier</button>
                        </a>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="delete_id" value="<?= e($client['CLIENT_ID']) ?>">
                            <button id="button-supprimer" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>
</body>
</html>