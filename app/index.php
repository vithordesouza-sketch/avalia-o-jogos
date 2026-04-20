<?php

$host = "db";
$user = "user";
$password = "user123";
$database = "jogos_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

/* ---------- API ---------- */

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $jogo_id = $_POST['jogo_id'];
    $usuario = $_POST['usuario'];
    $nota = $_POST['nota'];
    $comentario = $_POST['comentario'];

    $sql = "INSERT INTO avaliacoes
            (jogo_id, usuario, nota, comentario)
            VALUES
            ('$jogo_id', '$usuario', '$nota', '$comentario')";

    $conn->query($sql);
}

/* Buscar jogos */

$jogos = [];
$sql = "SELECT * FROM jogos";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $jogos[] = $row;
}

/* Buscar avaliações */

$avaliacoes = [];
$sql = "
SELECT avaliacoes.*, jogos.nome
FROM avaliacoes
JOIN jogos ON jogos.id = avaliacoes.jogo_id
ORDER BY avaliacoes.id DESC
";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $avaliacoes[] = $row;
}

$conn->close();

?>

<!DOCTYPE html>
<html>

<head>

<title>Avaliação de Jogos</title>

<style>

body {
    font-family: Arial;
    margin: 40px;
}

h1 {
    color: #333;
}

form {
    margin-bottom: 30px;
}

select, input, textarea {
    display: block;
    margin-bottom: 10px;
    padding: 5px;
    width: 300px;
}

button {
    padding: 10px;
    background-color: green;
    color: white;
    border: none;
}

.avaliacao {
    border: 1px solid #ccc;
    padding: 10px;
    margin-bottom: 10px;
}

</style>

</head>

<body>

<h1>🎮 Avaliação de Jogos</h1>

<h2>Nova Avaliação</h2>

<form method="POST">

<label>Jogo:</label>

<select name="jogo_id" required>

<?php foreach ($jogos as $jogo): ?>

<option value="<?php echo $jogo['id']; ?>">

<?php echo $jogo['nome']; ?>

</option>

<?php endforeach; ?>

</select>

<label>Seu Nome:</label>

<input type="text" name="usuario" required>

<label>Nota (0 a 10):</label>

<input type="number" name="nota" min="0" max="10" required>

<label>Comentário:</label>

<textarea name="comentario" required></textarea>

<button type="submit">

Enviar Avaliação

</button>

</form>

<h2>💬 Avaliações</h2>

<?php foreach ($avaliacoes as $avaliacao): ?>

<div class="avaliacao">

<strong>

<?php echo $avaliacao['usuario']; ?>

</strong>

avaliou

<strong>

<?php echo $avaliacao['nome']; ?>

</strong>

<br>

Nota: ⭐ <?php echo $avaliacao['nota']; ?>/10

<br><br>

<?php echo $avaliacao['comentario']; ?>

</div>

<?php endforeach; ?>

</body>

</html>