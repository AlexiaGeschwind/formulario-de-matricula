<?php
include("conexao.php");

// Recebendo os dados do formulário
$nome = $_POST['nome'] ?? '';
$data_nasc = $_POST['date_nasc'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$info_medicas = $_POST['info_medicas'] ?? '';
$cep = $_POST['cep'] ?? '';
$rua = $_POST['rua'] ?? '';
$numero = $_POST['number'] ?? '';
$cidade = $_POST['cidade'] ?? '';
$estado = $_POST['estado'] ?? '';
$responsavel = $_POST['guardian'] ?? '';
$telefone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$turno = $_POST['study-shift'] ?? '';
$esporte = $_POST['sports'] ?? '';

// Inserindo os dados no banco
$sql = "INSERT INTO matriculas 
(nome, data_nasc, sexo, info_medicas, cep, rua, numero, cidade, estado, responsavel, telefone, email, turno, esporte)
VALUES ('$nome', '$data_nasc', '$sexo', '$info_medicas', '$cep', '$rua', '$numero', '$cidade', '$estado', '$responsavel', '$telefone', '$email', '$turno', '$esporte')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Matrícula realizada com sucesso!</h2>";
    echo "<a href='index.html'>Voltar ao formulário</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
