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
$messageType = ""; // "success" or "error"

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $scp_number             = trim($_POST['scp_number'] ?? '');
    $object_class           = trim($_POST['object_class'] ?? '');
    $image                  = trim($_POST['image'] ?? '');
    $containment_procedures = trim($_POST['containment_procedures'] ?? '');
    $description            = trim($_POST['description'] ?? '');
    $reference               = trim($_POST['reference'] ?? '');

    if ($scp_number === '' || $object_class === '') {
        $message = "SCP Number and Object Class are required.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO `SCP_Foundation`
                (scp_number, object_class, image, containment_procedures, description, reference)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            $message = "Prepare failed: " . $conn->error;
            $messageType = "error";
        } else {
            $stmt->bind_param(
                "ssssss",
                $scp_number, $object_class, $image, $containment_procedures, $description, $reference
            );

            if ($stmt->execute()) {
                $message = "SCP record \"" . htmlspecialchars($scp_number) . "\" created successfully (Row ID: " . $conn->insert_id . ").";
                $messageType = "success";

                // Clear fields after a successful insert
                $scp_number = $object_class = $image = $containment_procedures = $description = $reference = '';
            } else {
                $message = "Insert failed: " . $stmt->error;
                $messageType = "error";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create SCP Record - SCP Foundation</title>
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
        <h2>Create New SCP Record</h2>
    </section>

    <?php if ($message !== ""): ?>
        <div class="alert" style="<?php echo $messageType === 'success' ? 'border-left-color:#00ff66;' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="create.php">

        <label for="scp_number">SCP Number</label>
        <input type="text" id="scp_number" name="scp_number" placeholder="e.g. SCP-017"
               value="<?php echo htmlspecialchars($scp_number ?? ''); ?>" required>

        <label for="object_class">Object Class</label>
        <select id="object_class" name="object_class" required>
            <option value="">-- Select --</option>
            <?php
            $classes = ["Safe", "Euclid", "Keter", "Thaumiel"];
            $selectedClass = $object_class ?? '';
            foreach ($classes as $c) {
                $sel = ($selectedClass === $c) ? "selected" : "";
                echo "<option value=\"$c\" $sel>$c</option>";
            }
            ?>
        </select>

        <label for="image">Image Path</label>
        <input type="text" id="image" name="image" placeholder="images/scp017.jpg"
               value="<?php echo htmlspecialchars($image ?? ''); ?>">

        <label for="containment_procedures">Special Containment Procedures</label>
        <textarea id="containment_procedures" name="containment_procedures" rows="6"><?php echo htmlspecialchars($containment_procedures ?? ''); ?></textarea>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"><?php echo htmlspecialchars($description ?? ''); ?></textarea>

        <label for="reference">Reference</label>
        <textarea id="reference" name="reference" rows="6"><?php echo htmlspecialchars($reference ?? ''); ?></textarea>

        <br><br>
        <button type="submit">Create SCP Record</button>

    </form>

</main>

<footer>
    SCP Foundation Database &copy; 2026
</footer>

</body>
</html>
<?php $conn->close(); ?>