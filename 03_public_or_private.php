<?php

declare(strict_types=1);

class Guerrier
{
    private string $metier = "Guerrier";
    public int $force = 0;
    public int $agilite = 0;
    public int $intelligence = 0;

    public function metier(): string
    {
        return $this->metier;
    }
};

$conan = new Guerrier;
$conan->force = 10;
$conan->agilite = 5;
$conan->intelligence = 3;

$redSonja = new Guerrier;
$redSonja->force = 14;
$redSonja->agilite = 16;
$redSonja->intelligence = 11;
//$redSonja->metier = "développeur web";  Erreur car la propriété est privée

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Conan le Barbare est un <?php echo $conan->metier() ?></h2>
    <p>Force : <?php echo $conan->force ?></p>
    <p>Agilité : <?php echo $conan->agilite ?></p>
    <p>Intelligence : <?php echo $conan->intelligence ?></p>
    <br>
    <h2>Red Sonja est un <?php echo $redSonja->metier() ?></h2>
    <p>Force : <?php echo $redSonja->force ?></p>
    <p>Agilité : <?php echo $redSonja->agilite ?></p>
    <p>Intelligence : <?php echo $redSonja->intelligence ?></p>
    <br>
</body>

</html>