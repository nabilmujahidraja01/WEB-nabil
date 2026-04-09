<?php
require_once 'functions.php';
requireLogin();
if ($_SESSION['role'] !== 'developer') {
    echo json_encode(['success' => false]);
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $dev_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM games WHERE id = ? AND developer_id = ?");
    $stmt->bind_param("ii", $id, $dev_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'game' => $row]);
        exit;
    }
}
echo json_encode(['success' => false]);
?>