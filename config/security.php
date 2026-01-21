<?php
session_start();

function isLogin() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function clean($data) {
    return htmlspecialchars(trim($data));
}
