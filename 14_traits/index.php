<?php

declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

$conan = new Domain\Guerriers\Guerriers(15, 7, 18, 17);
$doby = new Domain\Mages\Gobelins(5, 7, 11, 9);


?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Conan</h2>
    <p>parcours le donjon avec bravoure.</p>
    <h2>Doby</h2>
    <p>un mage gobelin survient, il attaque avec un sort et inflige <?php echo $doby->bouleDeFeu() ?> dégâts.</p>
    <h2>Conan</h2>
    <p>se defend, attaque avec son epee et inflige <?php echo $conan->attaque() ?> dégâts.</p>
    <h2>Doby</h2>
    <span>appelle un autre gobelin pour l'aider qui inflige</span>
    <?php $nouveauGobelin = $doby->appelUnAutreGobelin(); ?>
    <span><?php echo $nouveauGobelin->attaque(); ?></span><span> dégâts.</span>
</body>

</html>