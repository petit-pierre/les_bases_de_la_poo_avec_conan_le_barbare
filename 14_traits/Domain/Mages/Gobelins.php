<?php

namespace Domain\Mages;

class Gobelins
{
    use \Domain\Gobelins;
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana)
    {
        self::validate($force) ?? $this->force = $force;
        self::validate($agilite) ?? $this->agilite = $agilite;
        self::validate($intelligence) ?? $this->intelligence = $intelligence;
        self::validate($mana) ?? $this->mana = $mana;
    }
    public function bouleDeFeu(): int
    {
        return rand(1, 6) + $this->intelligence + $this->mana;
    }
}
