<?php

namespace Domain\Guerriers;

class Guerriers extends \Domain\Humain
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $constitution)
    {
        parent::__construct($force, $agilite, $intelligence);
        parent::validate($constitution) ?? $this->constitution = $constitution;
    }
    public function attaque(): int
    {
        return rand(1, 6) + $this->intelligence + $this->constitution;
    }
}
