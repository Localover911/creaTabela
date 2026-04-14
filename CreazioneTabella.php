<!-- index.html -->
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Crea Tabella</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
        }

        h2 {
            color: #333;
        }

        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 600px;
        }

        input, select {
            padding: 6px;
            margin: 5px 0;
        }

        button, input[type="submit"] {
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button {
            background-color: #007BFF;
            color: white;
        }

        button:hover {
            background-color: #0056b3;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
        }

        input[type="submit"]:hover {
            background-color: #1e7e34;
        }

        .campo {
            display: flex;
            gap: 10px;
            align-items: center;
            border-bottom: 1px solid #ddd;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .campo input {
            flex: 1;
        }

        .campo select {
            width: 180px;
        }
    </style>

    <script>
        function aggiungiCampo() {
            const container = document.getElementById('campi');
            const div = document.createElement('div');
            div.className = "campo";

            div.innerHTML = `
                <input type="text" name="nome_campo[]" placeholder="Nome campo" required>
                <select name="tipo_campo[]">
                    <option value="INT">INT</option>
                    <option value="VARCHAR(255)">VARCHAR(255)</option>
                    <option value="TEXT">TEXT</option>
                    <option value="DATE">DATE</option>
                </select>
            `;

            container.appendChild(div);
        }
    </script>
</head>
<body>

<h2>Creazione Tabella MySQL</h2>

<form action="crea_tabella.php" method="POST">
    Nome tabella:<br>
    <input type="text" name="nome_tabella" required>

    <div id="campi">
        <div class="campo">
            <input type="text" name="nome_campo[]" placeholder="Nome campo" required>
            <select name="tipo_campo[]">
                <option value="INT">INT</option>
                <option value="VARCHAR(255)">VARCHAR(255)</option>
                <option value="TEXT">TEXT</option>
                <option value="DATE">DATE</option>
            </select>
        </div>
    </div>

    <button type="button" onclick="aggiungiCampo()">Aggiungi Campo</button>
    <br>
    <input type="submit" value="Crea Tabella">
</form>

</body>
</html>


<!-- crea_tabella.php -->
<?php
// IMPORTANTE: questo file deve essere salvato come .php e aperto tramite server (XAMPP/WAMP)

$host = "localhost";
$user = "root";
$password = "";
$dbname = "test";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$nome_tabella = $_POST['nome_tabella'];
$nomi_campi = $_POST['nome_campo'];
$tipi_campi = $_POST['tipo_campo'];

$query = "CREATE TABLE $nome_tabella (id INT AUTO_INCREMENT PRIMARY KEY, ";

for ($i = 0; $i < count($nomi_campi); $i++) {
    $nome = $conn->real_escape_string($nomi_campi[$i]);
    $tipo = $tipi_campi[$i];

    $query .= "$nome $tipo";

    if ($i < count($nomi_campi) - 1) {
        $query .= ", ";
    }
}

$query .= ")";

if ($conn->query($query) === TRUE) {
    echo "<h3 style='color:green;'>Tabella creata con successo!</h3>";
} else {
    echo "<h3 style='color:red;'>Errore: " . $conn->error . "</h3>";
}

$conn->close();
?>
