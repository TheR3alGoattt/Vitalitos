    <!DOCTYPE html>
        <head>
            <meta charset="UTF-8">
            <title>Supprime compte</title>
        </head>
    <div class="page">
        <h1>Supprime compte</h1>
    </div>
<body style="text-align:center;">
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


    $requ = mysqli_prepare($conn, "SELECT mot_de_passe FROM equipe_esport WHERE nom = '$nom' ");

	mysqli_stmt_execute($requ);

	$rep = mysqli_stmt_get_result($requ);

	$nom = mysqli_fetch_assoc($rep);

}
    if(array_key_exists('mdp_sp', $_POST)) {
        if ($_SESSION['mot_de_passe'] == $_POST['mdp_sp']) {
            mysqli_query($conn, "DELETE FROM equipe_esport WHERE nom = '". $_SESSION['nom']. "'");
            echo "Compte supprime connard";
        } else {
            echo "Ce mdp est pas bon fdp";
        }
    }
?>
<div class="page">
    <form method="post" action="Supprime_compte.php">
        <div class="">
            <label for="mdp_sp">Mot de passe:</label>
            <input type="text" id="mdp_sp" name="mdp_sp" required>
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>
</body>

</html>