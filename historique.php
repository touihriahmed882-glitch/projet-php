<?php
$server = "localhost";
$username = "root";
$password = "root";
$db = "projet1";
$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['search'])) {
        // Code to handle the client search
        $client_id = $_POST['client_id'];

        $query_search_facture = "SELECT * FROM facture WHERE id_client = '$client_id'";
        $result_search_facture = $conn->query($query_search_facture);

        if ($result_search_facture->num_rows > 0) {
            $row_search_facture = $result_search_facture->fetch_assoc();
            $facture_id = $row_search_facture['id_facture'];
            $date_facture = $row_search_facture['date_facturation'];
        } else {
            echo "Facture non trouvée.";
        }
    } elseif (isset($_POST['voir'])) {
        // Code to handle the details view
        if (isset($facture_id)) {
            $query_lignes_facture = "SELECT lf.*, p.nom_produit, p.prix_unitaire
                FROM `ligne_facture` lf
                INNER JOIN produit p ON lf.id_produit = p.id_produit
                WHERE id_facture = $facture_id";
            $result_lignes_facture = $conn->query($query_lignes_facture);
        } else {
            echo "Sélectionnez d'abord une facture.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Historique des Factures</title>
    <style>
       body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input {
            padding: 5px;
            margin-right: 10px;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #4caf50;
            color: white;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            margin-bottom: 16px;
        }

        p {
            margin: 0;
            font-weight: bold;
            margin-top: 10px;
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
        hr {
    border: 1px solid #ddd; 
    margin: 20px 0; 
    }
    </style>
</head>
<body>

    <h1>Historique des Factures</h1>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="client_id">ID client :</label>
        <input type="text" name="client_id" required>
        <input type="submit" name="search" value="Rechercher">
    </form>

    <?php if (isset($client_id)) : ?>
        <h2>Detail de facture client numéro <?php echo $client_id; ?></h2>
        <p>Date: <?php echo $date_facture; ?></p><hr>

        <h3>Détails d'Achat</h3>
        <table>
            <tr>
                <th>Nom de Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Prix HT</th>
            </tr>
            <?php
            $Mn_total = 0;
            while ($row_details = $result_lignes_facture->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row_details['nom_produit'] . "</td>";
                echo "<td>" . $row_details['quantite'] . "</td>";
                echo "<td>" . $row_details['prix_unitaire'] . "</td>";

                $montant_total = $row_details['quantite'] * $row_details['prix_unitaire'];
                echo "<td>" . $montant_total . "</td>";

                $Mn_total += $montant_total;

                echo "</tr>";
            }
            ?>
        </table><hr>

        <p>Montant Total de la Facture: <?php echo $Mn_total; ?> DT</p><hr>
        <p class="total">TVA (20%): <?php echo $Mn_total * 0.2; ?> DT</p>
        <p class="total">Remise (5%): <?php echo $Mn_total * 0.05; ?> DT</p>
        <p class="total">Total TTC: <?php echo $Mn_total + ($Mn_total * 0.2) - ($Mn_total * 0.05); ?> DT</p>

    <?php endif; ?>

    <a href="index.php" class="home-button">Retour à la page d'accueil</a>

    <img src="perfect.png" alt="Logo" style="position: absolute; top: 10px; right: 10px; width: 100px; height: auto;">

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="submit" value="Voir détails" class="home-button" name="voir">
    </form>

</body>
</html>