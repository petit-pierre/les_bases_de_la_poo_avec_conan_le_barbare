<?php

namespace Domain\Guerriers;

final class Chaos extends Guerriers
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana, protected int $malice)
    {
        parent::__construct($force, $agilite, $intelligence, $mana);
        parent::validate($malice) ?? $this->malice = $malice;
    }
    public function crochePied(): int
    {
        return rand(1, 6) + $this->malice + $this->force;
    }
}
