
<?php
// index.php : point d'entree de l'application
require_once __DIR__ . '/src/utils.php';

function main(): void
{
    echo afficherMessage("Bienvenue sur projet-php !");
}

main();
