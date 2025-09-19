<?php

declare(strict_types=1);

class Guerrier
{
   public int $force = 0;
   public int $agilite = 0;
   public int $intelligence; //j'ai ici volontairement omis l'initialisation afin de montrer que ce n'est pas obligatoire mais c'est une mauvaise pratique.
};

$conan = new Guerrier;
$conan->force = 10;
$conan->agilite = 5;
$conan->intelligence = 3;
//$conan->charisme = 2;

$redSonja = new Guerrier;
$redSonja->force = 14;
$redSonja->agilite = 16;
$redSonja->intelligence = 11;
?>

<!DOCTYPE html>
<html lang="fr">

<body>
   <h2>Conan le Barbare</h2>
   <p>Force : <?php echo $conan->force ?></p>
   <p>Agilité : <?php echo $conan->agilite ?></p>
   <p>Intelligence : <?php echo $conan->intelligence ?></p>
   <br>
   <h2>Red Sonja</h2>
   <p>Force : <?php echo $redSonja->force ?></p>
   <p>Agilité : <?php echo $redSonja->agilite ?></p>
   <p>Intelligence : <?php echo $redSonja->intelligence ?></p>
</body>

</html>