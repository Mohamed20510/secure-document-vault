<?php
require_once 'includes/security.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$doc = $stmt->fetch();

if ($doc) {
    $data = decryptDocument(file_get_contents("uploads/".$doc['encrypted_name']), $doc['iv']);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $doc['file_name'] . '"');
    echo $data;
}