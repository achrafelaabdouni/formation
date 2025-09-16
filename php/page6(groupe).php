<?php
$connection=new PDO("mysql:host=localhost;dbname=web","root","");
$aff="select*from perso";
$req=$connection->prepare($aff);
$req->execute();
$perso=$req->fetchALL(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>groupe</title>
    <link rel="stylesheet" href="..//css/page6.css">
</head>
<body>
    <header class="container">
        <h2 class="text-center py-5" >Groupe de Formation </h2>
    </header>
    <section >
<table>
<tr>
    <th>id</th>
    <th >Nom</th>
    <th >Prenom</th> 
    <th >Telephone</th>
    <th >Date de Naissance</th>
    <th >Adress</th>
    <th >Email</th>
    <th >formation</th>
</tr>
<?php foreach($perso as $c){?>
        <tr>
            <td><?php echo $c->id?></td>
            <td><?php echo $c->nom?></td>
            <td><?php echo $c->prenom?></td>
            <td><?php echo $c->tel?></td>
            <td><?php echo $c->dt?></td>
            <td><?php echo $c->adress?></td>
            <td><?php echo $c->email?></td>
            <td><?php echo $c->formation?></td>
        </tr>
        <?php }?>
</table>
    </section>
    <section class="py-5" >
   <a href="page2(connexion).php" class="btn d-flex justify-content-center align-items-center">SUPPRIMER</a>
  <a href="page7(modifierInscription).php" class="btn d-flex justify-content-center align-items-center">MODIFIER</a>
</section>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>