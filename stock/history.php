<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$blood_group = clean_text($_GET['blood_group'] ?? '');
if ($blood_group !== '' && !valid_blood_group($blood_group)) {
    $blood_group = '';
}

$sql = 'SELECT sa.*, a.username AS admin_username
        FROM stock_adjustments sa
        LEFT JOIN admin a ON a.id = sa.admin_id';
if ($blood_group !== '') {
    $sql .= ' WHERE sa.blood_group = ?';
}
$sql .= ' ORDER BY sa.created_at DESC, sa.id DESC LIMIT 100';

$stmt = mysqli_prepare($conn, $sql);
if ($blood_group !== '') {
    mysqli_stmt_bind_param($stmt, 's', $blood_group);
}
mysqli_stmt_execute($stmt);
$rows = mysqli_stmt_get_result($stmt);

require_once '../includes/header.php';
?>
<h2 class="page-title">Blood Stock Adjustment History</h2>
<p>Showing the 100 most recent adjustments. New changes appear at the top.</p>
<form method="GET" class="search-form">
    <label>Blood group</label>
    <select name="blood_group">
        <option value="">All Blood Groups</option>
        <?php foreach (blood_groups() as $group) { ?>
            <option value="<?php echo e($group); ?>" <?php if ($group === $blood_group) echo 'selected'; ?>><?php echo e($group); ?></option>
        <?php } ?>
    </select>
    <button class="btn" type="submit">Filter</button>
    <a class="btn" href="<?php echo BASE_URL; ?>stock/stock.php">Back to Stock</a>
</form>
<table>
    <tr>
        <th>Date</th>
        <th>Blood Group</th>
        <th>Previous</th>
        <th>Change</th>
        <th>New</th>
        <th>Type</th>
        <th>Reason</th>
        <th>Administrator</th>
    </tr>
    <?php if ($rows && mysqli_num_rows($rows) > 0) {
        while ($entry = mysqli_fetch_assoc($rows)) {
            $change = (int)$entry['change_units'];
            $change_text = ($change > 0 ? '+' : '') . (string)$change;
    ?>
        <tr>
            <td><?php echo e($entry['created_at']); ?></td>
            <td><?php echo e($entry['blood_group']); ?></td>
            <td><?php echo e($entry['previous_units']); ?></td>
            <td><?php echo e($change_text); ?></td>
            <td><?php echo e($entry['new_units']); ?></td>
            <td><?php echo e($entry['adjustment_type']); ?></td>
            <td><?php echo e($entry['reason']); ?></td>
            <td><?php echo e($entry['admin_username'] ?? 'Unknown'); ?></td>
        </tr>
        <?php }
    } else { ?>
        <tr><td colspan="8">No adjustment history found yet.</td></tr>
    <?php } ?>
</table>
<?php require_once '../includes/footer.php'; ?>
