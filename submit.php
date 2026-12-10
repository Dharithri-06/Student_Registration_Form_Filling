
<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit();
}

// Receive form data

$name = htmlspecialchars(trim($_POST["name"] ?? ""));
$email = htmlspecialchars(trim($_POST["email"] ?? ""));
$phone = htmlspecialchars($_POST["phone"] ?? "");
$dob = htmlspecialchars($_POST["dob"] ?? "");
$gender = htmlspecialchars($_POST["gender"] ?? "");
$college = htmlspecialchars(trim($_POST["college"] ?? ""));
$branch = htmlspecialchars($_POST["branch"] ?? "");
$semester = htmlspecialchars($_POST["semester"] ?? "");
$address = htmlspecialchars(trim($_POST["address"] ?? ""));
$declaration = $_POST["declaration"] ?? "";

// Server-side validation

if (empty($name) || empty($email) || empty($phone) ||
    empty($dob) || empty($gender) || empty($college) ||
    empty($branch) || empty($semester) || empty($address) ||
    $declaration != "Yes") {

    die("Please fill in all the required fields.");
}

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    die("Invalid phone number.");
}

if (strtotime($dob) === false || strtotime($dob) > time()) {
    die("Invalid date of birth.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Student Registration Portal</h1>
    </header>

    <div class="container">

        <h2>Registration Successful!</h2>

        <p class="success">
            Your application has been submitted successfully.
        </p>

        <h2>Submitted Details</h2>

        <table>

            <tr>
                <th>Particulars</th>
                <th>Details</th>
            </tr>

            <tr>
                <td>Full Name</td>
                <td><?php echo $name; ?></td>
            </tr>

            <tr>
                <td>Email Address</td>
                <td><?php echo $email; ?></td>
            </tr>

            <tr>
                <td>Phone Number</td>
                <td><?php echo $phone; ?></td>
            </tr>

            <tr>
                <td>Date of Birth</td>
                <td><?php echo $dob; ?></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td><?php echo $gender; ?></td>
            </tr>

            <tr>
                <td>College Name</td>
                <td><?php echo $college; ?></td>
            </tr>

            <tr>
                <td>Branch</td>
                <td><?php echo $branch; ?></td>
            </tr>

            <tr>
                <td>Semester</td>
                <td><?php echo $semester; ?></td>
            </tr>

            <tr>
                <td>Address</td>
                <td><?php echo $address; ?></td>
            </tr>

            <tr>
                <td>Declaration</td>
                <td>Accepted</td>
            </tr>

        </table>

        <div class="buttons">

            <button onclick="window.print()">
                Print Application
            </button>

            <a href="index.html" class="btn">
                Back to Registration
            </a>

        </div>

    </div>

    <footer>
        <p>&copy; 2026 Student Registration Portal</p>
    </footer>

</body>
</html>