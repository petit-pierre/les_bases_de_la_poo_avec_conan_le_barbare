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
    <p>Un Paladin et un Chaman vont bientot rejoindre l'equipe dans le combat de Conan contre les gobelins mais le developpeur n'a pas encore implementé ces classes, il a cependant deja prévu leur structure grace à des interfaces.</p>
</body>

</html>