<?php

namespace Domain\Guerriers;

class Gobelins
{
    use \Domain\Gobelins;
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $constitution)
    {
        self::validate($force) ?? $this->force = $force;
        self::validate($agilite) ?? $this->agilite = $agilite;
        self::validate($intelligence) ?? $this->intelligence = $intelligence;
        self::validate($constitution) ?? $this->constitution = $constitution;
    }
    public function attaque(): int
    {
        return rand(1, 6) + $this->intelligence + $this->constitution;
    }
}
