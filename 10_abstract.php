<?php

declare(strict_types=1);

abstract class Player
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
}

class Mage extends Player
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
final class MageDuChaos extends Mage
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana, protected int $malice)
    {
        parent::__construct($force, $agilite, $intelligence, $mana);
        parent::validate($malice) ?? $this->malice = $malice;
    }
    public function crochePied(): int
    {
        return rand(1, 6) + $this->malice + $this->mana;
    }
}
class Developpeur extends Player
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $code)
    {
        parent::__construct($force, $agilite, $intelligence);
        parent::validate($code) ?? $this->code = $code;
    }
    public function php(): int
    {
        return rand(1, 6) + $this->intelligence + $this->code;
    }
}
//$kevin = new Player(12, 16, 11);
$merlin = new Mage(5, 7, 18, 17);
$dragoMalefoy = new MageDuChaos(5, 7, 18, 17, 16);
$harouna = new Developpeur(10, 12, 14, 15);
?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Merlin</h2>
    <p>Envoie une boule de feu : <?php echo $merlin->bouleDeFeu() ?> Degats</p>
    <h2>Harouna</h2>
    <p>Bloque avec son firewall : <?php echo $harouna->php() ?> Degats</p>
    <h2>Drago Malefoy</h2>
    <p>Fait un croche-pied : <?php echo $dragoMalefoy->crochePied() ?> Degats</p>
</body>

</html>