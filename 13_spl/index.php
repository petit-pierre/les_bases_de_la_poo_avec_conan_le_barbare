<?php

declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

$darkVador = new Domain\Guerriers\Chaos(15, 7, 18, 17, 16);
$dragoMalefoy = new Domain\Mages\Chaos(5, 7, 18, 17, 16);


?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h2>Dark Vador</h2>
    <p>fait un croche-pied et inflige <?php echo $darkVador->crochePied() ?> dégâts.</p>
    <h2>Drago Malefoy</h2>
    <p>fait un rire diabolique et inflige <?php echo $dragoMalefoy->rireDiabolique() ?> dégâts.</p>
</body>

</html>