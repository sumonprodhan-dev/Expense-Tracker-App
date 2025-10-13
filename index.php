<?php
include 'db.php';

// সব খরচ রেকর্ড আনো
$result = $conn->query("SELECT * FROM expenses ORDER BY created_at DESC");

// মোট হিসাব বের করো
$total = 0;
while ($row = $result->fetch_assoc()) {
    $total += $row['amount'];
    $expenses[] = $row;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>💰 Expense Tracker App</h2>
        <div class="total-and-pdf">
            <a href="add.php" class="btn">➕ Add New Expense</a>
            <form action="report.php" method="get" style="margin-bottom:20px;">
                <label>Select Month:</label>
                <input type="month" name="month" value="<?= date('Y-m') ?>">
                <button type="submit">📄 Download PDF</button>
            </form>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Amount (TK)</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php $sl = 1; ?>
            <?php if (!empty($expenses)): ?>
                <?php foreach ($expenses as $expense): ?>

                    <tr>
                        <td><?= $sl++ ?></td>
                        <td><?= htmlspecialchars($expense['title']) ?></td>
                        <td><?= $expense['amount'] ?></td>
                        <td><?= $expense['created_at'] ?></td>
                        <td><a href="edit.php?id=<?= $expense['id'] ?>" class="edit">✏️ Edit</a> | <a href="delete.php?id=<?= $expense['id'] ?>" class="delete">🗑️ Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No expenses found.</td>
                </tr>
            <?php endif; ?>
        </table>

        <h3>Total Expense: <?= number_format($total, 2) ?> TK</h3>

    </div>
</body>

</html>