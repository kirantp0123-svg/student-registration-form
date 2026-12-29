<?php
// Read submitted values safely. htmlspecialchars prevents HTML from being interpreted as code.
function clean($key)
{
    return htmlspecialchars(trim($_POST[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$name = clean('name');
$email = clean('email');
$phone = clean('phone');
$dob = clean('dob');
$course = clean('course');
$gender = clean('gender');
$address = clean('address');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main class="container result">
        <h1>Registration Successful</h1>
        <p class="intro">Submitted details are displayed below.</p>
        <table>
            <tr>
                <th>Full Name</th>
                <td><?php echo $name; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $email; ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo $phone; ?></td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <th>Course</th>
                <td><?php echo $course; ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo $gender; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo nl2br($address); ?></td>
            </tr>
        </table>
        <a class="back" href="index.php">Back to Form</a>
    </main>
</body>

</html>