<?php
$connection=new PDO("mysql:host=localhost;dbname=web","root","");
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $reqSup="delete from perso where id=:id";
    $objSup=$connection->prepare($reqSup);
    $objSup->execute(params:[":id"=>$id]);
}


?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <meta charset="UTF-8">
    <title>conexion</title>
   <link rel="stylesheet" href="../css/page2.css">
</head>
<body >
<div>

     <h2 class="text-center">Supprimer</h2>
        <form class="">
        <input  type="number" placeholder="Entrer votre id" name="id"><br>
        <input  type="submit" value="Confirmer">
        <input  type="reset" value="Annuler" >
    
</form>
</div>



































































    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>