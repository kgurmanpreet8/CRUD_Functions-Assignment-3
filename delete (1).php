<?php
// Replace with your actual details from CPanel
$servername = "localhost";
$username   = "a30084639_Gurman";
$password   = "Thandal2005@";
$database   = "a30084639_db"; // <-- fill this in, same as in run.php

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$messageType = "";

// Step 1: Handle the actual deletion (POST with confirm=yes)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm'] ?? '') === 'yes') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM `SCP_Foundation` WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "Record deleted successfully.";
            $messageType = "success";
        } else {
            $message = "Delete failed: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    } else {
        $message = "Invalid record ID.";
        $messageType = "error";
    }
}

// Step 2: Show a confirmation screen if an id was passed via GET
$confirmId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$confirmRecord = null;

if ($confirmId > 0) {
    $stmt = $conn->prepare("SELECT id, scp_number, object_class FROM `SCP_Foundation` WHERE id = ?");
    $stmt->bind_param("i", $confirmId);
    $stmt->execute();
    $res = $stmt->get_result();
    $confirmRecord = $res->fetch_assoc();
    $stmt->close();
}

// Step 3: Fetch the full list for display
$result = $conn->query("SELECT id, scp_number, object_class FROM `SCP_Foundation` ORDER BY scp_number ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete SCP Record - SCP Foundation</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>SCP Foundation</h1>
    <p>Secure. Contain. Protect.</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="create.php">Create</a>
    <a href="delete.php">Delete</a>
</nav>

<main>

    <section class="intro">
        <h2>Delete SCP Record</h2>
    </section>

    <?php if ($message !== ""): ?>
        <div class="alert" style="<?php echo $messageType === 'success' ? 'border-left-color:#00ff66;' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($confirmRecord): ?>
        <div class="alert">
            <p>Are you sure you want to permanently delete
                <strong><?php echo htmlspecialchars($confirmRecord['scp_number']); ?></strong>
                (<?php echo htmlspecialchars($confirmRecord['object_class']); ?>)?
                This cannot be undone.</p>
            <br>
            <form method="POST" action="delete.php" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo (int)$confirmRecord['id']; ?>">
                <input type="hidden" name="confirm" value="yes">
                <button type="submit">Yes, Delete Permanently</button>
            </form>
            &nbsp;
            <a href="delete.php"><button type="button">Cancel</button></a>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>SCP Number</th>
            <th>Object Class</th>
            <th>Action</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['scp_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['object_class']); ?></td>
                    <td><a href="delete.php?id=<?php echo (int)$row['id']; ?>">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No SCP records found.</td></tr>
        <?php endif; ?>
    </table>

</main>

<footer>
    SCP Foundation Database &copy; 2026
</footer>

</body>
</html>
<?php $conn->close(); ?>