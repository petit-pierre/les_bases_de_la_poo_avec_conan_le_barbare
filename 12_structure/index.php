<?php

declare(strict_types=1);
require_once('Domain/Guerriers/Chaos.php');
require_once('Domain/Mages/Chaos.php');

abstract class Humain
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



$darkVador = new Domain\Guerriers\Chaos(15, 7, 18, 17, 16);
$dragoMalefoy = new Domain\Mages\Chaos(5, 7, 18, 17, 16);


?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Dark Vador</h2>
    <p>fait un croche-pied et inflige <?php echo $darkVador->crochePied() ?> dégâts.</p>
    <h2>Drago Malefoy</h2>
    <p>fait un rire diabolique et inflige <?php echo $dragoMalefoy->rireDiabolique() ?> dégâts.</p>
</body>

</html>