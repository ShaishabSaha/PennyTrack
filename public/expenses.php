<?php require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$title = 'All expenses';
$uid = (int) $_SESSION['user_id'];
$category = $_GET['category'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$sql = 'SELECT * FROM expenses WHERE user_id=?';
$types = 'i';
$params = [$uid];
if (in_array($category, ['Food', 'Transport', 'Shopping', 'Education', 'Healthcare', 'Others'], true)) {
    $sql .= ' AND category=?';
    $types .= 's';
    $params[] = $category;
}
if ($from && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $sql .= ' AND expense_date>=?';
    $types .= 's';
    $params[] = $from;
}
if ($to && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $sql .= ' AND expense_date<=?';
    $types .= 's';
    $params[] = $to;
}
$sql .= ' ORDER BY expense_date DESC,id DESC';
$stmt = db()->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$rows = $stmt->get_result();
require __DIR__ . '/../includes/header.php'; ?>
<div class="page-head">
    <div>
        <div class="eyebrow">LEDGER</div>
        <h1>All expenses</h1>
        <p class="muted">Filter your personal transaction history.</p>
    </div><a class="btn primary" href="expense_form.php">+ Add expense</a>
</div>
<form class="filter-bar" method="get"><select name="category">
        <option value="">All categories</option>
        <?php foreach (['Food', 'Transport', 'Shopping', 'Education', 'Healthcare', 'Others'] as $c): ?>
            <option <?= $category === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
    </select><input type="date" name="from" value="<?= e($from) ?>" aria-label="From date"><input type="date" name="to"
        value="<?= e($to) ?>" aria-label="To date"><button class="btn secondary">Filter</button><a class="btn ghost"
        href="expenses.php">Reset</a></form>
<div class="panel table-panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Expense</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th class="right">Actions</th>
                </tr>
            </thead>
            <tbody><?php if (!$rows->num_rows): ?>
                    <tr>
                        <td colspan="5" class="empty">No matching expenses.</td>
                    </tr><?php else:
                while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($r['expense_date'])) ?></td>
                            <td><strong><?= e($r['title']) ?></strong><?php if ($r['notes']): ?><small><?= e($r['notes']) ?></small><?php endif; ?>
                            </td>
                            <td><span class="pill"><?= e($r['category']) ?></span></td>
                            <td class="money">৳<?= number_format($r['amount'], 2) ?></td>
                            <td class="right actions"><a href="expense_form.php?id=<?= $r['id'] ?>">Edit</a>
                                <form method="post" action="delete_expense.php"
                                    onsubmit="return confirm('Delete this expense?');"><input type="hidden" name="csrf"
                                        value="<?= e(csrf_token()) ?>"><input type="hidden" name="id"
                                        value="<?= $r['id'] ?>"><button>Delete</button></form>
                            </td>
                        </tr><?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div><?php require __DIR__ . '/../includes/footer.php'; ?>