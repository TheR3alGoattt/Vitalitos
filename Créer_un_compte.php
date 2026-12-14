<?php

session_start();
$servername = 'localhost';
$username = "VitalitosGioDyl";
$password = "VitalitosGioDyl";
$database = "Vitalitos";

$conn = mysqli_connect($servername, $username, $password, $database);


$mot_de_passe = $_POST['mot_de_passe'];
$nom = $_POST['nom'];


$requ2 = mysqli_prepare($conn, "SELECT nom FROM equipe_esport WHERE nom = '$nom'");

mysqli_stmt_execute($requ2);

$rep2 = mysqli_stmt_get_result($requ2);

$pseudo_verif = mysqli_fetch_assoc($rep2);

if (!$pseudo_verif) {

$requ3 = mysqli_prepare($conn, "INSERT INTO equipe_esport (id, nom, mot_de_passe, notoriété, finance, puissance) VALUES (NULL, '$nom','$mot_de_passe','0','67','10000')");

mysqli_stmt_execute($requ3);

} else {
    
   
}
?>






<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Créer un compte</title>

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
    </style>

</head>
<body>

<div class="page">
    <h1>Créer un compte</h1>

    <form method="post" action="Créer_un_compte.php">

        <div class="champ">
            <label for="nom">Identifiant :</label>
            <input type="text" id="nom" name="nom" required>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Créer votre mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>
        <button type="submit">Créer mon compte</button>
    </form>
</div>

</body>
</html>