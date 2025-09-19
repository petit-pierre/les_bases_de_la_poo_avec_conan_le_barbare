<?php

namespace Domain\Mages;

interface ChamanInterface
{
    use \Domain\Humain;
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $mana);
    public function soin(): int;
}
