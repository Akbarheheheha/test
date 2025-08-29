<?php

$nameErr = $addresErr = "";
$name = $addres = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["name"])){
        $nameErr = "Nama harus di isi";
    }else{
        $name = $_POST["name"];
    }

    if($_EMPTY($_POST["address"])){
        $addresErr = "alamat harus di isi";
    }{
        $address = $_POST["address"];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php $_SERVER[PHP_SELF] ?>" METHOD="POST"></form>
    <h1></h1>
</body>
</html>