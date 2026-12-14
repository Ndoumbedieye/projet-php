
<?php
// src/utils.php : fonctions reutilisables du projet

// Retourne un titre HTML securise
function afficherMessage(string $message): string
{
    return "<h1>" . htmlspecialchars($message) . "</h1>";
}
