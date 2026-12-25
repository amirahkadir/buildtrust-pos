<?php
header('Content-Type: application/json; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '12345678';
$db   = 'db_buildtrust_pos';

$conn = new mysqli($host, $user, $pass, $db, 3307);

if ($conn->connect_error) {
    echo json_encode(['ok' => false, 'error' => 'Koneksi database gagal: ' . $conn->connect_error]);
    exit;
}
$conn->set_charset('utf8mb4');

$action = $_GET['action'] ?? ($_POST['action'] ?? 'list_rooms');

// 1. Ambil daftar room / grup
if ($action === 'list_rooms') {
    $res = $conn->query("SELECT id, slug, name, description FROM chat_rooms ORDER BY id ASC");
    $rooms = [];
    while ($row = $res->fetch_assoc()) {
        $rooms[] = $row;
    }
    echo json_encode(['ok' => true, 'rooms' => $rooms]);
    exit;
}

// 2. Ambil pesan dalam 1 room
if ($action === 'get_messages') {
    $room_id = (int)($_GET['room_id'] ?? 1);
    $stmt = $conn->prepare("
        SELECT id, sender_name, sender_role, message, created_at
        FROM chat_messages
        WHERE room_id = ?
        ORDER BY id ASC
        LIMIT 100
    ");
    $stmt->bind_param('i', $room_id);
    $stmt->execute();
    $res = $stmt->get_result();

    $messages = [];
    while ($row = $res->fetch_assoc()) {
        $messages[] = $row;
    }
    $stmt->close();

    echo json_encode(['ok' => true, 'messages' => $messages]);
    exit;
}

// 3. Kirim pesan baru
if ($action === 'send_message' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $room_id     = (int)($input['room_id'] ?? 1);
    $sender_name = trim($input['sender_name'] ?? 'Pelanggan');
    $sender_role = $input['sender_role'] ?? 'customer';
    $message     = trim($input['message'] ?? '');

    $allowedRoles = ['customer', 'admin', 'owner', 'kasir'];
    if (!in_array($sender_role, $allowedRoles, true)) {
        $sender_role = 'customer';
    }

    if ($message === '') {
        echo json_encode(['ok' => false, 'error' => 'Pesan tidak boleh kosong']);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO chat_messages (room_id, sender_name, sender_role, message)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param('isss', $room_id, $sender_name, $sender_role, $message);
    $ok = $stmt->execute();
    $stmt->close();

    echo json_encode(['ok' => $ok]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Action tidak dikenali']);