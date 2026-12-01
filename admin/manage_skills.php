
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

// Add a new skill
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $skill_name = trim($_POST["skill_name"] ?? "");
    $proficiency = filter_var(
        $_POST["proficiency"] ?? "",
        FILTER_VALIDATE_INT
    );

    if ($action === "delete") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            header("Location: manage_skills.php");
            exit;
        }
    } elseif (
        $skill_name !== "" &&
        $proficiency !== false &&
        $proficiency >= 1 &&
        $proficiency <= 100
    ) {
        if ($action === "add") {
            $stmt = $conn->prepare(
                "INSERT INTO skills (skill_name, proficiency) VALUES (?, ?)"
            );
            $stmt->bind_param("si", $skill_name, $proficiency);
        } elseif ($action === "update") {
            $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

            if ($id && $id > 0) {
                $stmt = $conn->prepare(
                    "UPDATE skills SET skill_name = ?, proficiency = ? WHERE id = ?"
                );
                $stmt->bind_param("sii", $skill_name, $proficiency, $id);
            }
        }

        if (isset($stmt)) {
            $stmt->execute();
            $stmt->close();
            header("Location: manage_skills.php");
            exit;
        }
    } else {
        $message = "Enter a skill name and proficiency from 1 to 100.";
    }
}

// Load skill being edited
$edit_skill = null;

if (isset($_GET["edit"])) {
    $edit_id = filter_var($_GET["edit"], FILTER_VALIDATE_INT);

    if ($edit_id && $edit_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $edit_skill = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Display all skills
$skills = $conn->query("SELECT * FROM skills ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="login-container">
    <h1>Manage Skills</h1>
    <p>Add and update your skills and proficiency levels.</p>

    <?php if ($message): ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="action"
            value="<?php echo $edit_skill ? 'update' : 'add'; ?>">

        <?php if ($edit_skill): ?>
            <input type="hidden" name="id"
                value="<?php echo (int)$edit_skill['id']; ?>">
        <?php endif; ?>

        <label>Skill Name</label>
        <input type="text" name="skill_name"
            value="<?php echo htmlspecialchars($edit_skill['skill_name'] ?? ''); ?>"
            required>

        <label>Proficiency (1–100%)</label>
        <input type="number" name="proficiency"
            min="1" max="100"
            value="<?php echo htmlspecialchars((string)($edit_skill['proficiency'] ?? '')); ?>"
            required>

        <button type="submit">
            <?php echo $edit_skill ? "Update Skill" : "Add Skill"; ?>
        </button>

        <?php if ($edit_skill): ?>
            <p><a href="manage_skills.php">Cancel Edit</a></p>
        <?php endif; ?>
    </form>

    <hr>

    <h3>Your Skills</h3>

    <?php while ($skill = $skills->fetch_assoc()): ?>
        <div style="margin: 18px 0;">
            <strong><?php echo htmlspecialchars($skill["skill_name"]); ?></strong>
            - <?php echo (int)$skill["proficiency"]; ?>%

            <p>
                <a href="manage_skills.php?edit=<?php echo (int)$skill['id']; ?>">
                    Edit
                </a>
            </p>

            <form method="POST"
                onsubmit="return confirm('Delete this skill?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"
                    value="<?php echo (int)$skill['id']; ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    <?php endwhile; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
