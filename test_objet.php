<?php
    include('vehicule.php');

    $voiture = new Vehicule('Mercedes CLK', 4, 250);
    $moto = new Vehicule('Honda CBR', 2, 280);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <?php
            echo "<p>La " . $moto->getNom() . $moto->detect() . "</p>";
            echo "<p>La " . $voiture->getNom() . $voiture->detect() . "</p>";
            echo $voiture->boost();
            echo "<p>" . $voiture->plusRapide($voiture, $moto) . "</p>";
        ?>
    </main>
</body>
</html>