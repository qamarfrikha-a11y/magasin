<?php
// CONTRÔLEUR ADMIN : déconnexion
unset($_SESSION["admin"]);
aller_a("index.php?page=login");
