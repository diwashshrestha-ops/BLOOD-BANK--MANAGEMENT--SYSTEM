<?php
// Shared helper: call inside an active database transaction.
// The caller commits both the stock change and this history row together.
function record_stock_adjustment(
    mysqli $conn,
    string $blood_group,
    int $previous_units,
    int $new_units,
    string $adjustment_type,
    string $reason,
    int $admin_id
): void {
    $change_units = $new_units - $previous_units;
    $sql = 'INSERT INTO stock_adjustments
            (blood_group, previous_units, change_units, new_units, adjustment_type, reason, admin_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)';

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new RuntimeException('Could not record the stock adjustment.');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'siiissi',
        $blood_group,
        $previous_units,
        $change_units,
        $new_units,
        $adjustment_type,
        $reason,
        $admin_id
    );
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Could not record the stock adjustment.');
    }
    mysqli_stmt_close($stmt);
}
