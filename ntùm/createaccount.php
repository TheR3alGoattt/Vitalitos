
<?php

session_start();
$servername = 'localhost';
$username = "admin";
$password = "admin";
$database = "ctf";

$erreur_email = "";
$erreur_pseudo = "";
$erreur_creation = "";

$conn = mysqli_connect($servername, $username, $password, $database);

if (isset($_POST['mdp']) && isset($_POST['pseudo'])) {

    $mdp = $_POST['mdp'];
    $pseudo = $_POST['pseudo'];
    $nom_joueur = $_POST['nom'];



    // regarde le pseudo

    $requ2 = mysqli_prepare($conn, "SELECT username FROM compte WHERE username = '$pseudo'");

    mysqli_stmt_execute($requ2);

    $rep2 = mysqli_stmt_get_result($requ2);

    $pseudo_verif = mysqli_fetch_assoc($rep2);

    if (!$pseudo_verif) {       

        // ajt le compte

        $requ3 = mysqli_prepare($conn, "INSERT INTO joueur (id, name, reverse, web, pwn, cryptographie, forensic, osint, cooldownst, cooldownlm) VALUES (NULL, '$nom_joueur', '0', '0', '0', '0', '0', '0', '0', '0')");

        mysqli_stmt_execute($requ3);
        

        $id_joueur = mysqli_insert_id($conn);

        $requ4 = mysqli_prepare($conn, "INSERT INTO compte (id, username, password, point, level, leaderboard_id, joueur_id, fame, money) VALUES (NULL, '$pseudo', '$mdp', '0', '0', '0', '$id_joueur', '0', '50')");

        if (!mysqli_stmt_execute($requ4)) {
            die("Erreur création compte : " . mysqli_error($conn));
        }

        header("Location: index.php");
        exit();
        
    } else {

        $erreur_pseudo = "Ce pseudo existe déjà.";

    }

  }

mysqli_close($conn);

?>


<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Triangle Card</title>
<style>


* {
  box-sizing:border-box;
}

body {
  margin:0;
  min-height:100vh;
  font-family:sans-serif;
  color: #ffffff;
  background: linear-gradient(180deg,rgb(255, 255, 255) 0%,rgb(250, 250, 250) 50%,rgb(245, 245, 245) 100%);
  background-attachment:fixed;
}

.page {
  width:min(1120px,calc(100% - 40px));
  margin:0 auto;
  padding:35px 0 60px;
}

.brand {
  margin:0;
  text-align:center;
  font-size:clamp(40px,10vw,70px);
  line-height:.80;
  color: rgb(48, 48, 48);
}

.brand span {
  display:block;
  margin-top:9px;
  font-size:clamp(25px,7vw,50px);
  color:rgb(48, 48, 48);
}

.panel {
  margin: 40px auto 0;
  padding: 35px;
  border-radius: 25px;
  box-shadow: 0 0 15px rgb(0 0 0 / 0.25);
  background: linear-gradient(145deg, rgb(255, 255, 255), rgb(255, 255, 255) 75%);
  transform-style: preserve-3d;
  transition: transform 0.6s ease-out, box-shadow 0.4s ease;
}

.panel:hover {
  box-shadow: 0 10px 30px rgb(0 0 0 / 0.35);
  transition: transform 0.05s linear, box-shadow 0.4s ease;
}

h1,h2,p {
  margin-top:0;
}

h1 {
  font-size:clamp(30px,5vw,40px);
  margin-bottom:10px;
}

.nav {
  display:flex;
  justify-content:center;
  gap:10px;
  flex-wrap:wrap;
  margin:30px 0 0;
}

.nav span {
  padding:10px;
  border-radius:1000px;
  background: #160d20;
  font-size:15px;
  font-weight:700;
}

.nav span:first-child {
  background:linear-gradient(100deg,#bd68bf,#71388d);
  color: #ffffff;
}

.eyebrow {
  font-size:17px;
  color:rgb(197, 197, 197);
  font-weight:540;
}

.connexion {
  color:rgb(48, 48, 48);
}

@media(max-width:600px){ 
  .page {
    width:min(100% - 25px,1120px);
    padding-top:25px;
  }
  .panel{
    padding:25px;
    margin-top:25px;
  }
  .nav{
    gap:10px;
  }
  .nav span{
    padding:10px;
    font-size:10px;
  }
}


.login-panel {
  max-width:500px
}
form { 
  display:flex;
  flex-direction:column;
  gap:10px;
  margin-top:30px;
}

label { 
  font-size:17px;
  font-weight:540;
  color: rgb(197, 197, 197);
  margin-top:10px;
}

input { 
  width:100%;
  padding:15px;
  border-radius:10px;
  background:rgb(255, 255, 255);
  color:rgb(48, 48, 48);
  font-size:15px;
  border-style: solid;
  border-width: 2px;
  border-color: rgb(197, 197, 197);
}

input::placeholder { 
  color: rgb(197, 197, 197);
}

.bouton_connex { 
  margin-top:20px;
  padding:15px;
  border:0;
  border-radius:10px;
  background:rgb(197, 197, 197);
  color: #ffffff;
  font-size:15px;
  font-weight:900;
}

.bouton_connex:hover {
  filter: brightness(0.85);
  cursor: pointer;
  transition: filter 0.2s ease;
}

.bouton_cr_com {
  margin-top:20px;
  padding:15px;
  border:0;
  border-radius:10px;
  background:rgb(197, 197, 197);
  color: #ffffff;
  font-size:15px;
  font-weight:900;
  display: flex;
  justify-content: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-top: 30px;
}

.bouton_cr_com:hover {
  filter: brightness(0.85);
  cursor: pointer;
  transition: filter 0.2s ease;
}

</style>
</head>
<body>


<main class="page login-page">
  <header>
    <p class="brand">CTFarm</p>
  </header>

  <section class="panel login-panel">
    <p class="eyebrow">Bienvenue</p>
    <h1 class="connexion">Inscription</h1>
    <p class="muted">Créer-toi un compte Triangle Card.</p>

    <form action="createaccount.php" method="post">

      <label for="pseudo">Pseudo</label>
      <input id="pseudo" type="text" placeholder="Pseudo"
        autocomplete="username" maxlength="35" name="pseudo">

      <p style="color: red;">
        <?= $erreur_pseudo ?>
      </p>

      <label for="password">Mot de passe</label>
      <input id="password" type="password" placeholder="Mot de passe"
        autocomplete="new-password" maxlength="35" name="mdp">

      <label for="text">Nom du joueur</label>
      <input id="nom" type="text" placeholder="nom"
       autocomplete="given-name" maxlength="35" name="nom">

      <a href="index.php" class="bouton_cr_com">
        <strong>Déjà un compte ?</strong>
      </a>

      <button class="bouton_connex" type="submit">
        Inscription
      </button>

    </form>
  </section>
</main>




</body>
</html>


