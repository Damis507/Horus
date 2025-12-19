<?php
session_start();

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

header('Location: ' . BASE_DIR . '/paniers');
exit;
