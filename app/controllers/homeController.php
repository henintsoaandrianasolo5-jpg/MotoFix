<?php
// CONTROLLER HOME //

require_once ROOT . '/app/models/avis.php';

function homeController()
{
    $avisValides = getAvisValides();

    require_once ROOT . '/views/home/acceuil.php';
}
