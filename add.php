<?php include 'db.php'; ?>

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
        <h2>Add New Expense</h2>
        <form method="post" action="">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Amount (৳):</label>
            <input type="number" step="0.01" name="amount" required>

            <button type="submit" name="submit" class="btn">Add Expense</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $amount = $_POST['amount'];

            $stmt = $conn->prepare("INSERT INTO expenses (title, amount) VALUES (?, ?)");
            $stmt->bind_param("sd", $title, $amount);

            if ($stmt->execute()) {
                echo "<p class='success'>✅ Expense Added Successfully!</p>";
            } else {
                echo "<p class='error'>❌ Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
        ?>
        <a href="index.php" class="btn">⬅️ Back</a>
    </div>
</body>

</html>