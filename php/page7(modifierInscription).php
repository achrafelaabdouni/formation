<?php
$connection=new PDO("mysql:host=localhost;dbname=web","root","");
    if(isset($_GET["id"])&& isset($_GET["nom"]) && isset($_GET["prenom"])&& isset($_GET["tel"])&& isset($_GET["dt"])&& isset($_GET["adress"])&& isset($_GET["email"])&&isset($_GET["formation"])){
        $id=$_GET["id"];
        $nom=$_GET["nom"];
        $prenom=$_GET["prenom"];
        $tel=$_GET["tel"];
        $dt=$_GET["dt"];
        $adress=$_GET["adress"]; 
        $email=$_GET["email"];
        $formation=$_GET["formation"];
        $reqMod="update perso set nom=:nom, prenom=:prenom, tel=:tel, dt=:dt, adress=:adress, email=:email, formation=:formation where id=:id" ;
        $objMod=$connection->prepare($reqMod);
        $objMod->execute(params:[":id"=>$id,":nom"=>$nom, ":prenom"=>$prenom, ":tel"=>$tel,":dt"=>$dt,":adress"=>$adress,":email"=>$email,":formation"=>$formation]);
    }
           
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>inscription</title>
    <link rel="stylesheet" href="../css/page3.css">
</head>
<body>  
    <header class="container">
        <h2 class="text-center py-3">Inscription</h2>
    </header>
    <section>
    <form class="m-3">
    <input type="number"placeholder="Entrer votre id" name="id"> 
    <input type="text" placeholder="Entrer votre Nom" name="nom">
    <input type="text" placeholder="Entrer votre Prenom" name="prenom"> <br>
    <input type="number" placeholder="Entrer votre numero" name="tel"> <br>
    <input type="date" placeholder="Date de Natissance" name="dt"> <br>
    <textarea placeholder="adress" name="adress"></textarea> <br>
    <input type="email" placeholder="entrer vore email" name="email"> <br>
    <input type="text" placeholder="entrer vore formation" name="formation"> <br>
    <input class="ac" type="submit" value="valider">
    <input class="ac" type="reset" value="renitialiser">
    </form>

</section>
<footer class="text-center py-1">
   <p> &copy; Merci pour votre visite</p>
</footer>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>