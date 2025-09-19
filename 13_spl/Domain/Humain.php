<?php

namespace Domain;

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
