<?php require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$uid = (int) $_SESSION['user_id'];
$q = db()->prepare('DELETE FROM expenses WHERE id=? AND user_id=?');
$q->bind_param('ii', $id, $uid);
$q->execute();
flash('success', $q->affected_rows ? 'Expense deleted.' : 'Expense not found.');
header('Location: expenses.php');
exit;