<?php
include_once('17_connection.php');
include_once('25_headerinfo.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/0/85.png">
</head>
<body>

    <?php 
    include_once('24_header.php');
    ?>

    <form action="31_chpa_back.php" method="POST" enctype="multipart/form-data">
        <h2>Edit Your Account</h2>
        <span>Current password</span> 
        <input type="text" name="nome" value="<?= $usuario[''] ?>"> <br>
        <span>New password</span>
        <input type="email" name="email" value="<?= $usuario[''] ?>"> <br>
        <span>New password confirmation</span> 
        <input type="date" name="nascimento" value="<?= $usuario[''] ?>"> <br>
        <button type="submit">Change</button>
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