<?php
$server = "localhost";
$username = "root";
$password = "root";
$db = "projet1";

$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Commandes</title>
    <style>
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('cvd.png');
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

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: #fff;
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

    <h1>Liste des Commandes</h1>

    <!-- Formulaire pour passer une commande -->
    <form method="post" action="traitement_commande.php">
        <label for="id_client">Nom du Client:</label>
        <select name="id_client" required>
            <?php
            // Sélectionner tous les noms des clients de la table client
            $query_clients = "SELECT id_client, nom FROM client";
            $result_clients = $conn->query($query_clients);

            // Afficher les noms des clients dans la liste déroulante
            while ($row_client = $result_clients->fetch_assoc()) {
                echo "<option value='" . $row_client['id_client'] . "'>" . $row_client['nom'] . "</option>";
            }
            ?>
        </select>

        <label for="date_commande">Date Commande:</label>
        <input type="date" name="date_commande" required>

        <label for="etat_commande">État Commande:</label>
        <select name="etat_commande" required>
            <option value="En attente">En attente</option>
            <option value="En cours">En cours</option>
            <option value="Livrée">Livrée</option>
        </select>

        <button type="submit">Passer la commande</button>
    </form>

    <?php
    // Sélectionner toutes les commandes de la table Commande
    $query = "SELECT * FROM Commande";
    $result = $conn->query($query);
    ?>

    <table>
        <tr>
            <th>ID Commande</th>
            <th>Date Commande</th>
            <th>ID Client</th>
            <th>État Commande</th>
        </tr>
        <?php
        // Afficher les données dans le tableau
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_commande'] . "</td>";
            echo "<td>" . $row['date_commande'] . "</td>";
            echo "<td>" . $row['id_client'] . "</td>";
            echo "<td>" . $row['etat_commande'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <a href="index.php" class="home-button">Retour à la page d'accueil</a>


</body>
</html>