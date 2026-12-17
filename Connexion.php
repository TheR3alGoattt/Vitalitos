<?php

session_start();
$servername = 'localhost';
$username = "VitalitosGioDyl";
$password = "VitalitosGioDyl";
$database = "Vitalitos";

$conn = mysqli_connect($servername, $username, $password, $database);

if (isset($_POST['nom']) && isset($_POST['mot_de_passe'])) {

    $nom = $_POST['nom'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $_SESSION['mot_de_passe'] = $mot_de_passe;

	$requ = mysqli_prepare($conn, "SELECT nom FROM equipe_esport WHERE mot_de_passe = '$mot_de_passe' AND nom = '$nom'");

	mysqli_stmt_execute($requ);

	$rep = mysqli_stmt_get_result($requ);

	$nom = mysqli_fetch_assoc($rep);

	if ($nom) {

        $_SESSION['nom'] = $nom['nom'];

        mysqli_close($conn);

        header("Location: Acuueil.php");

        exit();

    } else {
        echo "Ce compte existe pas fdp";
    }
}
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>

    <style>
        * {
            box-sizing: border-box;
        }
        
        title {
            width: 50px;
            color: black;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            border: 2px solid #000000;
            padding: 25px 40px;;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:#37040E;
            color: white;
        }


        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        header h1 {
            font-size: 50px;
            margin: 10;
        }

        main {
            display: grid;
            grid-template-columns: 150px 1fr;
            align-items: start;
            gap: 150px;
            min-height: 300px;
        }

        nav {
            display: flex;
            flex-direction: column;
            border: 3px solid #000000;
            border-radius: 10px;
            overflow: hidden;
            
        }

        nav a {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px solid #000000;
            background-color: #7D0E13;
            color: white;
            font-size: 17px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }


        textarea {
            width: 100%;
            min-height: 250px;
            padding: 130px;
            font-family: Arial, sans-serif;
            font-size: 30px;
            border-radius: 10px;
            resize: vertical;
            background-color: #7D0E13;
            border: 3px solid #000000;
            color: white;
            justify-content: absolute;
        }

        .calendar { 
            width:45%;
        }

        .aligne {
            display : flex;
            justify-content : space-around;
            width : 100%;
            border-radius : 5px;
        }
        .boutons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding-bottom: 50px;
            padding-top: 80px;
            width: 86%;
            padding-left: 135px;

        } 
        .bouton {
            display: flex;
            flex-direction: column;
            padding: 45px;
            background: #7D0E13;
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            border: 1px solid #555;
            border-radius: 15px;
            border: 2px solid #000000;
            padding-bottom: 50px;
            width: 100%;
        }       

        .bouton:hover {
            background: #A92831;
        }

        input { 
            border: 2px solid #000000;
            height: 65px;
        }
    </style>

</head>
<body>

<div class="page">
    <h1>Se connecter</h1>

    <form method="post" action="Connexion.php">

        <div class="boutons">
            <label for="nom">Nom du club :</label>
            <input type="text" id="nom" name="nom" required>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="mot_de_passe" id="mot_de_passe" name="mot_de_passe" required>
        
            <button class= "bouton" type="submit">Se connecter</button>
        </div>

    </form>
</div>

</body>
</html>



