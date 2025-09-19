<?php

declare(strict_types=1);

class Guerrier
{
    private int $force = 1;
    private int $agilite = 1;
    private int $intelligence = 1;

    public function setForce(int $force): void
    {
        if ($force < 1) {
            trigger_error(
                'La force est trop faible. (min 1)',
                E_USER_ERROR
            );
        } elseif ($force > 20) {
            trigger_error(
                'La force est trop élevée. (max 20)',
                E_USER_ERROR
            );
        }
        $this->force = $force;
    }
    public function setAgilite(int $agilite): void
    {
        if ($agilite < 1) {
            trigger_error(
                'L\'agilité est trop faible. (min 1)',
                E_USER_ERROR
            );
        } elseif ($agilite > 20) {
            trigger_error(
                'L\'agilité est trop élevée. (max 20)',
                E_USER_ERROR
            );
        }
        $this->agilite = $agilite;
    }
    public function setIntelligence(int $intelligence): void
    {
        if ($intelligence < 1) {
            trigger_error(
                'L\'intelligence est trop faible. (min 1)',
                E_USER_ERROR
            );
        } elseif ($intelligence > 20) {
            trigger_error(
                'L\'intelligence est trop élevée. (max 20)',
                E_USER_ERROR
            );
        }
        $this->intelligence = $intelligence;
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
$redSonja->force = 14; // déclenche une erreur
$redSonja->agilite = 16; // déclenche une erreur
$redSonja->intelligence = 11; // déclenche une erreur
$redSonja->setForce(25); // déclenche une erreur
$redSonja->setForce(-2); // déclenche une erreur
$redSonja->setForce(12); // OK
$redSonja->setAgilite(16); // OK
$redSonja->setIntelligence(11); // OK

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Red Sonja</h2>
    <p>Force : <?php echo $redSonja->getForce() ?></p>
    <p>Agilité : <?php echo $redSonja->getAgilite() ?></p>
    <p>Intelligence : <?php echo $redSonja->getIntelligence() ?></p>
    <br>
</body>

</html>