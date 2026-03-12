<?php
session_start();
session_destroy();
header('Location: ' . '../index.php?msg=deconnecte');
// Si à la racine :
// header('Location: index.php?msg=deconnecte');
exit;
