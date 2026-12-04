<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/stock_audit.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM blood_stock WHERE id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$stock = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$stock) {
    flash_set('error', 'Blood stock not found.');
    redirect('stock/stock.php');
}

$errors = [];
$reason = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $units = filter_input(INPUT_POST, 'units', FILTER_VALIDATE_INT);
    $reason = clean_text($_POST['reason'] ?? '');

    if (!csrf_valid()) {
        $errors[] = 'Invalid form submission. Please reload and try again.';
    }
    if ($units === false || $units === null || $units < 0) {
        $errors[] = 'Units must be zero or a positive number.';
    }
    if ($reason === '' || strlen($reason) > 255) {
        $errors[] = 'Reason is required and must be 255 characters or fewer.';
    }

    if (!$errors) {
        try {
            mysqli_begin_transaction($conn);

            // Lock the current stock row so concurrent updates cannot overwrite history.
            $stmt = mysqli_prepare($conn, 'SELECT blood_group, units FROM blood_stock WHERE id=? FOR UPDATE');
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if (!$current) {
                throw new RuntimeException('Blood stock not found.');
            }

            $old_units = (int)$current['units'];
            if ($units === $old_units) {
                throw new RuntimeException('Quantity is unchanged. Enter a different value.');
            }

            $stmt = mysqli_prepare($conn, 'UPDATE blood_stock SET units=? WHERE id=?');
            mysqli_stmt_bind_param($stmt, 'ii', $units, $id);
            if (!mysqli_stmt_execute($stmt)) {
                throw new RuntimeException('Stock update failed.');
            }

            record_stock_adjustment(
                $conn,
                $current['blood_group'],
                $old_units,
                $units,
                'Manual Update',
                $reason,
                (int)$_SESSION['admin_id']
            );

            mysqli_commit($conn);
            flash_set('success', 'Stock updated and history recorded.');
            redirect('stock/stock.php');
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            // Do not expose SQL errors or server paths on a public page.
            error_log('Stock update failed: ' . $e->getMessage());
            if ($e->getMessage() === 'Quantity is unchanged. Enter a different value.') {
                $errors[] = $e->getMessage();
            } else {
                $errors[] = 'Stock update could not be saved. Please try again.';
            }
        }
    }
}

require_once '../includes/header.php';
?>
<h2 class="page-title">Update Stock: <?php echo e($stock['blood_group']); ?></h2>
<?php foreach ($errors as $err) echo '<div class="alert alert-error">' . e($err) . '</div>'; ?>
<form method="POST" class="form-card">
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo e($id); ?>">
    <label>Units Available</label>
    <input type="number" min="0" name="units" value="<?php echo e($_POST['units'] ?? $stock['units']); ?>" required>
    <label>Reason for Adjustment</label>
    <textarea name="reason" rows="3" maxlength="255" required placeholder="e.g. Received 3 new units"><?php echo e($reason); ?></textarea>
    <button class="btn primary" type="submit">Update Stock</button>
    <a class="btn" href="<?php echo BASE_URL; ?>stock/stock.php">Cancel</a>
</form>
<?php require_once '../includes/footer.php'; ?>
