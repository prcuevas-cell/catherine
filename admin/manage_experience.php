
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

// Add, update, or delete experience
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $stmt = $conn->prepare("DELETE FROM experience WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            header("Location: manage_experience.php");
            exit;
        }
    } else {
        $title = trim($_POST["title"] ?? "");
        $organization = trim($_POST["organization"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $start_date = $_POST["start_date"] ?? "";
        $end_date = $_POST["end_date"] ?? "";

        $valid_start = DateTime::createFromFormat("Y-m-d", $start_date);
        $valid_end = $end_date === "" ||
            DateTime::createFromFormat("Y-m-d", $end_date);

        if (
            $title !== "" &&
            $organization !== "" &&
            $valid_start &&
            $valid_start->format("Y-m-d") === $start_date &&
            $valid_end &&
            ($end_date === "" ||
             $valid_end->format("Y-m-d") === $end_date) &&
            ($end_date === "" || $end_date >= $start_date)
        ) {
            if ($action === "add") {
                $stmt = $conn->prepare(
                    "INSERT INTO experience
                    (title, organization, description, start_date, end_date)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssss",
                    $title,
                    $organization,
                    $description,
                    $start_date,
                    $end_date
                );

            } elseif ($action === "update") {
                $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

                if ($id && $id > 0) {
                    $stmt = $conn->prepare(
                        "UPDATE experience
                        SET title=?, organization=?, description=?,
                            start_date=?, end_date=?
                        WHERE id=?"
                    );

                    $stmt->bind_param(
                        "sssssi",
                        $title,
                        $organization,
                        $description,
                        $start_date,
                        $end_date,
                        $id
                    );
                }
            }

            if (isset($stmt)) {
                $stmt->execute();
                $stmt->close();

                header("Location: manage_experience.php");
                exit;
            }
        } else {
            $message = "Please check your entries and dates. The end date must not be before the start date.";
        }
    }
}

// Load experience for editing
$edit_experience = null;

if (isset($_GET["edit"])) {
    $edit_id = filter_var($_GET["edit"], FILTER_VALIDATE_INT);

    if ($edit_id && $edit_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM experience WHERE id = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $edit_experience = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Display all experience records
$experiences = $conn->query(
    "SELECT * FROM experience ORDER BY start_date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experience</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="login-container">
    <h1>Manage Experience</h1>
    <p>Add and manage your work, internship, or educational experience.</p>

    <?php if ($message): ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="action"
            value="<?php echo $edit_experience ? 'update' : 'add'; ?>">

        <?php if ($edit_experience): ?>
            <input type="hidden" name="id"
                value="<?php echo (int)$edit_experience['id']; ?>">
        <?php endif; ?>

        <label>Experience Title</label>
        <input type="text" name="title"
            value="<?php echo htmlspecialchars($edit_experience['title'] ?? ''); ?>"
            required>

        <label>Organization</label>
        <input type="text" name="organization"
            value="<?php echo htmlspecialchars($edit_experience['organization'] ?? ''); ?>"
            required>

        <label>Description</label>
        <textarea name="description" rows="4"><?php
            echo htmlspecialchars($edit_experience['description'] ?? '');
        ?></textarea>

        <label>Start Date</label>
        <input type="date" name="start_date"
            value="<?php echo htmlspecialchars($edit_experience['start_date'] ?? ''); ?>"
            required>

        <label>End Date</label>
        <input type="date" name="end_date"
            value="<?php echo htmlspecialchars($edit_experience['end_date'] ?? ''); ?>">

        <p style="font-size: 13px;">
            Leave the end date blank if this experience is ongoing.
        </p>

        <button type="submit">
            <?php echo $edit_experience ? "Update Experience" : "Add Experience"; ?>
        </button>

        <?php if ($edit_experience): ?>
            <p><a href="manage_experience.php">Cancel Edit</a></p>
        <?php endif; ?>
    </form>

    <hr>

    <h3>Your Experience</h3>

    <?php while ($experience = $experiences->fetch_assoc()): ?>
        <div style="margin: 20px 0;">
            <strong><?php echo htmlspecialchars($experience["title"]); ?></strong>

            <p><?php echo htmlspecialchars($experience["organization"]); ?></p>

            <p><?php echo htmlspecialchars($experience["description"]); ?></p>

            <p>
                <?php echo htmlspecialchars($experience["start_date"]); ?>
                to
                <?php echo $experience["end_date"]
                    ? htmlspecialchars($experience["end_date"])
                    : "Present"; ?>
            </p>

            <p>
                <a href="manage_experience.php?edit=<?php echo (int)$experience['id']; ?>">
                    Edit
                </a>
            </p>

            <form method="POST"
                onsubmit="return confirm('Delete this experience?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"
                    value="<?php echo (int)$experience['id']; ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    <?php endwhile; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
