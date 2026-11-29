<?php
require_once '../includes/config.php';
requireAdmin();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="campus-students-' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'NIC', 'Name', 'Username', 'Telephone', 'Course', 'Address', 'Registered At']);

$stmt = $conn->query("
    SELECT s.id, s.nic, s.name, u.username, s.telephone, s.course, s.address, s.created_at
    FROM students s
    LEFT JOIN users u ON u.id = s.user_id
    ORDER BY s.name ASC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['id'],
        $row['nic'],
        $row['name'],
        $row['username'] ?? '',
        $row['telephone'],
        $row['course'],
        $row['address'],
        $row['created_at'],
    ]);
}
fclose($output);
exit;
