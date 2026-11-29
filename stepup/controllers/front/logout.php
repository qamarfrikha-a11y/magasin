<?php
// CONTRÔLEUR : déconnexion du client
unset($_SESSION["client"]);
aller_a("index.php");
