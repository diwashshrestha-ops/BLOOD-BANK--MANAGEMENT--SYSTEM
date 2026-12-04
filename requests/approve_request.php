<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/stock_audit.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_set('error', 'Invalid request method.');
    redirect('requests/admin_requests.php');
}

if (!csrf_valid()) {
    flash_set('error', 'Invalid form submission. Please reload and try again.');
    redirect('requests/admin_requests.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    flash_set('error', 'Invalid request id.');
    redirect('requests/admin_requests.php');
}

mysqli_begin_transaction($conn);
try {
    // Lock the pending request to prevent duplicate approval.
    $stmt = mysqli_prepare($conn, "SELECT * FROM blood_requests WHERE id = ? AND status = 'Pending' FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $req = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$req) {
        throw new RuntimeException('Pending request not found.');
    }

    // Lock current inventory and check availability.
    $stmt = mysqli_prepare($conn, 'SELECT units FROM blood_stock WHERE blood_group = ? FOR UPDATE');
    mysqli_stmt_bind_param($stmt, 's', $req['blood_group']);
    mysqli_stmt_execute($stmt);
    $stock = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$stock || $stock['units'] < $req['units']) {
        throw new RuntimeException('Not enough blood stock to approve this request.');
    }

    $old_units = (int)$stock['units'];
    $new_units = $old_units - (int)$req['units'];
    $stmt = mysqli_prepare($conn, 'UPDATE blood_stock SET units = ? WHERE blood_group = ?');
    mysqli_stmt_bind_param($stmt, 'is', $new_units, $req['blood_group']);
    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException('Could not update blood stock.');
    }

    $status = 'Approved';
    $stmt = mysqli_prepare($conn, 'UPDATE blood_requests SET status = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException('Could not approve the request.');
    }

    record_stock_adjustment(
        $conn,
        $req['blood_group'],
        $old_units,
        $new_units,
        'Request Approval',
        'Blood request #' . $id . ' approved',
        (int)$_SESSION['admin_id']
    );

    mysqli_commit($conn);
    flash_set('success', 'Request approved, stock updated, and history recorded.');
} catch (Throwable $e) {
    mysqli_rollback($conn);
    $msg = $e->getMessage();
    if ($msg === 'Pending request not found.' || $msg === 'Not enough blood stock to approve this request.') {
        flash_set('error', $msg);
    } else {
        error_log('Request approval failed: ' . $msg);
        flash_set('error', 'Could not approve the request. Please try again.');
    }
}

redirect('requests/admin_requests.php');
