<?php
// Fichier: c:\laragon\www\TJ Market\admin_logout.php

// Démarrer la session pour pouvoir la détruire
session_start();

// Détruire la session
session_destroy();

// Rediriger vers la page de connexion de l'admin
header('Location: admin_login.html');
exit;