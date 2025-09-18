<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Sécurité</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-image: url('sc.jpg'); 
            background-size: cover;
            background-position: center;
        }

        h1 {
            text-align: center;
            color: #87CEEB; 
            margin-bottom: 20px;
        }

        form {
            max-width: 300px;
            width: 100%;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #555;
        }
        

    </style>
    
</head>
<body>

    <h1>Page de Sécurité</h1>

    <?php
    

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = $_POST["password"];

    
        if ($username == "touihri ahmed" && $password == "info2024") {
            header("location: index.php");
            exit();
            
        } else {
            echo '<script>alert("Nom d\'utilisateur ou mot de passe incorrect.");</script>';
        }
    }
    ?>



    <form method="post">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" name="username" required>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" required>

        <input type="submit" value="Se connecter">
    </form>

</body>
</html>