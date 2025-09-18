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
    $produit_id = $_GET['produit_id'];
    $quantite_stock = $_GET['quantite_stock'];

    $query = "INSERT INTO stock (id_produit, quantite_stock) 
    SELECT id_produit, '$quantite_stock' FROM produit WHERE id_produit = '$produit_id'";

    if ($conn->query($query) === TRUE) {
        echo "Le stock a été ajouté avec succès.";
    } else {
        echo "Erreur lors de l'ajout du stock : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
    $edit_stock_id = $_POST['edit_stock_id'];
    $quantite_stock_edit = $_POST['quantite_stock_edit'];

    $query_update_stock = "UPDATE stock SET quantite_stock='$quantite_stock_edit' WHERE id_stock='$edit_stock_id'";

    if ($conn->query($query_update_stock) === TRUE) {
        echo "Le stock a été mis à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour du stock : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_stock'])) {
    $delete_stock_id = $_GET['delete_stock'];
    $query_delete_stock = "DELETE FROM stock WHERE id_stock='$delete_stock_id'";

    if ($conn->query($query_delete_stock) === TRUE) {
        echo "Le stock a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du stock : " . $conn->error;
    }
}

$query_stock = "SELECT * FROM stock";
$result_stock = $conn->query($query_stock);

$query_produits = "SELECT * FROM produit";
$result_produits = $conn->query($query_produits);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion du Stock</title>
    <style>
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('sv.png');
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

    <h1>Gestion du Stock</h1>

    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="produit_id">Produit :</label>
        <select name="produit_id" required>
            <?php
            while ($row_produits = $result_produits->fetch_assoc()) {
                echo "<option value='" . $row_produits['id_produit'] . "'>" . $row_produits['nom_produit'] . "</option>";
            }
            ?>
        </select><br>

        <label for="quantite_stock">Quantité en Stock :</label>
        <input type="text" name="quantite_stock" required><br>

        <input type="submit" name="ajouter" value="Ajouter au Stock">
    </form>

    <h2>Liste du Stock</h2>
    <div style="max-height: 300px; overflow-y: auto;">
    <ul>
        <?php
        while ($row_stock = $result_stock->fetch_assoc()) {
            echo "<li>Stock #" . $row_stock['id_stock'] . " - Produit: " . $row_stock['id_produit'] . " - Quantité en Stock: " . $row_stock['quantite_stock'];
            
        
            echo "<a class='edit-btn' href='{$_SERVER['PHP_SELF']}?edit_stock={$row_stock['id_stock']}'>Edit</a>";

            
            echo "<a class='delete-btn' href='{$_SERVER['PHP_SELF']}?delete_stock={$row_stock['id_stock']}' onclick=\"return confirm('Voulez-vous vraiment supprimer ce stock ?')\">Delete</a>";

            echo "</li>";
        }
        ?>
    </ul>
    </div>

    <?php
    if (isset($_GET['edit_stock'])) {
        $edit_stock_id = $_GET['edit_stock'];
        $query_edit_stock = "SELECT * FROM stock WHERE id_stock='$edit_stock_id'";
        $result_edit_stock = $conn->query($query_edit_stock);
    
        if ($result_edit_stock && $result_edit_stock->num_rows > 0) {
            $row_edit_stock = $result_edit_stock->fetch_assoc();
            $quantite_stock_edit = $row_edit_stock['quantite_stock'];
    
            echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
            echo "<input type='hidden' name='edit_stock_id' value='$edit_stock_id'>";
    
            echo "<label for='quantite_stock_edit'>Quantité en Stock :</label>";
            echo "<input type='text' name='quantite_stock_edit' value='$quantite_stock_edit' required><br>";
    
            echo "<input type='submit' name='update_stock' value='Mettre à jour le Stock'>";
            echo "</form>";
        } else {
            echo "Stock non trouvé.";
        }
    }
    ?>

    <?php
    $conn->close();
    ?>
    <a href="index.php" class="home-button">Retour à la page d'accueil</a>
</body>
</html>