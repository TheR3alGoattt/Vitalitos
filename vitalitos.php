<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

<div class="page">

    <div class="gauche">
        <div class="fond-flou"></div>

        <div class="contenu">

        <div class="contenu">
            <div class="avatars">
                <a href="#"><img src="<?php echo $avatar1; ?>" alt="Utilisateur 1"
                     onerror="this.onerror=null; this.src='<?php echo $avatar_defaut; ?>';"></a>
                <a href="#"><img src="<?php echo $avatar2; ?>" alt="Utilisateur 2"
                     onerror="this.onerror=null; this.src='<?php echo $avatar_defaut; ?>';"></a>
            </div>

            <div class="boutons">
                <a href="Créer_un_compte.php" class="bouton">Créer un compte</a>
                <a href="connexion.php" class="bouton">Se connecter</a>
            </div>
        </div>
    </div>

    <div class="droite">
        <img src="<?php echo $image_site; ?>" alt="Image du site">
    </div>

</div>

</body>

<style>
     
        .gauche {
            position: relative;
            width: 50%;
            border-right: 2px solid #000;
            overflow: hidden;
        }

        .avatars {
            display: flex;
            justify-content: center; 
            gap: 60px;
        }

        .avatars a {
            width: 160px;             
            height: 160px;
            background: #fff;
            border: 2px solid #000;
            display: block;
        }

        .avatars img {
            width: 100%;
            height: 100%;
            display: block;
        }

        .boutons {
            display: ;
            flex-direction: column;
            gap: 20px;
        }

        .bouton {
            display: block;
            padding: 22px;
            background: #0a8cff;
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            border: 1px solid #555;
            border-radius: 15px;
        }

        .bouton:hover {
            background: #0070d1;
        }

        .droite {
            width: 50%;
        }

        .droite img {
            width: 100%;
            height: 100%;
            object-fit: cover;   
            display: block;
        }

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
</style>
</html>
