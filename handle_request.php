<?php
require_once __DIR__ . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('incoming_requests.php');
}

$requestId = (int) ($_POST['request_id'] ?? 0);
$action = $_POST['action'] ?? '';
$user = currentUser();

$stmt = $pdo->prepare('SELECT r.id, r.donation_id FROM requests r JOIN donations d ON d.id = r.donation_id WHERE r.id = :request_id AND d.donor_id = :user_id LIMIT 1');
$stmt->execute([':request_id' => $requestId, ':user_id' => $user['id']]);
$request = $stmt->fetch();

if (!$request) {
    setFlash('error', 'That request could not be found.');
    redirect('incoming_requests.php');
}

switch ($action) {
    case 'approve':
        $pdo->prepare('UPDATE requests SET status = "approved" WHERE id = :request_id')->execute([':request_id' => $requestId]);
        $pdo->prepare('UPDATE donations SET status = "accepted" WHERE id = :donation_id')->execute([':donation_id' => $request['donation_id']]);
        setFlash('success', 'Request approved.');
        break;
    case 'reject':
        $pdo->prepare('UPDATE requests SET status = "rejected" WHERE id = :request_id')->execute([':request_id' => $requestId]);
        $pdo->prepare('UPDATE donations SET status = "available" WHERE id = :donation_id')->execute([':donation_id' => $request['donation_id']]);
        setFlash('success', 'Request rejected.');
        break;
    case 'complete':
        $pdo->prepare('UPDATE requests SET status = "completed" WHERE id = :request_id')->execute([':request_id' => $requestId]);
        $pdo->prepare('UPDATE donations SET status = "completed" WHERE id = :donation_id')->execute([':donation_id' => $request['donation_id']]);
        setFlash('success', 'Donation marked complete.');
        break;
    default:
        setFlash('error', 'Unknown action.');
}

redirect('incoming_requests.php');
