<?php
$server = "localhost";
$username = "root";
$password = "root";
$db = "projet1";
$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['ajouter'])) {
    $id_facture = $_GET['id_facture'];
    $id_produit = $_GET['id_produit'];
    $quantite = $_GET['quantite'];
    $prix_unitaire = $_GET['prix_unitaire'];
    $montant_total = $quantite * $prix_unitaire;

    $quantite_prod_query = "SELECT quantite_produit FROM produit WHERE id_produit = '$id_produit'";
    $result_prod = $conn->query($quantite_prod_query);
    
    if ($result_prod && $result_prod->num_rows > 0) {
        $row = $result_prod->fetch_assoc();
        $quantite_prod = $row['quantite_produit'];

        if ($quantite > $quantite_prod || $quantite_prod == 0) {
            echo "Impossible d'ajouter un produit de cette ligne. La quantité disponible en stock est insuffisante ou épuisée.";

            $quantite_stock_query = "SELECT quantite_stock FROM stock WHERE id_produit = '$id_produit'";
            $result_stock = $conn->query($quantite_stock_query);
            
            if ($result_stock && $result_stock->num_rows > 0) {
                $row_stock = $result_stock->fetch_assoc();
                $quantite_stock = $row_stock['quantite_stock'];
                
                $quantite_stock_nv = $quantite_stock - 100;
                $quantite_prod_nv = $quantite_prod + 100;

                $update_stock_query = "UPDATE stock SET quantite_stock='$quantite_stock_nv' WHERE id_produit='$id_produit'";
                $conn->query($update_stock_query);


                $update_produit_query = "UPDATE produit SET quantite_produit='$quantite_prod_nv' WHERE id_produit='$id_produit'";
                $conn->query($update_produit_query);
            } else {
                echo "Erreur lors de la récupération de la quantité en stock : " . $conn->error;
            }
        } else {
            $query = "INSERT INTO `ligne facture` (`quantite`, `prix unitaire`, `montant totale`, `id_facture`, `id_produit`)
                      VALUES ('$quantite', '$prix_unitaire', '$montant_total', '$id_facture', '$id_produit')";
            if ($conn->query($query) === TRUE) {
                echo "La ligne de facture a été ajoutée avec succès.";

                $nouvelle_q = $quantite_prod - $quantite;
                $update_p = "UPDATE `produit` SET `quantite_produit` = '$nouvelle_q' WHERE `id_produit` = '$id_produit'";
                $conn->query($update_p);
            } else {
                echo "Erreur lors de l'ajout de la ligne de facture : " . $conn->error;
            }
        }
    } else {
        echo "Erreur lors de la récupération de la quantité de produit : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_ligne_facture'])) {
    $id_ligne = $conn->real_escape_string($_GET['delete_ligne_facture']);
    $delete_ligne_facture = "DELETE FROM `ligne facture` WHERE id_ligne='$id_ligne'";

    if ($conn->query($delete_ligne_facture) === TRUE) {
        echo "La ligne a été supprimée avec succès.";
    } else {
        echo "Erreur lors de la suppression de la ligne : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_ligne_facture'])) {
    $id_ligne = $conn->real_escape_string($_POST['edit_ligne_id']);
    $quantite = $conn->real_escape_string($_POST['quantite_edit']);
    $prix_unitaire = $conn->real_escape_string($_POST['prix_unitaire_edit']);

    $update_ligne_facture = "UPDATE `ligne facture` 
                             SET quantite='$quantite', 
                                 `prix unitaire`='$prix_unitaire'
                             WHERE id_ligne='$id_ligne'";

    if ($conn->query($update_ligne_facture) === TRUE) {
        echo "La ligne a été mise à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour de la ligne : " . $conn->error;
    }
}

$query_ligne_facture = "SELECT * FROM `ligne facture`";
$result_ligne_facture = $conn->query($query_ligne_facture);

$query_factures = "SELECT * FROM facture";
$result_factures = $conn->query($query_factures);

$query_produits = "SELECT * FROM produit";
$result_produits = $conn->query($query_produits);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion des Lignes de Facture</title>
    <style>
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('f1.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h1 {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
        }

        form {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 12px 25px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        li {
            margin-bottom: 16px;
            padding: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        li:hover {
            background-color: #f0f0f0;
        }
        .edit-btn,
        .delete-btn {
            background-color: #333;
            color: #fff;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }

        .home-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .home-button:hover {
            background-color: #555;
        }
    </style>
</head>
<body>

    <h1>Gestion des Lignes de Facture</h1>

    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="id_facture">Facture :</label>
        <select name="id_facture" required>
            <?php
            while ($row_factures = $result_factures->fetch_assoc()) {
                echo "<option value='" . $row_factures['id_facture'] . "'>" . $row_factures['id_facture'] . "</option>";
            }
            ?>
        </select><br>

        <label for="id_produit">Produit :</label>
        <select name="id_produit" required>
            <?php
            while ($row_produits = $result_produits->fetch_assoc()) {
                echo "<option value='" . $row_produits['id_produit'] . "'>" . $row_produits['id_produit'] . "</option>";
            }
            ?>
        </select><br>

        <label for="quantite">Quantité :</label>
        <input type="text" name="quantite" required><br>

        <label for="prix_unitaire">Prix Unitaire :</label>
        <input type="text" name="prix_unitaire" required><br> 

        <input type="submit" name="ajouter" value="Ajouter la Ligne de Facture">
    </form>
    <a href="index.php" class="home-button">Retour à la page d'accueil</a>

    <h2>Liste des Lignes de Facture</h2>
    <div style="max-height: 300px; overflow-y: auto;">

    <ul>
        <?php
        while ($row_ligne_facture = $result_ligne_facture->fetch_assoc()) {
            echo "<li>";
            echo "Ligne Facture #" . $row_ligne_facture['id_ligne'] . " - quantite: " . $row_ligne_facture['quantite'] . " - prix unitaire: " . $row_ligne_facture['prix unitaire'] . " - montant total: " . $row_ligne_facture['montant totale']  . " - id_facture: " . $row_ligne_facture['id_facture'] ." - id_produit: " . $row_ligne_facture['id_produit'] ."";
            echo "<a class='edit-btn' href='{$_SERVER['PHP_SELF']}?edit_ligne_facture={$row_ligne_facture['id_ligne']}'>Edit</a>";
            echo "<a class='delete-btn' href='{$_SERVER['PHP_SELF']}?delete_ligne_facture={$row_ligne_facture['id_ligne']}' onclick=\"return confirm('Voulez-vous vraiment supprimer cette ligne de facture ?')\">Delete</a>";
            echo "</li>";
        }
        ?>
    </ul>
    </div>

    <?php
    if (isset($_GET['edit_ligne_facture'])) {
        $edit_ligne_id = $_GET['edit_ligne_facture'];
        $query_edit_ligne_facture = "SELECT * FROM `ligne facture` WHERE id_ligne='$edit_ligne_id'";
        $result_edit_ligne_facture = $conn->query($query_edit_ligne_facture);

        if ($result_edit_ligne_facture->num_rows > 0) {
            $row_edit_ligne_facture = $result_edit_ligne_facture->fetch_assoc();
            $edit_quantite = $row_edit_ligne_facture['quantite'];
            $edit_prix_unitaire = $row_edit_ligne_facture['prix unitaire'];

            echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
            echo "<input type='hidden' name='edit_ligne_id' value='$edit_ligne_id'>";

            echo "<label for='quantite_edit'>Quantité :</label>";
            echo "<input type='text' name='quantite_edit' value='$edit_quantite' required><br>";

            echo "<label for='prix_unitaire_edit'>Prix Unitaire :</label>";
            echo "<input type='text' name='prix_unitaire_edit' value='$edit_prix_unitaire' required><br>";

            echo "<input type='submit' name='update_ligne_facture' value='Mettre à jour la Ligne de Facture'>";
            echo "</form>";
        } else {
            echo "Ligne de facture non trouvée.";
        }
    }
    ?>

</body>
</html>