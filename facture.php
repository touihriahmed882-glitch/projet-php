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
    $id_client = $_GET['id_client'];
    $date_facturation = $_GET['date_facturation'];

    $query = "INSERT INTO facture (id_client, date_facturation) VALUES ('$id_client', '$date_facturation')";

    if ($conn->query($query) === TRUE) {
        echo "La facture a été ajoutée avec succès.";
    } else {
        echo "Erreur lors de l'ajout de la facture : " . $conn->error;
    }
}


$query_factures = "SELECT * FROM facture";
$result_factures = $conn->query($query_factures);

$query_clients = "SELECT * FROM client";
$result_clients = $conn->query($query_clients);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Ajout du lien vers le fichier style.css -->
    <title>Gestion des Factures</title>
    <style> 
   body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    background-image: url('ff.jpg'); /* Changer le chemin vers votre image de fond */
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
    padding: 15px;
    text-align: center;
    margin-bottom: 20px;
}

form, ul {
    max-width: 800px;
    margin: 20px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 15px;
    font-size: 18px;
}

input[type="text"],
input[type="email"],
input[type="submit"] {
    width: 100%;
    padding: 15px;
    margin-bottom: 25px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}

input[type="submit"] {
    background-color: #333;
    color: #fff;
    cursor: pointer;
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
.delete-btn,
.home-button {
    background-color: #333;
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
    display: inline-block;
}

.edit-btn:hover,
.delete-btn:hover,
.home-button:hover {
    background-color: #555;
}
    </style>
</head>
<body>

    <h1>Gestion des Factures</h1>

    
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="id_client">Client :</label>
        <select name="id_client" required>
            <?php
            while ($row_clients = $result_clients->fetch_assoc()) {
                echo "<option value='" . $row_clients['id_client'] . "'>" . $row_clients['nom'] . "</option>";
            }
            ?>
        </select><br>

        <label for="date_facturation">Date de la facture :</label>
        <input type="date" name="date_facturation" required><br>

        <input type="submit" name="ajouter" value="Ajouter la Facture">
    </form>

    
    <h2>Liste des Factures</h2>
    <div style="max-height: 300px; overflow-y: auto;">
    <ul>
        <?php
        while ($row_factures = $result_factures->fetch_assoc()) {
            echo "<li>Facture #" . $row_factures['id_facture'] . " - Client: " . $row_factures['id_client'] . " - Date: " . $row_factures['date_facturation'] . "";
            echo "<a href='" . $_SERVER['PHP_SELF'] . "?edit=" . $row_factures['id_facture'] . "' class='edit-btn'>Edit</a> ";
            echo "<a href='" . $_SERVER['PHP_SELF'] . "?delete=" . $row_factures['id_facture'] . "' class='delete-btn'>Delete</a></li>";
        }
        ?>
    </ul>
    </div>

    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['edit'])) {
        $id_facture_to_edit = $_GET['edit'];
        $edit_query = "SELECT * FROM facture WHERE id_facture = '$id_facture_to_edit'";
        $result_edit = $conn->query($edit_query);

        if ($result_edit->num_rows > 0) {
            $row_edit = $result_edit->fetch_assoc();
            $id_client = $row_edit['id_client'];
            $date_facturation = $row_edit['date_facturation'];

            echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
            echo "<input type='hidden' name='id_facture_to_edit' value='$id_facture_to_edit'>";
            echo "<label for='date_facturation'>Date de la facture :</label>";
            echo "<input type='date' name='date_facturation' value='$date_facturation' required><br>";
            echo "<input type='submit' name='update_facture' value='Mettre à jour la Facture'>";
            echo "</form>";
        } else {
            echo "Facture non trouvée.";
        }
    }

    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_facture'])) {
        $id_facture_to_edit = isset($_POST['id_facture_to_edit']) ? $_POST['id_facture_to_edit'] : '';
        $date_facturation = $_POST['date_facturation'];

        $update_query = "UPDATE facture SET date_facturation='$date_facturation' WHERE id_facture='$id_facture_to_edit'";

        if ($conn->query($update_query) === TRUE) {
            echo "La facture a été mise à jour avec succès.";
        } else {
            echo "Erreur lors de la mise à jour de la facture : " . $conn->error;
        }
    }
    ?>

    
    <a href="index.php" class="home-button">Retour à la page d'accueil</a>

</body>
</html>