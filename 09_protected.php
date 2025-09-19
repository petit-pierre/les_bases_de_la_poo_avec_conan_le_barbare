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
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence)

    {
        self::validate($force);
        self::validate($agilite);
        self::validate($intelligence);
    }
    public function coupDePoing(): int
    {
        return rand(1, 6) + $this->force;
    }
}

class Mage extends Humain
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana)
    {
        parent::__construct($force, $agilite, $intelligence);
        parent::validate($mana) ?? $this->mana = $mana;
    }
    public function bouleDeFeu(): int
    {
        return rand(1, 6) + $this->intelligence + $this->mana;
    }
}
$kevin = new Humain(12, 16, 11);
$merlin = new Mage(5, 7, 18, 17);
?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Kevin</h2>
    <p>Donne un coup de poing : <?php echo $kevin->coupDePoing() ?> Degats</p>
    <h2>Merlin</h2>
    <p>Envoie une boule de feu : <?php echo $merlin->bouleDeFeu() ?> Degats</p>
</body>

</html>