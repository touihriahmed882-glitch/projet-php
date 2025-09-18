<?php
$server = "localhost";
$username = "root";
$password = "root";
$db = "projet1";
$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter'])) {
    $nom_fournisseur = $conn->real_escape_string($_POST['nom_fournisseur']);
    $adresse_fournisseur = $conn->real_escape_string($_POST['adresse_fournisseur']);
    $email_fournisseur = $conn->real_escape_string($_POST['email_fournisseur']);
    $telephone_fournisseur = $conn->real_escape_string($_POST['telephone_fournisseur']);

    $query = "INSERT INTO fournisseur (nom_fournisseur, adresse_fournisseur, email_fournisseur, telephone_fournisseur)
              VALUES ('$nom_fournisseur', '$adresse_fournisseur', '$email_fournisseur', '$telephone_fournisseur')";

    if ($conn->query($query) === TRUE) {
        echo "Le fournisseur a été ajouté avec succès.";
    } else {
        echo "Erreur lors de l'ajout du fournisseur : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_fournisseur'])) {
    $id_fournisseur = $conn->real_escape_string($_GET['delete_fournisseur']);
    $delete_fournisseur = "DELETE FROM fournisseur WHERE id_fournisseur='$id_fournisseur'";

    if ($conn->query($delete_fournisseur) === TRUE) {
        echo "Le fournisseur a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du fournisseur : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_fournisseur'])) {
    $id_fournisseur = $conn->real_escape_string($_POST['id_fournisseur']);
    $nom_fournisseur = $conn->real_escape_string($_POST['nom_fournisseur']);
    $adresse_fournisseur = $conn->real_escape_string($_POST['adresse_fournisseur']);
    $email_fournisseur = $conn->real_escape_string($_POST['email_fournisseur']);
    $telephone_fournisseur = $conn->real_escape_string($_POST['telephone_fournisseur']);

    $update_fournisseur = "UPDATE fournisseur 
                                 SET nom_fournisseur='$nom_fournisseur', 
                                     adresse_fournisseur='$adresse_fournisseur', 
                                     email_fournisseur='$email_fournisseur', 
                                     telephone_fournisseur='$telephone_fournisseur' 
                                 WHERE id_fournisseur='$id_fournisseur'";

    if ($conn->query($update_fournisseur) === TRUE) {
        echo "Le fournisseur a été mis à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour du fournisseur : " . $conn->error;
    }
}

$query_fournisseurs = "SELECT * FROM fournisseur";
$result_fournisseurs = $conn->query($query_fournisseurs);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion des Fournisseurs</title>
    <style>
      body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    background-image: url('four.jpg');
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

    <h1>Gestion des Fournisseurs</h1>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="nom_fournisseur">Nom du Fournisseur :</label>
        <input type="text" name="nom_fournisseur" required><br>

        <label for="adresse_fournisseur">Adresse du Fournisseur :</label>
        <input type="text" name="adresse_fournisseur"><br>

        <label for="email_fournisseur">Email du Fournisseur :</label>
        <input type="email" name="email_fournisseur"><br>

        <label for="telephone_fournisseur">Téléphone du Fournisseur :</label>
        <input type="text" name="telephone_fournisseur"><br>

        <input type="submit" name="ajouter" value="Ajouter le Fournisseur">
    </form>

    <h2>Liste des Fournisseurs</h2>
    <a href="index.php" class="home-button">Retour à la page d'accueil</a>
    <div style="max-height: 300px; overflow-y: auto;">
    <div style="max-height: 300px; overflow-y: auto;">
        <ul>
            <?php
            while ($row = $result_fournisseurs->fetch_assoc()) {
                echo "<li>";
                echo "Fournisseur #" . $row['id_fournisseur']."";
                echo " -Nom: " . $row['nom_fournisseur'] . "";
                echo " -Adresse: " . $row['adresse_fournisseur'] . "";
                echo " -Email: " . $row['email_fournisseur'] . "";
                echo " -Téléphone: " . $row['telephone_fournisseur'] . "";

                
                echo "<a class='edit-btn' href='{$_SERVER['PHP_SELF']}?edit_fournisseur={$row['id_fournisseur']}'>Edit</a>";
                echo "<a class='delete-btn' href='{$_SERVER['PHP_SELF']}?delete_fournisseur={$row['id_fournisseur']}' onclick=\"return confirm('Voulez-vous vraiment supprimer ce fournisseur ?')\">Delete</a>";
                

                echo "</li>";
            }
            ?>
        </ul>
</div>

    <?php
    if (isset($_GET['edit_fournisseur'])) {
        $id_fournisseur = $_GET['edit_fournisseur'];
        $select_fournisseur = "SELECT * FROM fournisseur WHERE id_fournisseur = '$id_fournisseur'";
        $result_select_fournisseur = $conn->query($select_fournisseur);

        if ($result_select_fournisseur->num_rows > 0) {
            $row_fournisseur = $result_select_fournisseur->fetch_assoc();
            $nom_fournisseur = $row_fournisseur['nom_fournisseur'];
            $adresse_fournisseur = $row_fournisseur['adresse_fournisseur'];
            $email_fournisseur = $row_fournisseur['email_fournisseur'];
            $telephone_fournisseur = $row_fournisseur['telephone_fournisseur'];

            echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
            echo "<input type='hidden' name='id_fournisseur' value='$id_fournisseur'>";
            echo "<label for='nom_fournisseur'>Nom du Fournisseur :</label><input type='text' name='nom_fournisseur' value='$nom_fournisseur' required><br>";
            echo "<label for='adresse_fournisseur'>Adresse du Fournisseur :</label><input type='text' name='adresse_fournisseur' value='$adresse_fournisseur'><br>";
            echo "<label for='email_fournisseur'>Email du Fournisseur :</label><input type='email' name='email_fournisseur' value='$email_fournisseur'><br>";
            echo "<label for='telephone_fournisseur'>Téléphone du Fournisseur :</label><input type='text' name='telephone_fournisseur' value='$telephone_fournisseur'><br>";
            echo "<input type='submit' name='update_fournisseur' value='Mettre à jour le Fournisseur'>";
            echo "</form>";
        }
    }

    $conn->close();
    ?>

</body>
</html>