<?php require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$uid = (int) $_SESSION['user_id'];
$id = (int) ($_GET['id'] ?? 0);
$editing = $id > 0;
$data = ['title' => '', 'amount' => '', 'category' => 'Food', 'expense_date' => date('Y-m-d'), 'notes' => ''];
$errors = [];
if ($editing) {
    $q = db()->prepare('SELECT title,amount,category,expense_date,notes FROM expenses WHERE id=? AND user_id=?');
    $q->bind_param('ii', $id, $uid);
    $q->execute();
    $found = $q->get_result()->fetch_assoc();
    if (!$found) {
        http_response_code(404);
        exit('Expense not found.');
    }
    $data = $found;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = ['title' => trim($_POST['title'] ?? ''), 'amount' => trim($_POST['amount'] ?? ''), 'category' => $_POST['category'] ?? '', 'expense_date' => $_POST['expense_date'] ?? '', 'notes' => trim($_POST['notes'] ?? '')];
    if ($data['title'] === '' || mb_strlen($data['title']) > 120)
        $errors[] = 'Title is required and must be under 120 characters.';
    if (!is_numeric($data['amount']) || $data['amount'] <= 0)
        $errors[] = 'Amount must be a positive number.';
    if (!in_array($data['category'], ['Food', 'Transport', 'Shopping', 'Education', 'Healthcare', 'Others'], true))
        $errors[] = 'Choose a valid category.';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['expense_date']))
        $errors[] = 'Choose a valid date.';
    if (!$errors) {
        if ($editing) {
            $q = db()->prepare('UPDATE expenses SET title=?,amount=?,category=?,expense_date=?,notes=? WHERE id=? AND user_id=?');
            $q->bind_param('sdsssii', $data['title'], $data['amount'], $data['category'], $data['expense_date'], $data['notes'], $id, $uid);
        } else {
            $q = db()->prepare('INSERT INTO expenses(user_id,title,amount,category,expense_date,notes) VALUES(?,?,?,?,?,?)');
            $q->bind_param('isdsss', $uid, $data['title'], $data['amount'], $data['category'], $data['expense_date'], $data['notes']);
        }
        $q->execute();
        flash('success', $editing ? 'Expense updated.' : 'Expense added.');
        header('Location: expenses.php');
        exit;
    }
}
$title = $editing ? 'Edit expense' : 'Add expense';
require __DIR__ . '/../includes/header.php'; ?>
<div class="narrow">
    <div class="page-head">
        <div>
            <div class="eyebrow"><?= $editing ? 'UPDATE ENTRY' : 'NEW ENTRY' ?></div>
            <h1><?= $editing ? 'Edit expense' : 'Add an expense' ?></h1>
            <p class="muted">Keep the details simple and accurate.</p>
        </div><a href="expenses.php" class="btn ghost">Cancel</a>
    </div>
    <div class="panel form-panel"><?php if ($errors): ?>
            <div class="alert error">
                <ul><?php foreach ($errors as $x): ?>
                        <li><?= e($x) ?></li><?php endforeach; ?>
                </ul>
            </div><?php endif; ?>
        <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-grid"><label>What was it for?<input name="title" maxlength="120" required
                        value="<?= e($data['title']) ?>" placeholder="e.g. Lunch at campus"></label><label>Amount
                    (BDT)<input type="number" name="amount" step="0.01" min="0.01" required
                        value="<?= e($data['amount']) ?>" placeholder="0.00"></label><label>Category<select
                        name="category"
                        required><?php foreach (['Food', 'Transport', 'Shopping', 'Education', 'Healthcare', 'Others'] as $c): ?>
                            <option <?= $data['category'] === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
                    </select></label><label>Date<input type="date" name="expense_date" required
                        value="<?= e($data['expense_date']) ?>"></label><label class="full-field">Notes <span
                        class="muted">(optional)</span><textarea name="notes" maxlength="255" rows="4"
                        placeholder="Add a short note"><?= e($data['notes']) ?></textarea></label></div><button
                class="btn primary" type="submit"><?= $editing ? 'Save changes' : 'Save expense' ?></button>
        </form>
    </div>
</div><?php require __DIR__ . '/../includes/footer.php'; ?>