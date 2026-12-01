
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

// Add, update, or delete a project
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            header("Location: manage_projects.php");
            exit;
        }
    } else {
        $title = trim($_POST["project_title"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $technologies = trim($_POST["technologies"] ?? "");
        $project_link = trim($_POST["project_link"] ?? "");
        $project_image = trim($_POST["project_image"] ?? "");

        if (
            $title !== "" &&
            ($project_link === "" ||
             filter_var($project_link, FILTER_VALIDATE_URL)) &&
            ($project_image === "" ||
             preg_match('/^[a-zA-Z0-9_.-]+$/', $project_image))
        ) {
            if ($action === "add") {
                $stmt = $conn->prepare(
                    "INSERT INTO projects
                    (project_title, description, technologies, project_link, project_image)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssss",
                    $title,
                    $description,
                    $technologies,
                    $project_link,
                    $project_image
                );

            } elseif ($action === "update") {
                $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

                if ($id && $id > 0) {
                    $stmt = $conn->prepare(
                        "UPDATE projects
                        SET project_title=?, description=?, technologies=?,
                            project_link=?, project_image=?
                        WHERE id=?"
                    );

                    $stmt->bind_param(
                        "sssssi",
                        $title,
                        $description,
                        $technologies,
                        $project_link,
                        $project_image,
                        $id
                    );
                }
            }

            if (isset($stmt)) {
                $stmt->execute();
                $stmt->close();

                header("Location: manage_projects.php");
                exit;
            }
        } else {
            $message = "Enter a project title, a valid URL, and a valid image filename.";
        }
    }
}

// Load project for editing
$edit_project = null;

if (isset($_GET["edit"])) {
    $edit_id = filter_var($_GET["edit"], FILTER_VALIDATE_INT);

    if ($edit_id && $edit_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $edit_project = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Display all projects
$projects = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="login-container">
    <h1>Manage Projects</h1>
    <p>Add and manage the projects in your portfolio.</p>

    <?php if ($message): ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="action"
            value="<?php echo $edit_project ? 'update' : 'add'; ?>">

        <?php if ($edit_project): ?>
            <input type="hidden" name="id"
                value="<?php echo (int)$edit_project['id']; ?>">
        <?php endif; ?>

        <label>Project Title</label>
        <input type="text" name="project_title"
            value="<?php echo htmlspecialchars($edit_project['project_title'] ?? ''); ?>"
            required>

        <label>Description</label>
        <textarea name="description" rows="4"><?php
            echo htmlspecialchars($edit_project['description'] ?? '');
        ?></textarea>

        <label>Technologies Used</label>
        <input type="text" name="technologies"
            placeholder="Example: HTML, CSS, PHP"
            value="<?php echo htmlspecialchars($edit_project['technologies'] ?? ''); ?>">

        <label>Project Link</label>
        <input type="url" name="project_link"
            placeholder="https://example.com"
            value="<?php echo htmlspecialchars($edit_project['project_link'] ?? ''); ?>">

        <label>Project Image Filename</label>
        <input type="text" name="project_image"
            placeholder="project1.jpg"
            value="<?php echo htmlspecialchars($edit_project['project_image'] ?? ''); ?>">

        <button type="submit">
            <?php echo $edit_project ? "Update Project" : "Add Project"; ?>
        </button>

        <?php if ($edit_project): ?>
            <p><a href="manage_projects.php">Cancel Edit</a></p>
        <?php endif; ?>
    </form>

    <hr>

    <h3>Your Projects</h3>

    <?php while ($project = $projects->fetch_assoc()): ?>
        <div style="margin: 20px 0;">
            <strong>
                <?php echo htmlspecialchars($project["project_title"]); ?>
            </strong>

            <p><?php echo htmlspecialchars($project["description"]); ?></p>

            <p>
                Technologies:
                <?php echo htmlspecialchars($project["technologies"]); ?>
            </p>

            <p>
                <a href="manage_projects.php?edit=<?php echo (int)$project['id']; ?>">
                    Edit
                </a>
            </p>

            <form method="POST"
                onsubmit="return confirm('Delete this project?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"
                    value="<?php echo (int)$project['id']; ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    <?php endwhile; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
