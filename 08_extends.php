<?php

declare(strict_types=1);

class Humain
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
    public function displayDescription(): string
    {
        return "Kevin n'est qu'un humain, il n'a pas de mana.";
    }
}

class Mage extends Humain
{
    public function __construct(private int $force, private int $agilite, private int $intelligence, public int $mana)
    {
        parent::__construct($force, $agilite, $intelligence);
        parent::validate($mana) ?? $this->mana = $mana;
    }

    public function getMana(): int
    {
        return $this->mana;
    }

    public function setMana(int $mana): void
    {
        parent::validate($mana) ?? $this->mana = $mana;
    }
    public function displayDescription(): string
    {
        return "Attention, une boule de feu !";
    }
}
$kevin = new Humain(12, 16, 11);
$merlin = new Mage(5, 7, 18, 17);
?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Kevin</h2>
    <p>Force : <?php echo $kevin->getForce() ?></p>
    <p>Agilité : <?php echo $kevin->getAgilite() ?></p>
    <p>Intelligence : <?php echo $kevin->getIntelligence() ?></p>
    <p><?php echo $kevin->displayDescription() ?></p>
    <hr>
    <h2>Merlin</h2>
    <p>Force : <?php echo $merlin->getForce() ?></p>
    <p>Agilité : <?php echo $merlin->getAgilite() ?></p>
    <p>Intelligence : <?php echo $merlin->getIntelligence() ?></p>
    <p>Mana : <?php echo $merlin->getMana() ?></p>
    <p><?php echo $merlin->displayDescription() ?></p>
</body>

</html>