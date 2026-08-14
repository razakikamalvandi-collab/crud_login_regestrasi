<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function require_login(): void
{
    if (empty($_SESSION['logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

function current_user(): string
{
    return $_SESSION['username'] ?? 'User';
}

function current_role(): string
{
    return $_SESSION['role'] ?? 'user';
}

function is_admin(): bool
{
    return current_role() === 'admin';
}
