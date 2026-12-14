<?php
date_default_timezone_set("Asia/Kolkata");

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$course = trim($_POST["course"] ?? "");
$address = trim($_POST["address"] ?? "");

$validGenders = ["Male", "Female", "Other"];
$validCourses = [
    "Web Technologies",
    "Computer Networks",
    "Artificial Intelligence",
    "Software Engineering"
];

$errors = [];

if ($fullname === "") {
    $errors[] = "Full name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Enter a valid 10-digit phone number.";
}

if (!in_array($gender, $validGenders, true)) {
    $errors[] = "Select a valid gender.";
}

if (!in_array($course, $validCourses, true)) {
    $errors[] = "Select a valid course.";
}

if ($address === "") {
    $errors[] = "Address is required.";
}

if ($errors) {
    http_response_code(400);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Your Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell">
        <section class="form-panel" style="grid-column: 1 / -1;">
            <div class="form-wrap">
                <div class="success-banner error-banner">Please check your application</div>
                <h2>Some details need attention.</h2>
                <p class="form-subtitle">Return to the form and correct the following:</p>

                <ul class="validation-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>

                <a href="index.html" class="back-btn">Return to the form</a>
            </div>
        </section>
    </main>
</body>
</html>
<?php
    exit;
}

$appId = "APP-" . random_int(10000, 99999);
$submittedAt = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell">
        <section class="form-panel" style="grid-column: 1 / -1;">
            <div class="form-wrap">
                <div class="success-banner">Application submitted successfully!</div>

                <div class="form-heading">
                    <p class="step-label"><span>✓</span> APPLICATION RECEIVED</p>
                    <h2>Your registration receipt</h2>
                    <p class="form-subtitle">
                        Reference ID: <strong><?= escape($appId) ?></strong>
                    </p>
                </div>

                <table class="details-table">
                    <tr>
                        <th>Full name</th>
                        <td><?= escape($fullname) ?></td>
                    </tr>
                    <tr>
                        <th>Email address</th>
                        <td><?= escape($email) ?></td>
                    </tr>
                    <tr>
                        <th>Phone number</th>
                        <td>+91 <?= escape($phone) ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?= escape($gender) ?></td>
                    </tr>
                    <tr>
                        <th>Course</th>
                        <td><?= escape($course) ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?= nl2br(escape($address)) ?></td>
                    </tr>
                    <tr>
                        <th>Submitted on</th>
                        <td><?= escape($submittedAt) ?></td>
                    </tr>
                </table>

                <a href="index.html" class="back-btn">Submit another application</a>
            </div>
        </section>
    </main>
</body>
</html>