 <?php
    $umurErr = $namaErr = $addressErr = "";
    $umur = $nama = $address = "";

    function validation($data): string
    {
        $data = htmlspecialchars(string: $data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST["nama"]) || strlen($_POST["nama"]) <= 5) {
            $namaErr = "*nama harus lebih dari 5 karakter";
        } else {
            $nama = $_POST["nama"];
        }

        if (empty($_POST["address"]) || strlen($_POST["address"]) <= 10) {
            $addressErr = "*Alamat harus diisi minimal 10 karakter";
        } else {
            $address = $_POST["address"];
        }

        if (empty($_POST["umur"])) {
            $umurErr = "Umur harus diisi";
        } elseif (!is_numeric($_POST["umur"])) {
            $umurErr = "Umur harus berupa angka";
        } elseif ((int)$_POST["umur"] < 10) {
            $umurErr = "*Umur minimal harus 10 tahun";
        } else {
            $umur = $_POST["umur"];
        }
    }
    ?>

 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
 </head>

 <style>
     body {
        font-family: "poppins";
        font-size: small;
         text-align: center;
     }

     .err {
         color: red;
     }

     form {
         height: 300px;
         width: 300px;
         border: 2px solid black;
         border-radius: 10px;
         padding: 10px;
         transition: 300ms ease-in-out;
     }

     .container-form {
         display: flex;
         justify-content: center;

     }

     form:hover {
         transform: translateY(-3px);
         box-shadow: 0 0 10px#667eea, 0 0 20px #667eea, 0 0 40px;
        
     }
     input{
        border: none;
        border-bottom: 1.5px solid black;
        width: 90%;
        outline: none;
     }
     .btn{
        height: 40px;
        width: 100px;
        border-radius: 20px;
        transition: 300ms ease-in;
        border: none;
        border-bottom: 1px solid black;
        transform: translateY(15px);
        
     }
     .btn:hover{
        transform: translateY(-15px);
        box-shadow: 0 0 20px #667eea ;
     }
 </style>

 <body>
     <div class="container-form">

         <form action="<?php $_SERVER["PHP_SELF"]; ?>" method="post">
             <h1>Form</h1>
             <br>
             <input placeholder="masukan nama" type="text" name="nama" value="<?php echo $nama ?>">
             <br> <span class="err"> <?php echo $namaErr ?> </span>
             <br><br>
             <input placeholder="masukan alamat" type="text" name="address" value="<?php echo $address ?>">
             <br><span class="err"> <?php echo $addressErr ?> </span>
             <br><br>
             <input placeholder="masukan umur" type="number" name="umur" value="<?php echo $umur; ?>">
             <br><span class="err"> <?php echo $umurErr ?> </span>
             <br><br>
             <button class="btn" onsubmit="sdhClick()" type="submit">submit</button>
         </form>
     </div>
     <hr>
     <br><br>
     <h1>Output</h1>
     <p>Nama: <?php echo $nama ?> </p>
     <p>Alamat: <?php echo $address ?> </p>
     <p>umur: <?php echo $umur ?> </p>

 </body>

 </html>