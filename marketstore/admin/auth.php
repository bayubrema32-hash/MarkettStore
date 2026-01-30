<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!in_array($_SESSION['user']['role'], ['admin','super_admin'])) {
    header("Location: ../auth/login.php");
    exit;
}
