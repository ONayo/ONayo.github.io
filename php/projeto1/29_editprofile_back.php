<?php
session_start();
include_once('17_connection.php');

# pegar informações do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$nascimento = $_POST['nascimento'];
$genero = $_POST['genero'];
$senha = $_POST['senha'];
$foto = $_FILES['foto'];

$id = $_SESSION['id'];
echo($nome.$email.$nascimento.$genero);
# editar
$sql = "UPDATE contas SET 
nome = '$nome', 
email = '$email', 
nascimento = '$nascimento', 
genero = '$genero' 
WHERE ID = '$id'";
$conexao->query($sql);

header('Location: 26_profile.php?id='.$id);

?>