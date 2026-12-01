
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $job_title = trim($_POST["job_title"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $about = trim($_POST["about"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id FROM personal_info ORDER BY id ASC LIMIT 1"
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $existing = $result->fetch_assoc();
        $stmt->close();

        if ($existing) {
            $stmt = $conn->prepare(
                "UPDATE personal_info
                 SET full_name=?, job_title=?, email=?, phone=?, address=?, about=?
                 WHERE id=?"
            );
            $stmt->bind_param(
                "ssssssi",
                $full_name, $job_title, $email, $phone,
                $address, $about, $existing["id"]
            );
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO personal_info
                 (full_name, job_title, email, phone, address, about)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssss",
                $full_name, $job_title, $email, $phone,
                $address, $about
            );
        }

        if ($stmt->execute()) {
            $message = "Personal information saved successfully!";
        } else {
            $message = "Error saving information.";
        }

        $stmt->close();
    }
}

$result = $conn->query(
    "SELECT * FROM personal_info ORDER BY id ASC LIMIT 1"
);
$personal = $result->fetch_assoc() ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Personal Information</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="login-container">
    <h1>Personal Information</h1>
    <p>Update the information displayed on your portfolio.</p>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name"
            value="<?php echo htmlspecialchars($personal["full_name"] ?? ""); ?>"
            required>

        <label>Job Title</label>
        <input type="text" name="job_title"
            value="<?php echo htmlspecialchars($personal["job_title"] ?? ""); ?>"
            required>

        <label>Email</label>
        <input type="email" name="email"
            value="<?php echo htmlspecialchars($personal["email"] ?? ""); ?>"
            required>

        <label>Phone</label>
        <input type="text" name="phone"
            value="<?php echo htmlspecialchars($personal["phone"] ?? ""); ?>">

        <label>Address</label>
        <input type="text" name="address"
            value="<?php echo htmlspecialchars($personal["address"] ?? ""); ?>">

        <label>About Me</label>
        <textarea name="about" rows="5"><?php
            echo htmlspecialchars($personal["about"] ?? "");
        ?></textarea>

        <button type="submit">Save Information</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
