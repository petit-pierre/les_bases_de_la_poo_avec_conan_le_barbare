<?php

namespace Domain\Guerriers;

class Guerrier extends \Humain
{
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $constitution)
    {
        parent::__construct($force, $agilite, $intelligence);
        parent::validate($constitution) ?? $this->constitution = $constitution;
    }
    public function bouleDeFeu(): int
    {
        return rand(1, 6) + $this->intelligence + $this->constitution;
    }
}
