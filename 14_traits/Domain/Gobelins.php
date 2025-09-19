<?php

namespace Domain;

trait Gobelins
{
    public static int $humainAneanti = 0;

    public static function validate(int $value): void
    {
        $value < 1 || $value > 12 ? trigger_error(
            'La valeur doit être comprise entre 1 et 12.',
            E_USER_ERROR
        ) : true;
    }
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence)

    {
        self::validate($force);
        self::validate($agilite);
        self::validate($intelligence);
    }
    public function appelUnAutreGobelin(): \Domain\Guerriers\Gobelins
    {
        return new \Domain\Guerriers\Gobelins(rand(1, 12), rand(1, 12), rand(1, 12), rand(1, 12));
    }
}
