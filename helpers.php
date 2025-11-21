<?php
// helpers.php

// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengecek apakah user sudah login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Jika belum login → redirect
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Flash message helper
function flash($name = '', $message = '') {
    if (!empty($name) && !empty($message)) {
        $_SESSION['flash'][$name] = $message;
        return;
    }

    if (!empty($name) && isset($_SESSION['flash'][$name])) {
        $msg = $_SESSION['flash'][$name];
        unset($_SESSION['flash'][$name]);
        return $msg;
    }

    return null;
}