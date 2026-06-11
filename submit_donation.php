<?php
require_once __DIR__ . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create_donation.php');
    exit;
}

$user = currentUser();
$foodItem = trim($_POST['food_item'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$expiryTime = trim($_POST['expiry_time'] ?? '');
$pickupAddress = trim($_POST['pickup_address'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($foodItem === '' || $quantity === '' || $expiryTime === '' || $pickupAddress === '' || $phone === '') {
    setFlash('error', 'Please fill in all required donation fields.');
    header('Location: create_donation.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO donations (donor_id, food_item, quantity, expiry_time, pickup_address, phone, description) VALUES (:donor_id, :food_item, :quantity, :expiry_time, :pickup_address, :phone, :description)');
$stmt->execute([
    ':donor_id' => $user['id'],
    ':food_item' => $foodItem,
    ':quantity' => $quantity,
    ':expiry_time' => $expiryTime,
    ':pickup_address' => $pickupAddress,
    ':phone' => $phone,
    ':description' => $description,
]);

setFlash('success', 'Donation created and published to the community feed.');
header('Location: track_donations.php');
exit;
