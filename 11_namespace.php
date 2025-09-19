<?php

declare(strict_types=1);

namespace {
    abstract class Humain
    {
        public static int $gobelinsAneanti = 0;

        public static function validate(int $value): void
        {
            $value < 1 || $value > 20 ? trigger_error(
                'La valeur doit être comprise entre 1 et 20.',
                E_USER_ERROR
            ) : true;
        }
        public function __construct(protected int $force, protected int $agilite, protected int $intelligence)

        {
            self::validate($force);
            self::validate($agilite);
            self::validate($intelligence);
        }
    }
}

namespace Mage {

    class Mage extends \Humain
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
}

namespace Guerrier {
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

    final class Chaos extends Guerrier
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
}

namespace {
    $dragoMalefoy = new Mage\Chaos(5, 7, 18, 17, 16);
    $darkVador = new Guerrier\Chaos(15, 7, 18, 17, 16);
    echo "<!DOCTYPE html><html><body>";
    echo "Dark Vador fait un croche-pied et inflige " . $darkVador->crochePied() . " dégâts.<br>";
    echo "Drago Malefoy fait un rire diabolique et inflige " . $dragoMalefoy->rireDiabolique() . " dégâts.";
    echo "</body></html>";
}
