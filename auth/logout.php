<?php require_once __DIR__ . '/../includes/functions.php';
session_destroy();
go('auth/login.php');