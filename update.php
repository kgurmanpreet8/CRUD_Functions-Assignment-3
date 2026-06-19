<?php
// Replace with your actual details from CPanel
$servername = "localhost";
$username   = "a30084639_Gurman";
$password   = "Thandal2005@";
$database   = "a30084639_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$messageType = "";

// Step 1: Handle the update submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id                      = (int)($_POST['id'] ?? 0);
    $scp_number              = trim($_POST['scp_number'] ?? '');
    $object_class            = trim($_POST['object_class'] ?? '');
    $image                   = trim($_POST['image'] ?? '');
    $containment_procedures  = trim($_POST['containment_procedures'] ?? '');
    $description             = trim($_POST['description'] ?? '');
    $reference                = trim($_POST['reference'] ?? '');

    if ($id <= 0 || $scp_number === '' || $object_class === '') {
        $message = "SCP Number and Object Class are required.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "UPDATE `SCP_Foundation`
             SET scp_number = ?, object_class = ?, image = ?, containment_procedures = ?, description = ?, reference = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            $message = "Prepare failed: " . $conn->error;
            $messageType = "error";
        } else {
            $stmt->bind_param(
                "ssssssi",
                $scp_number, $object_class, $image, $containment_procedures, $description, $reference, $id
            );

            if ($stmt->execute()) {
                $message = "SCP record \"" . htmlspecialchars($scp_number) . "\" updated successfully.";
                $messageType = "success";
            } else {
                $message = "Update failed: " . $stmt->error;
                $messageType = "error";
            }

            $stmt->close();
        }
    }
}

// Step 2: Load the record to edit, if an id was given (via GET, or carried over from a failed POST)
$editId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$editRecord = null;

if ($editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM `SCP_Foundation` WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $res = $stmt->get_result();
    $editRecord = $res->fetch_assoc();
    $stmt->close();

    // If the form was just submitted, show the posted values instead of the stale DB copy
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $editRecord) {
        $editRecord['scp_number']              = $scp_number;
        $editRecord['object_class']            = $object_class;
        $editRecord['image']                   = $image;
        $editRecord['containment_procedures']  = $containment_procedures;
        $editRecord['description']             = $description;
        $editRecord['reference']                = $reference;
    }
}

// Step 3: Fetch the full list for the picker table
$result = $conn->query("SELECT id, scp_number, object_class FROM `SCP_Foundation` ORDER BY scp_number ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update SCP Record - SCP Foundation</title>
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
    <a href="update.php">Update</a>
    <a href="delete.php">Delete</a>
</nav>

<main>

    <section class="intro">
        <h2>Update SCP Record</h2>
    </section>

    <?php if ($message !== ""): ?>
        <div class="alert" style="<?php echo $messageType === 'success' ? 'border-left-color:#00ff66;' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($editId > 0 && !$editRecord): ?>
        <div class="alert">
            <p>No record found for that ID.</p>
        </div>
    <?php endif; ?>

    <?php if ($editRecord): ?>

        <form method="POST" action="update.php">

            <input type="hidden" name="id" value="<?php echo (int)$editRecord['id']; ?>">

            <label for="scp_number">SCP Number</label>
            <input type="text" id="scp_number" name="scp_number"
                   value="<?php echo htmlspecialchars($editRecord['scp_number']); ?>" required>

            <label for="object_class">Object Class</label>
            <select id="object_class" name="object_class" required>
                <option value="">-- Select --</option>
                <?php
                $classes = ["Safe", "Euclid", "Keter", "Thaumiel"];
                foreach ($classes as $c) {
                    $sel = ($editRecord['object_class'] === $c) ? "selected" : "";
                    echo "<option value=\"$c\" $sel>$c</option>";
                }
                ?>
            </select>

            <label for="image">Image Path</label>
            <input type="text" id="image" name="image"
                   value="<?php echo htmlspecialchars($editRecord['image']); ?>">

            <label for="containment_procedures">Special Containment Procedures</label>
            <textarea id="containment_procedures" name="containment_procedures" rows="6"><?php echo htmlspecialchars($editRecord['containment_procedures']); ?></textarea>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6"><?php echo htmlspecialchars($editRecord['description']); ?></textarea>

            <label for="reference">Reference</label>
            <textarea id="reference" name="reference" rows="6"><?php echo htmlspecialchars($editRecord['reference']); ?></textarea>

            <br><br>
            <button type="submit">Save Changes</button>
            <a href="update.php"><button type="button">Cancel</button></a>

        </form>

    <?php else: ?>

        <p style="margin-bottom:15px; color:#999;">Select a record below to edit it.</p>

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
                        <td><a href="update.php?id=<?php echo (int)$row['id']; ?>">Edit</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">No SCP records found.</td></tr>
            <?php endif; ?>
        </table>

    <?php endif; ?>

</main>

<footer>
    SCP Foundation Database &copy; 2026
</footer>

</body>
</html>
<?php $conn->close(); ?>