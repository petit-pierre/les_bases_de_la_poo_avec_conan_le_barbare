<?php

declare(strict_types=1);

class Barbare
{
    public static int $gobelinsAneanti = 0;

    public static function validate(int $value): void
    {
        $value < 1 || $value > 20 ? trigger_error(
            'La valeur doit être comprise entre 1 et 20.',
            E_USER_ERROR
        ) : true;
    }
    public function __construct(private int $force, private int $agilite, private int $intelligence)

    {
        self::validate($force);
        self::validate($agilite);
        self::validate($intelligence);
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

$redSonja = new Barbare(12, 16, 11);

$conan = new Barbare(10, 5, 3);

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Red Sonja</h2>
    <p>Force : <?php echo $redSonja->getForce() ?></p>
    <p>Agilité : <?php echo $redSonja->getAgilite() ?></p>
    <p>Intelligence : <?php echo $redSonja->getIntelligence() ?></p>
    <hr>
    <h2>Conan</h2>
    <p>Force : <?php echo $conan->getForce() ?></p>
    <p>Agilité : <?php echo $conan->getAgilite() ?></p>
    <p>Intelligence : <?php echo $conan->getIntelligence() ?></p>
    <hr>
    <h2>Conan gagne un niveau ! (+1 en force)</h2>
    <?php $conan->setForce($conan->getForce() + 1); ?>
    <p>Force : <?php echo $conan->getForce() ?></p>
    <p>Agilité : <?php echo $conan->getAgilite() ?></p>
    <p>Intelligence : <?php echo $conan->getIntelligence() ?></p>
</body>

</html>