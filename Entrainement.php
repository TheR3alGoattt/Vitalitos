<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Scrollable table</title>
  <style>
    .table-scroll {
      max-height: 200px;
      overflow-y: scroll;
      border: 1px solid #ccc;
      position: fixe;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      position: sticky;
    }

    th, td {
      padding: 10px;
      border: 2px solid #ddd;
      text-align: left;
    }
  </style>
</head>
<body>
  <div class="table-scroll" role="region" aria-label="Employee directory" tabindex="0">
    <table>
      <thead>
        <tr><th scope="col">Joueurs</th><th scope="col">Statut</th></tr>
      </thead>
      <tbody>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
        <tr><td>John Doe</td><td>30</td></tr>
      </tbody>
    </table>
  </div>
</body>
</html>

<style>
     
        .page {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
        }

        .gauche {
            position: relative;
            width: 50%;
            border-right: 2px solid #000;
            overflow: hidden;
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

</style>