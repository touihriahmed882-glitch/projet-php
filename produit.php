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
    $nom_produit = $_GET['nom_produit'];
    $prix = $_GET['prix'];
    $quantite_produit = $_GET['quantite_produit'];
    $id_fournisseur = $_GET['id_fournisseur'];

    $query = "INSERT INTO produit (nom_produiit, prix, quantite_produit, id_fournisseur) 
              VALUES ('$nom_produit', '$prix', '$quantite_produit', '$id_fournisseur')";

    if ($conn->query($query) === TRUE) {
        echo "Le produit a été ajouté avec succès.";
    } else {
        echo "Erreur lors de l'ajout du produit : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_produit'])) {
    $id_produit = $_POST['id_produit'];
    $nom_produit = $_POST['nom_produiit'];
    $prix = $_POST['prix'];
    $quantite_produit = $_POST['quantite_produit'];

    $query_update_produit = "UPDATE produit 
                             SET nom_produiit='$nom_produit', prix='$prix', quantite_produit='$quantite_produit' 
                             WHERE id_produit='$id_produit'";

    if ($conn->query($query_update_produit) === TRUE) {
        echo "Le produit a été mis à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour du produit : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_produit'])) {
    $id_produit = $_GET['delete_produit'];
    $query_delete_produit = "DELETE FROM produit WHERE id_produit='$id_produit'";

    if ($conn->query($query_delete_produit) === TRUE) {
        echo "Le produit a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du produit : " . $conn->error;
    }
}

$query_produits = "SELECT * FROM produit";
$result_produits = $conn->query($query_produits);

$query_fournisseurs = "SELECT * FROM fournisseur";
$result_fournisseurs = $conn->query($query_fournisseurs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion des Produits</title>
    <style>
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('s.jpg');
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

<h1>Gestion des Produits</h1>

<form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <label for="nom_produit">Nom du Produit :</label>
    <input type="text" name="nom_produit" required><br>

    <label for="prix">Prix :</label>
    <input type="text" name="prix" required><br>

    <label for="quantite_produit">Quantité :</label>
    <input type="text" name="quantite_produit" required><br>

    <label for="id_fournisseur">Fournisseur :</label>
    <select name="id_fournisseur" required>
        <?php
        $result_fournisseurs = $conn->query($query_fournisseurs);

        while ($row_fournisseurs = $result_fournisseurs->fetch_assoc()) {
            echo "<option value='" . $row_fournisseurs['id_fournisseur'] . "'>" . $row_fournisseurs['nom_fournisseur'] . "</option>";
        }
        ?>
    </select><br>

    <input type="submit" name="ajouter" value="Ajouter le Produit">
</form>

<h2>Liste des Produits</h2>
<div style="max-height: 300px; overflow-y: auto;">
<ul>
    <?php
    while ($row_produits = $result_produits->fetch_assoc()) {
        echo "<li>Produit #" . $row_produits['id_produit'] . " - Nom: " . $row_produits['nom_produiit'] . " - Prix: " . $row_produits['prix'] . " - Quantité: " . $row_produits['quantite_produit'];
        echo "<a class='edit-btn' href='{$_SERVER['PHP_SELF']}?edit_produit={$row_produits['id_produit']}'>Edit</a>";
        echo "<a class='delete-btn' href='{$_SERVER['PHP_SELF']}?delete_produit={$row_produits['id_produit']}' onclick=\"return confirm('Voulez-vous vraiment supprimer ce produit ?')\">Delete</a>";
        echo "</li>";
    }
    ?>
</ul>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['edit_produit'])) {
    $id_produit = $_GET['edit_produit'];

    $query_select_produit = "SELECT * FROM produit WHERE id_produit = '$id_produit'";
    $result_select_produit = $conn->query($query_select_produit);

    if ($result_select_produit->num_rows > 0) {
        $row_produit = $result_select_produit->fetch_assoc();
        $nom_produit = $row_produit['nom_produiit'];
        $prix = $row_produit['prix'];
        $quantite_produit = $row_produit['quantite_produit'];
    }
}
?>

<?php
if (isset($_GET['edit_produit'])) {
    echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
    echo "<input type='hidden' name='id_produit' value='$id_produit'>";
    echo "<label for='nom_produiit'>Nom du Produit :</label><input type='text' name='nom_produiit' value='$nom_produit' required><br>";
    echo "<label for='prix'>Prix :</label><input type='text' name='prix' value='$prix' required><br>";
    echo "<label for='quantite_produit'>Quantité :</label><input type='text' name='quantite_produit' value='$quantite_produit' required><br>";
    // Ajoutez d'autres champs si nécessaire
    echo "<input type='submit' name='update_produit' value='Mettre à jour le Produit'>";
    echo "</form>";
}
?>

<?php
$conn->close();
?>
<a href="index.php" class="home-button">Retour à la page d'accueil</a>

</body>
</html>