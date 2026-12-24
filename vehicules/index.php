    <?php

    require_once __DIR__ . '/../includes/functions.php';

    $pdo = db();
    $errors = [];

    $sql = 'SELECT * FROM vehicule ORDER BY vehicule_id DESC';

    $stmt = $pdo->query($sql);

    $vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $vehiculeModifier = null;
    $vehiculeSupprimer = null;

    if(isset($_GET['edit'])){
        $id = $_GET['edit'];

        $sql = 'SELECT * FROM vehicule WHERE VEHICULE_ID = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $vehiculeModifier = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];

        $sql = 'SELECT count(*) FROM reservation WHERE VEHICULE_ID = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
        $nombreReservations = $stmt->fetchColumn();
        if($nombreReservations > 0){
            $errors[] = "Impossible de supprimer ce véhicule : il possède des réservations.";
        }
        else{
            try{
                $sql = 'DELETE FROM vehicule WHERE VEHICULE_ID = :id';
    
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'id' => $id
                ]);
                redirect('index.php?deleted=1');
            }catch(PDOException $e){
                error_log($e->getMessage());
                $errors[] = "Une erreur est survenue lors de la suppression.";
            }
        }
    }

    
    
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $marque = $_POST['marque'];
        $modele = $_POST['modele'];
        $immatriculation = $_POST['immatriculation'];
        $annee = $_POST['annee'];
        $carburant = $_POST['carburant'];
        $couleur = $_POST['couleur'];
        $kilometrage = $_POST['kilometrage'];
        $prixJour = $_POST['prixJour'];

        if(empty($marque)){
            $errors[] = "La marque est obligatoire.";
        }

        if(strlen($marque) > 40){
            $errors[] = "La marque ne doit pas dépasser 40 caractères.";
        }

        if(empty($modele)){
            $errors[] = "Le modele est obligatoire.";
        }

        if(strlen($modele) > 40){
            $errors[] = "Le modele no doit pas dépasser 40 caractères.";
        }

        if(!preg_match('/^[0-9]+-[A-Z]-[0-9]{1,5}$/', $immatriculation)){
            $errors[] = "L' immatriculation est invalide";
        }

        if(filter_var($annee, FILTER_VALIDATE_INT) === false
            || $annee < 1900
            || $annee > date('Y')){
            $errors[] = "L'année est invalide ";
        }

        $carburantAutorises = ['Essence', 'Diesel', 'Hybride', 'Électrique'];
        if(!in_array($carburant, $carburantAutorises, true)){
            $errors[] = "Type de carburant invalide.";
        }

        if(filter_var($kilometrage, FILTER_VALIDATE_INT) === false
            || $kilometrage < 0){
                $errors[] = "Le kilométrage doit être un entier positif ou nul.";
            }
        if(filter_var($prixJour, FILTER_VALIDATE_INT) === false
            || $prixJour < 20000
            || $prixJour > 80000){
                $errors[] = "Le prix de jour doit être compris entre 20000 et 80000 centimes.";
            }
        if(empty($errors)){


            try{

                if(isset($_POST['vehicule_id'])){
                    $sql = 'UPDATE vehicule SET
                        MARQUE = :marque,
                        MODELE = :modele,
                        IMMATRICULATION = :immatriculation,
                        ANNEE = :annee,
                        CARBURANT = :carburant,
                        COULEUR = :couleur,
                        KILOMETRAGE = :kilometrage,
                        PRIX_JOUR_CENT = :prixJour
                        WHERE VEHICULE_ID = :id';
                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        'marque' => $marque,
                        'modele' => $modele,
                        'immatriculation' => $immatriculation,
                        'annee' => $annee,
                        'carburant' => $carburant,
                        'couleur' => $couleur,
                        'kilometrage' => $kilometrage,
                        'prixJour' => $prixJour,
                        'id' => $_POST['vehicule_id']
                    ]);
                    redirect('index.php?success=1');
                }
                else{
                    $sql = 'INSERT INTO vehicule (
                        MARQUE,
                        MODELE,
                        IMMATRICULATION,
                        ANNEE,
                        CARBURANT,
                        COULEUR,
                        KILOMETRAGE,
                        PRIX_JOUR_CENT
                    )
                    VALUES(
                    :marque,
                    :modele,
                    :immatriculation,
                    :annee,
                    :carburant,
                    :couleur,
                    :kilometrage,
                    :prixJour
                    )';

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        'marque' => $marque,
                        'modele' => $modele,
                        'immatriculation' => $immatriculation,
                        'annee' => $annee,
                        'carburant' => $carburant,
                        'couleur' => $couleur,
                        'kilometrage' => $kilometrage,
                        'prixJour' => $prixJour
                    ]);
                    redirect('index.php?success=1');
            }
            }
            catch(PDOException $e){
                error_log($e->getMessage());
                $errors[] = "Une erreur est survenue.";
            }
        }
    }

    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des véhicules</title>
    </head>

    <body>
        <h2>Ajouter une véhicule</h2>
        <form method="POST">
            <?php if($vehiculeModifier):?>
                <input type="hidden" name="vehicule_id" value="<?= e($vehiculeModifier['VEHICULE_ID']); ?>">
            <?php endif; ?>
            <label>Marque :</label>
            <input type ="text" name="marque" required value="<?= $vehiculeModifier ? e($vehiculeModifier['MARQUE']) : '';?>"></input>
            <label>Modèle :</label>
            <input type="text" name="modele" required value="<?= $vehiculeModifier ? e($vehiculeModifier['MODELE']) : ''; ?>"></input>
            <label>Immatriculation :</label>
            <input type="text" name="immatriculation" required value="<?= $vehiculeModifier ? e($vehiculeModifier['IMMATRICULATION']) : ''; ?>"></input>
            <label>Année :</label>
            <input type="number" name="annee" required value="<?= $vehiculeModifier ? e($vehiculeModifier['ANNEE']) : ''; ?>" ></input>
            <label>Carburant :</label>
            <input type="text" name="carburant" required value="<?= $vehiculeModifier ? e($vehiculeModifier['CARBURANT']) : ''; ?>"></input>
            <label>Couleur :</label>
            <input type="text" name="couleur" value="<?= $vehiculeModifier ? e($vehiculeModifier['COULEUR']) : ''; ?>"></input>
            <label>Kilométrage :</label>
            <input type="number" name="kilometrage" required value="<?= $vehiculeModifier ? e($vehiculeModifier['KILOMETRAGE']) : ''; ?>"></input>
            <label>Prix / Jour en centime :</label>
            <input type="number" name="prixJour" required value="<?= $vehiculeModifier ? e($vehiculeModifier['PRIX_JOUR_CENT']) : ''; ?>"></input>
            <button type="submit">
                <?= $vehiculeModifier ? 'Modifier' : 'Ajouter'; ?>
            </button>
        </form>
        
        

        <?php if (isset($_GET['success'])): ?>
            <p>Le véhicule a été ajouté avec succès.</p>
        <?php endif; ?>

        <?php if(!empty($errors)):?>
            <?php foreach($errors as $error):?>
                <p><?= e($error); ?></p>
                <?php endforeach; ?>
                <?php endif;?>
        <table>
            <thead>
                <tr>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Immatriculation</th>
                    <th>Année</th>
                    <th>Carburant</th>
                    <th>Couleur</th>
                    <th>Kilométrage</th>
                    <th>Prix / Jour (DH)</th>
                    <th>Action modifier</th>
                    <th>Action supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($vehicules as $vehicule): ?>
                <tr>
                    <td><?= e($vehicule['MARQUE']); ?></td>
                    <td><?= e($vehicule['MODELE']); ?></td>
                    <td><?= e($vehicule['IMMATRICULATION']); ?></td>
                    <td><?= e($vehicule['ANNEE']); ?></td>
                    <td><?= e($vehicule['CARBURANT']); ?></td>
                    <td><?= e($vehicule['COULEUR']); ?></td>
                    <td><?= e($vehicule['KILOMETRAGE']); ?></td>
                    <td><?= e($vehicule['PRIX_JOUR_CENT'] / 100); ?> DH</td>
                    <td>
                        <a href="index.php?edit=<?= e($vehicule['VEHICULE_ID']); ?>">Modifier</a>
                    </td>
                    <td>
                        <a href="index.php?delete=<?= e($vehicule['VEHICULE_ID']); ?>">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
    </html>