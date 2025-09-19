<?php

namespace Domain\Guerriers;

interface PaladinInterface
{
    use \Domain\Humain;
    public function __construct(protected int $force, protected int $agilite, protected int $intelligence, protected int $constitution);
    public function attaque(): int;
}
