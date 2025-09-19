<?php

namespace Domain\Mages;

class Mages extends \Domain\Humain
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
