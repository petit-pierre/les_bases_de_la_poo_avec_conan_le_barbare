<?php

declare(strict_types=1);

class Guerrier
{
    public int $force = 0;
    public int $agilite = 0;
    public int $intelligence = 0;

    public function potion_de_force(): int
    {
        return $this->force = $this->force + 5;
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

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Conan le Barbare avant de boire la potion de force</h2>
    <p>Force : <?php echo $conan->force ?></p>
    <p>Agilité : <?php echo $conan->agilite ?></p>
    <p>Intelligence : <?php echo $conan->intelligence ?></p>
    <br>
    <?php $conan->potion_de_force() ?>
    <h2>Conan le Barbare après la potion</h2>
    <p>Force : <?php echo $conan->force ?></p>
    <p>Agilité : <?php echo $conan->agilite ?></p>
    <p>Intelligence : <?php echo $conan->intelligence ?></p>
    <br>
    <h2>Red Sonja avant de boire la potion de force</h2>
    <p>Force : <?php echo $redSonja->force ?></p>
    <p>Agilité : <?php echo $redSonja->agilite ?></p>
    <p>Intelligence : <?php echo $redSonja->intelligence ?></p>
    <br>
    <?php $redSonja->potion_de_force() ?>
    <h2>Red Sonja après la potion</h2>
    <p>Force : <?php echo $redSonja->force ?></p>
    <p>Agilité : <?php echo $redSonja->agilite ?></p>
    <p>Intelligence : <?php echo $redSonja->intelligence ?></p>
</body>

</html>