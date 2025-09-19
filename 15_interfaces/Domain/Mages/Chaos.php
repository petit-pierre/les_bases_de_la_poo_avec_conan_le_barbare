<?php

namespace Domain\Mages;

final class Chaos extends Mages
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana, protected int $malice)
    {
        parent::__construct($force, $agilite, $intelligence, $mana);
        parent::validate($malice) ?? $this->malice = $malice;
    }
    public function rireDiabolique(): int
    {
        return rand(1, 6) + $this->malice + $this->mana;
    }
}
