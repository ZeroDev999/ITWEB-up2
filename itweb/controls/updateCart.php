<?php
session_start();

if (!isset($_POST['action']) || !isset($_POST['productId'])) {
    header('Location: ../cart.php');
    exit();
}

$action = $_POST['action'];
$productId = $_POST['productId'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Find the product in the cart
$found = false;
foreach ($_SESSION['cart'] as $index => $item) {
    if ($item['productId'] == $productId) {
        $found = true;
        switch ($action) {
            case 'increase':
                $_SESSION['cart'][$index]['quantity'] += 1;
                break;
            case 'decrease':
                $_SESSION['cart'][$index]['quantity'] -= 1;
                if ($_SESSION['cart'][$index]['quantity'] <= 0) {
                    array_splice($_SESSION['cart'], $index, 1);
                }
                break;
            case 'remove':
                array_splice($_SESSION['cart'], $index, 1);
                break;
        }
        break;
    }
}

// ถ้าเพิ่มสินค้าที่ไม่มีในตะกร้า (optionally, ไม่ต้องทำอะไร)

header('Location: ../cart.php');
exit();
