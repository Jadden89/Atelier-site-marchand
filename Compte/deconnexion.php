<?php

session_start();

require_once "../header.php";

session_unset();

session_destroy();

header("Location: connexion.php");
exit;
