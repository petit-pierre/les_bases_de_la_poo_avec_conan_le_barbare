<?php

declare(strict_types=1);

class Guerrier
{
    private int $force = 1;
    private int $agilite = 1;
    private int $intelligence = 1;
    public static int $gobelinsAneanti = 0;

    public static function validate(int $value): void
    {
        $value < 1 || $value > 20 ? trigger_error(
            'La valeur doit être comprise entre 1 et 20.',
            E_USER_ERROR
        ) : true;
    }

    public function setForce(int $force): void
    {
        self::validate($force) ?? $this->force = $force;
    }
    public function setAgilite(int $agilite): void
    {
        self::validate($agilite) ?? $this->agilite = $agilite;
    }
    public function setIntelligence(int $intelligence): void
    {
        self::validate($intelligence) ?? $this->intelligence = $intelligence;
    }
    public function getForce(): int
    {
        return $this->force;
    }
    public function getAgilite(): int
    {
        return $this->agilite;
    }
    public function getIntelligence(): int
    {
        return $this->intelligence;
    }
};

$redSonja = new Guerrier;
$redSonja->setForce(12);
$redSonja->setAgilite(16);
$redSonja->setIntelligence(11);

$conan = new Guerrier;
$conan->setForce(18);
$conan->setAgilite(10);
$conan->setIntelligence(2);

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Red Sonja</h2>
    <p>Force : <?php echo $redSonja->getForce() ?></p>
    <p>Agilité : <?php echo $redSonja->getAgilite() ?></p>
    <p>Intelligence : <?php echo $redSonja->getIntelligence() ?></p>
    <p>Gobelins anéantis par l'equipe de guerriers : <?php echo Guerrier::$gobelinsAneanti ?></p>
    <hr>
    <p>Après une rude bataille, Red Sonja a anéanti 3 gobelins...</p>
    <?php Guerrier::$gobelinsAneanti += 3 ?>
    <h2>Red Sonja</h2>
    <p>Force : <?php echo $redSonja->getForce() ?></p>
    <p>Agilité : <?php echo $redSonja->getAgilite() ?></p>
    <p>Intelligence : <?php echo $redSonja->getIntelligence() ?></p>
    <p>Gobelins anéantis par l'equipe de guerriers : <?php echo Guerrier::$gobelinsAneanti ?></p>
    <hr>
    <p>Après une autre rude bataille, Conan en tue 3 de plus...</p>
    <?php $conan::$gobelinsAneanti += 3 ?>
    <h2>Conan</h2>
    <p>Force : <?php echo $conan->getForce() ?></p>
    <p>Agilité : <?php echo $conan->getAgilite() ?></p>
    <p>Intelligence : <?php echo $conan->getIntelligence() ?></p>
    <p>Gobelins anéantis par l'equipe de guerriers : <?php echo $conan::$gobelinsAneanti ?></p>
</body>

</html>