<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Scrollable table</title>
  <style>
    .table-scroll {
      max-height: 250px;
      overflow-y: scroll;
      border: 1px solid #ccc;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 10px;
      border: 3px solid #ddd;
      text-align: left;
    }
  </style>
</head>
<body>
</body>
</html>
<?php 
session_start();
$servername = 'localhost';
$username = "VitalitosGioDyl";
$password = "VitalitosGioDyl";
$database = "Vitalitos";

$conn = mysqli_connect($servername, $username, $password, $database);

// $requ = mysqli_query($conn, "SELECT COUNT(*)as nb_joueurs FROM Joueurs ");

// $nb_joueurs = mysqli_fetch_assoc($requ);

// echo $nb_joueurs ["nb_joueurs"];
?>
<ul>
<?php
$requ2 = mysqli_query($conn, "SELECT Pseudo FROM Joueurs");
for ($i=0; $i < mysqli_num_rows($requ2) ; $i++) { 
  $joueur = mysqli_fetch_assoc($requ2);
  echo "<li>" . $joueur["Pseudo"] . "</li>";
}
mysqli_close($conn);

?>
</ul>