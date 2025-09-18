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
    $nom = $conn->real_escape_string($_GET['nom']);
    $adresse = $conn->real_escape_string($_GET['adresse']);
    $email = $conn->real_escape_string($_GET['email']);
    $telephone = $conn->real_escape_string($_GET['telephone']);

    $query1 = "INSERT INTO client (nom, adresse, email, telephone) VALUES ('$nom', '$adresse', '$email', '$telephone')";

    if ($conn->query($query1) === TRUE) {
        echo "Le client a été ajouté avec succès.";
    } else {
        echo "Erreur lors de l'ajout du client : " . $conn->error;
    }
}

    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete'])) {
    $id_client = $_GET['delete'];
    $delete_client = "DELETE FROM client WHERE id_client='$id_client'";

    if ($conn->query($delete_client) === TRUE) {
      echo "Le client a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du client : " . $conn->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_client'])) {
    $id_client = $_POST['id_client'];
    $nom = $conn->real_escape_string($_POST['nom']);
    $adresse = $conn->real_escape_string($_POST['adresse']);
    $email = $conn->real_escape_string($_POST['email']);
    $telephone = $conn->real_escape_string($_POST['telephone']);

    $update_client = "UPDATE client SET nom='$nom', adresse='$adresse', email='$email', telephone='$telephone' WHERE id_client='$id_client'";

    if ($conn->query($update_client) === TRUE) {
        echo "Le client a été mis à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour du client : " . $conn->error;
    }
}

$query_clients = "SELECT * FROM client";
$result_clients = $conn->query($query_clients);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients</title>
    <style>
         body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('cl.jpg');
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

    <h1>Gestion des Clients</h1>

    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" required>

        <label for="adresse">Adresse :</label>
        <input type="text" name="adresse" required>

        <label for="email">Email :</label>
        <input type="email" name="email" required>

        <label for="telephone">Téléphone :</label>
        <input type="text" name="telephone" required>

        <input type="submit" name="ajouter" value="Ajouter le Client">
    </form>

    <h2>Liste des Clients</h2>
    <div style="max-height: 300px; overflow-y: auto;">
    <ul>
            <?php
            while ($row = $result_clients->fetch_assoc()) {
                echo "<li>";
                echo "Client #" . $row['id_client']."";
                echo " -Nom: " . $row['nom'] . "";
                echo " -Adresse: " . $row['adresse'] . "";
                echo " -Email: " . $row['email'] . "";
                echo " -Téléphone: " . $row['telephone'] . "";

                echo "<a class='edit-btn' href='{$_SERVER['PHP_SELF']}?edit={$row['id_client']}'>Edit</a>";
                echo "<a class='delete-btn' href='{$_SERVER['PHP_SELF']}?delete={$row['id_client']}' onclick=\"return confirm('Voulez-vous vraiment supprimer ce client ?')\">Delete</a>";
                

                echo "</li>";
            }
            ?>
        </ul>
    </div>
    <?php
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $query_edit_client = "SELECT * FROM client WHERE id_client='$edit_id'";
        $result_edit_client = $conn->query($query_edit_client);

        if ($result_edit_client->num_rows > 0) {
            $row = $result_edit_client->fetch_assoc();
            $id_client = $row['id_client'];
            $nom = $row['nom'];
            $adresse = $row['adresse'];
            $email = $row['email'];
            $telephone = $row['telephone'];

            echo "<form method='post' action='{$_SERVER['PHP_SELF']}'>";
            echo "<input type='hidden' name='id_client' value='$id_client'>";
            echo "<label for='nom'>Nom :</label><input type='text' name='nom' value='$nom' required>";
            echo "<label for='adresse'>Adresse :</label><input type='text' name='adresse' value='$adresse' required>";
            echo "<label for='email'>Email :</label><input type='email' name='email' value='$email' required>";
            echo "<label for='telephone'>Téléphone :</label><input type='text' name='telephone' value='$telephone' required>";
            echo "<input type='submit' name='update_client' value='Mettre à jour le Client'>";
            echo "</form>";
        } else {
            echo "Client non trouvé.";
        }
    }
    
    ?>
    


    <a href="index.php" class="home-button">Retour à la page d'accueil</a>
</body>
</html>