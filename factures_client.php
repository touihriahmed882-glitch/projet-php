<?php
$server = "localhost";
$username = "root";
$password = "root";
$db = "projet1";
$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}


$numero_facture = $date_facture = $nom_client = $adresse_client = "";
$result_lignes_facture = $row_facture = null;


if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["numero_facture"])) {
    $numero_facture = $_GET["numero_facture"];

    $query_facture = "SELECT * FROM facture WHERE id_facture = $numero_facture";
    $result_facture = $conn->query($query_facture);
    if ($result_facture && $result_facture->num_rows > 0) {
        $row_facture = $result_facture->fetch_assoc();
        $date_facture = $row_facture['date_facturation'];

    
        $id_client = $row_facture['id_client'];
        $query_client = "SELECT * FROM client WHERE id_client = $id_client";
        $result_client = $conn->query($query_client);

        
        if ($result_client && $result_client->num_rows > 0) {
            $row_client = $result_client->fetch_assoc();
            $nom_client = $row_client['nom'];
            $adresse_client = $row_client['adresse'];
        }

        
        $query_lignes_facture = "SELECT lf.*, p.nom_produiit, p.prix unitaire
                                 FROM `ligne facture` lf
                                 INNER JOIN produit p ON lf.id_produit = p.id_produit
                                 WHERE id_facture = $numero_facture";
        $result_lignes_facture = $conn->query($query_lignes_facture);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture</title>
    <style>
         body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
           
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            margin-right: 10px;
        }

        input {
            padding: 5px;
            margin-right: 10px;
        }

        button {
            padding: 5px 10px;
            background-color: #4caf50;
            color: white;
            border: none;
            cursor: pointer;
        }

        hr {
            margin: 20px 0;
            border: 1px solid #ddd;
        }

        p {
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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

        p.total {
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

button.print-button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #333;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
}

button.print-button:hover {
    background-color: #555;
}
@media print {
        label, input, button[type="submit"], a.home-button, button.print-button {
            display: none !important;
        }
    }
    </style>
</head>
<body>

    <h2>FACTURE</h2>

    
    <form method="get" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <label for="numero_facture">Numéro de facture:</label>
        <input type="number" name="numero_facture" required>
        <button type="submit">Afficher la facture</button>
    </form>

    <?php
    if ($row_facture !== null) {
    ?>

        <p>N° Facture: <?php echo $numero_facture; ?></p>
        <p>Date: <?php echo $date_facture; ?></p>

        <hr>
        <h2>A:</h2>
        <p><?php echo $nom_client; ?></p>
        <p><?php echo $adresse_client; ?></p>

        
<hr>


        <h2>Détails de la commande:</h2>

        <table>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Prix HT</th>
            </tr>
            <?php
            
            if ($result_lignes_facture && $result_lignes_facture->num_rows > 0) {
                $total_ht = 0; 

                while ($row_ligne_facture = $result_lignes_facture->fetch_assoc()) {
                    echo "<tr>";
                    
                    echo "<td>" . $row_ligne_facture['nom_produiit'] . "</td>";
                    echo "<td>" . $row_ligne_facture['quantite'] . "</td>";
                    echo "<td>" . $row_ligne_facture['prix unitaire'] . "</td>";

                    
                    $montant_total = $row_ligne_facture['quantite'] * $row_ligne_facture['prix unitaire'];
                    echo "<td>" . $montant_total . "</td>";

                    
                    $total_ht += $montant_total;

                    echo "</tr>";
                }
            }
            ?>
        </table>

        <hr>

        <p class="total">Total HT: <?php echo $total_ht; ?> DT</p>
        <p class="total">TVA (20%): <?php echo $total_ht * 0.2; ?> DT</p>
        <p class="total">Remise (5%):<?php echo $total_ht * 0.05;?> DT</p>
        <p class="total">Total TTC: <?php echo $total_ht + ($total_ht * 0.2)-($total_ht*0.05); ?> DT</p>

        <hr>

        <p>Nous vous remercions pour votre confiance.</p>
        <a href="index.php" class="home-button">Retour à la page d'accueil</a>
        <button class="print-button" onclick="window.print()">Imprimer la facture</button>
        <img src="perfect.png" alt="Logo" style="position: absolute; top: 10px; right: 10px; width: 100px; height: auto;">


    <?php
    }
    ?>

</body>
</html>

