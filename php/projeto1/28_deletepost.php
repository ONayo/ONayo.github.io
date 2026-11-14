<?php

include_once('17_connection.php');

// pegar o id do post do banco
$id = $_GET['id'];
// montar o comando de deletar
$sql = "DELETE FROM posts WHERE ID = $id";
// executar o comando
$conexao->query($sql);
// devolver para a página
header('Location: 23_forum.php');
?>