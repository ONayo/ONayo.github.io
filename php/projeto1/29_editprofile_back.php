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

date_default_timezone_set('America/Sao_Paulo');
$data = new Datetime($nascimento);
$limiteantigo = (new Datetime())->modify('-110 years');
$limitenovo = (new Datetime())->modify('-10 years');
$hoje = new Datetime();

$sql = "SELECT * FROM contas WHERE email = '$email'";
$resultado_email = $conexao->query($sql);

if( empty($nome) ){
    $erros[] = 'No name <br>';
}
if ( strlen($nome) < 3 ){
    $erros[] = 'Small name <br>';
}
if( empty($email) ){
    $erros[] = 'No email <br>';
}
//if( $resultado_email->num_rows > 0){    $erros[] = 'This email have been used before <br>';}
if( empty($nascimento) ){
    $erros[] = 'No birth date <br>';
}
if( $data > $hoje){
    $erros[] = 'Imaginary date <br>';
}else if( $data > $limitenovo){
    $erros[] = 'Too young <br>';
}
if( $data < $limiteantigo){
    $erros[] = 'Too old <br>';
}

# editar

$sql = "SELECT * FROM contas WHERE ID = 'id'";
$resultado = $conexao->query($sql);
$usuario = $resultado->fetch_assoc();

 if( !password_verify($senha, $usuario['senha'])){

    echo($usuario['senha']);

 }else if( empty($erros) ){

    $sql = "UPDATE contas SET 
            nome = '$nome', 
            email = '$email', 
            nascimento = '$nascimento', 
            genero = '$genero' 
            WHERE ID = '$id'";
    $conexao->query($sql);

    header('Location: 26_profile.php?id='.$id);

 }else{

 }



?>