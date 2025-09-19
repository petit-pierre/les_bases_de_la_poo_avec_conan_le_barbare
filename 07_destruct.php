<?php

declare(strict_types=1);

class Barbare
{
    public static int $gobelinsAneanti = 92;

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
    public function __destruct()
    {
        self::$gobelinsAneanti++;
    }
};

$redSonja = new Barbare(12, 16, 11);

?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <p>Nombre de gobelins anéantis : <?php echo Barbare::$gobelinsAneanti ?></p>
    <h2>Red Sonja est tuée au combat</h2>
    <?php unset($redSonja); ?>
    <p>Nombre de gobelins anéantis : <?php echo Barbare::$gobelinsAneanti ?></p>
</body>

</html>