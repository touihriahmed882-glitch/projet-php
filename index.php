<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Facturation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background-image: url('v.jpg'); 
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 36px;
            margin-bottom: 20px;
        }

        ul {
            list-style-type: none;
            margin: 20px 0;
            padding: 0;
            text-align: left;
        }

        li {
            display: block;
            margin: 10px 0;
            padding: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }

        li:hover {
            background-color: #f0f0f0;
        }

        a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
            font-size: 16px;
        }

        a:hover {
            color: #0056b3;
        }

        
        li + li {
            margin-top: 15px;
        }
    </style>

</head>
<body>
    <h1>Accueil</h1>
    <ul>
        <li><a href="client.php">Gestion des Clients</a></li>
        <li><a href="fournisseur.php">Gestion des fournisseurs</a></li>
        <li><a href="produit.php">Gestion des Produits</a></li>
        <li><a href="stock.php">Gestion des stock</a></li>
        <li><a href="facture.php">Gestion des Factures</a></li>
        <li><a href="ligne_facture.php">Gestion des Lignes de Facture</a></li>
        <li><a href="factures_client.php?id_facture=1">Voir la facture </a></li>
        <li><a href="securite.php">Déconnexion</a></li>
    </ul>
</body>
</html>