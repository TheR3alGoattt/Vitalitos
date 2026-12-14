<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vitalitos</title>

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
        <header>
        <?php
            session_start();
            echo "Nom du Club :"." ".$_SESSION['nom'];
        ?>
        </header>

        <div class= "aligne">
            <main>

                <nav>
                    <a href="Equipe.php">Equipe</a>
                    <a href="Tournoi.php">Tournoi</a>
                    <a href="Joueurs.php">Joueurs</a>
                    <a href="Entrainement.php">Entrainement</a>
                    <a href="Gestion.php">Gestion</a>
                </nav>

                <section>
                    <textarea cols="20" rows="10"
                        placeholder="Écrivez votre texte ici..."></textarea>
                </section>
            </main>

            <div classe = "page"></div>
                <div class = "calendar">
                    <div ID = "calendar"></div>
                </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/all/global.js"></script>

    <!-- THEME JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/global.js"></script>

    <!-- STYLESHEETS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/skeleton.css' rel='stylesheet' />
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/theme.css' rel='stylesheet' />
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@7.1.5/themes/monarch/palettes/purple.css' rel='stylesheet' />

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const calendarEl = document.getElementById("calendar");
        const calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: "dayGridMonth",
        });
        calendar.render();
      });
    </script>


</body>
</html>


<html>
<?php
        if(array_key_exists('button1', $_POST)) {
            button1();
        }
        function button1() {
            echo "";
        }
    ?>

    <form method="post">
        <input type="submit" name="button1"
                class="button" value="Button1" />
    </form>
</body>

</html>