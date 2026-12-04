<?php
$nombre = isset($_POST["txtNombre"])? $_POST["txtNombre"]: "";
if (isset($_POST["txtNombre"])) {
    # code...
    $nombre = $_POST["txtNombre"];

}else{
    $nombre="";
}
$email = isset($_POST["txtEmail"]) ? $_POST["txtEmail"]: "";
  
$telefono = $_POST["txtTelefono"] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <main class="container">
        <div class="campo">
            <label>Nombre: <?php echo $nombre?></label>
              </div>
            <div class="campo"><label>Email: <?php echo $email ?></label></div>
           <div class="campo"> <label>Telefono: <?php $telefono?></label></div>
      
    </main>
</body>
</html>
