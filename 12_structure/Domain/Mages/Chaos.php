<?php

namespace Domain\Mages;

require_once('Domain/Mages/Mages.php');

final class Chaos extends Mage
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
