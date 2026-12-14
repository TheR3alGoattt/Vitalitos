
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #37040E;
            color: white;
        }

        .page {
            display: flex;
            width: 100%;
            height: 100vh;
            border: 2px solid #000000;
        }

        .gauche {
            position: relative;
            width: 50%;
            height: 100%;
            border-right: 2px solid #000000;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 23px 35px 30px;
        }

        .avatars {
            display: flex;
            justify-content: flex-start;
            gap: 75px;
            width: 100%; 
            padding-left: 135px;
            padding-top: 45px;
        }

        .avatars a {
            width: 275px;
            height: 275px;
            background: #fff;
            border-radius: 15px;
            border: 2px solid #000000;
            display: block;
        }

        .avatars img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            border-radius: 15px;

        }< 

        .boutons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding-bottom: 50px;
            width: 86%;
            padding-left: 135px;
        }

        .bouton {
            display: block;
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
        }   

        .bouton:hover {
            background: #A92831;
        }

        .droite {
            width: 50%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .droite img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 15px;
        }

    </style>
</head>

<body>

<div class="page">

    <div class="gauche">

        <div class="avatars">
            <a href="homme.png">
                <img src="homme.png"/>
            </a>

            <a href="femme.png">
                <img src="femme.png"/>
            </a>
        </div>

        <div class="boutons">
            <a href="Créer_un_compte.php" class="bouton">
                Créer un compte
            </a>

            <a href="connexion.php" class="bouton">
                Se connecter
            </a>
        </div>

    </div>

    <div class="droite">
    <script type="module" src="https://cdn.jsdelivr.net/npm/@babylonjs/viewer/dist/babylon-viewer.esm.min.js"></script>
        <babylon-viewer source="RRVita_Bisargento.gltf"></babylon-viewer>
    </div>

</div>

</body>
</html>
