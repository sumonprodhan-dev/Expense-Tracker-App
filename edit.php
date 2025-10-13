<?php
include 'db.php';

// Step 1: যেই ID এডিট করতে হবে সেটা URL থেকে আনো
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM expenses WHERE id=$id");

    if ($result->num_rows > 0) {
        $expense = $result->fetch_assoc();
    } else {
        die("❌ Expense not found!");
    }
}

// Step 2: ফর্ম সাবমিট হলে ডাটাবেজ আপডেট করো
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("UPDATE expenses SET title=?, amount=? WHERE id=?");
    $stmt->bind_param("sdi", $title, $amount, $id);

    if ($stmt->execute()) {
        echo "<p class='success'>✅ Expense updated successfully!</p>";
        echo "<meta http-equiv='refresh' content='1;url=index.php'>";
    } else {
        echo "<p class='error'>❌ Error updating expense!</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="add-page">
    <h2>✏️ Edit Expense</h2>

    <form method="post">
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($expense['title']) ?>" required>

        <label>Amount (৳):</label>
        <input type="number" step="0.01" name="amount" value="<?= $expense['amount'] ?>" required>

        <button type="submit" name="update" class="btn">💾 Update</button>
    </form>

    <a href="index.php" class="btn">⬅️ Back</a>
</div>
</body>
</html>
