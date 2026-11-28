<?php
include_once('17_connection.php');
include_once('25_headerinfo.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/0/85.png">
</head>
<body>

    <?php 
    include_once('24_header.php');
    ?>

    <form action="29_editprofile_back.php" method="POST" enctype="multipart/form-data">
        <h2>Edit Your Account</h2>
        <span>name</span> 
        <input type="text" name="nome" value="<?= $usuario['nome'] ?>"> <br>
        <span>email</span>
        <input type="email" name="email" value="<?= $usuario['email'] ?>"> <br>
        <span>birthday</span> 
        <input type="date" name="nascimento" value="<?= $usuario['nascimento'] ?>"> <br>
        <span>genre</span>
        <select name="genero" id="">
            <option value="0" <?= $usuario['genero'] == 0 ? "selected" : "" ?>>do not say</option>
            <option value="1" <?= $usuario['genero'] == 1 ? "selected" : "" ?>>masculine</option>
            <option value="2" <?= $usuario['genero'] == 2 ? "selected" : "" ?>>feminine</option>
            <option value="3" <?= $usuario['genero'] == 3 ? "selected" : "" ?>>other</option>
        </select> <br>
        <span>profile picture</span>
        <input type="file" name="foto" accept="image/*" value="<?= $usuario['foto'] ?>"> <br>
        <span>current password</span>
        <input type="password" name="senha">
        <button type="submit">Edit</button>
    </form>

    <div class="errorbox">
        <?php
            if(isset($_SESSION['erros'])){
                foreach($_SESSION['erros'] as $erro){
                    echo('<p>'.$erro.'</p>');
                }
            }
            unset($_SESSION['erros']);
            unset($_SESSION['old']);
        ?>
    </div>

</body>
</html>