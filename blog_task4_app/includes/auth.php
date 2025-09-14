<?php
function requireRole(array $roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        header("Location: unauthorized.php");
        exit;
    }
}
