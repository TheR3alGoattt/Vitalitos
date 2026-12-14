<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Scrollable table</title>
  <style>
    .table-scroll {
      max-height: 400px;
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
        <style>
        * {
            box-sizing: border-box;
        }
        
        title {
            width: 50px;
            color: black;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:#37040E;
            color: white;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            border: 2px solid #777;
            padding: 25px 40px;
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
            border: 2px solid #000000;
            border-radius: 0 0 13px 13px;
            overflow: hidden;
        }

        nav a {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid #000000;
            background-color: #7D0E13;
            color: white;
            font-size: 17px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        nav button:hover:not(.active) {
            background-color: #FEEAA1;
        }


    </style>
  </style>
</head>
<body>
  <div class="table-scroll" role="region" aria-label="Employee directory" tabindex="0">
    <table>
      <thead>
        <tr><th scope="col">Name</th><th scope="col">Age</th><th scope="col">Country</th></tr>
      </thead>
      <tbody>
        <tr><td>John Doe</td><td>30</td><td>USA</td></tr>
        <tr><td>Jane Smith</td><td>25</td><td>Canada</td></tr>
        <tr><td>Sam Wilson</td><td>28</td><td>UK</td></tr>
        <tr><td>Emily Johnson</td><td>35</td><td>Australia</td></tr>
        <tr><td>Michael Brown</td><td>40</td><td>Germany</td></tr>
        <tr><td>Linda Davis</td><td>22</td><td>France</td></tr>
        <tr><td>James Garcia</td><td>29</td><td>Spain</td></tr>
        <tr><td>Patricia Martinez</td><td>31</td><td>Mexico</td></tr>
        <tr><td>Robert Wilson</td><td>38</td><td>Italy</td></tr>
        <tr><td>Jessica Lee</td><td>27</td><td>Netherlands</td></tr>
        <tr><td>John Doe</td><td>30</td><td>USA</td></tr>
        <tr><td>Jane Smith</td><td>25</td><td>Canada</td></tr>
        <tr><td>Sam Wilson</td><td>28</td><td>UK</td></tr>
        <tr><td>Emily Johnson</td><td>35</td><td>Australia</td></tr>
        <tr><td>Michael Brown</td><td>40</td><td>Germany</td></tr>
        <tr><td>Linda Davis</td><td>22</td><td>France</td></tr>
        <tr><td>James Garcia</td><td>29</td><td>Spain</td></tr>
        <tr><td>Patricia Martinez</td><td>31</td><td>Mexico</td></tr>
        <tr><td>Robert Wilson</td><td>38</td><td>Italy</td></tr>
        <tr><td>Jessica Lee</td><td>27</td><td>Netherlands</td></tr>
      </tbody>
    </table>
  </div>
</body>
</html>