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

// Fetch all SCP records, ordered by SCP number
$result = $conn->query("SELECT id, scp_number, object_class, image, description FROM `SCP_Foundation` ORDER BY scp_number ASC");

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Helper: short teaser text from the description field
function teaser($text, $length = 100) {
    $text = trim($text);
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . "...";
}

// Helper: CSS class for the object class label (matches .safe / .euclid / .keter / .thaumiel in style.css)
function classLabel($objectClass) {
    return strtolower(trim($objectClass));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCP Foundation Database</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>SCP Foundation</h1>
    <p>Secure. Contain. Protect.</p>
</header>

<nav>
    <a href="index.php">Home</a>
</nav>

<main>

    <section class="intro">
        <h2>SCP Archive</h2>
        <p>
            Welcome to the SCP Foundation archive.
            Select an SCP file below.
        </p>
    </section>

    <section class="scp-grid">

        <?php if ($result->num_rows === 0): ?>
            <p>No SCP records found in the database yet.</p>
        <?php else: ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="scp-card">
                    <h3><?php echo htmlspecialchars($row['scp_number']); ?></h3>
                    <p class="<?php echo htmlspecialchars(classLabel($row['object_class'])); ?>">
                        <?php echo htmlspecialchars($row['object_class']); ?>
                    </p>
                    <p><?php echo htmlspecialchars(teaser($row['description'])); ?></p>
                    <a href="view.php?id=<?php echo (int)$row['id']; ?>">View File</a>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

    </section>

</main>

<footer>
    SCP Foundation Database &copy; 2026
</footer>

</body>
</html>
<?php $conn->close(); ?>