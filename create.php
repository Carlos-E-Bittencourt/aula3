<?php
    include 'db.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST['name'];
        $email = $_POST['email'];

        $sql = "INSERT INTO usuario (nome,email) VALUE ('$name', '$email')";

        if( $conn -> query($sql) == true){
            echo "Novo Registro criado com sucesso!";
        }else{
            echo "Erro " . $sql . "<br>". $conn->error;
        }
        $conn -> close();
    }



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Registros</title>
</head>
<body>

    <form method="POST" action="create.php">
        <label for="name">Nome: </label>
        <input type="text" name="name" require>
        <br>
        <br>
        <label for="email">Email: </label>
        <input type="text" name="email" require>
        <br>
        <br>
        <input type="submit" value="Adicionar">

        <a href="read.php"> Ver registros.</a>
    </form>
    
</body>
</html>
