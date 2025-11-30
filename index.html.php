<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['finish'])) {
    // Sanitize input
    $fullname = trim($_POST['fullname']);
    $age = trim($_POST['age']);
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);

    // Validation
    if (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors[] = "Full Name can only contain letters and spaces.";
    }

    if (!filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 120]])) {
        $errors[] = "Age must be a number between 1 and 120.";
    }

    if (empty($address)) {
        $errors[] = "Address cannot be empty.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid.";
    }

    // Show submitted info if no errors
    if (empty($errors)) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Information</title>
    <style>
        body { 
            font-family: "Poppins", Arial;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Background image with gradient overlay */
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.6), rgba(37, 117, 252, 0.6)),
                        url('your-image.jpg') no-repeat center center;
            background-size: cover;
        }
        .card { width: 400px; padding: 30px; border-radius: 15px; backdrop-filter: blur(12px); background: rgba(255,255,255,0.12); box-shadow: 0px 8px 25px rgba(0,0,0,0.25); color: white; }
        h2 { text-align: center; margin-bottom: 20px; }
        p { font-size: 18px; margin: 12px 0; letter-spacing: 0.4px; }
        .label { font-weight: 600; }
        button { width: 100%; padding: 12px; margin-top: 25px; border: none; border-radius: 8px; background: #ffffff; color: #333; font-size: 16px; cursor: pointer; transition: .3s; font-weight: 600; }
        button:hover { background: #dcdcdc; transform: scale(1.03); }
    </style>
</head>
<body>
<div class="card">
    <h2>Submitted Information</h2>
    <p><span class="label">Full Name:</span> <?= htmlspecialchars($fullname) ?></p>
    <p><span class="label">Age:</span> <?= htmlspecialchars($age) ?></p>
    <p><span class="label">Address:</span> <?= htmlspecialchars($address) ?></p>
    <p><span class="label">Email:</span> <?= htmlspecialchars($email) ?></p>

    <form method="POST">
        <button type="submit">Go Back</button>
    </form>
</div>
</body>
</html>
<?php
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Personal Info Form</title>
    <style>
        body { 
            font-family: "Poppins", Arial; 
            height: 100vh; 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            /* Background image with gradient overlay */
            background: linear-gradient(135deg, rgba(106, 17, 203, 0.2), rgba(37, 117, 252, 0.2)),
                        url('https://i.pinimg.com/originals/ff/34/3a/ff343aa8819c2573ad3409baf4af5e3e.gif') no-repeat center center;
            background-size: cover;
        }
        .container { width: 400px; padding: 30px; border-radius: 15px; backdrop-filter: blur(12px); background: rgba(255,255,255,0.15); box-shadow: 0px 8px 25px rgba(0,0,0,0.25); color: white; }
        h2 { text-align: center; margin-bottom: 25px; font-weight: 600; }
        input { width: 95%; padding: 12px; margin: 10px 0 15px 0; border: none; outline: none; border-radius: 8px; background: rgba(255,255,255,0.2); color: white; }
        input::placeholder { color: #eee; }
        .error { color: #ffb3b3; margin-bottom: 10px; font-size: 14px; }
        button { width: 100%; padding: 12px; border-radius: 8px; border: none; background: white; color: #333; font-size: 16px; font-weight: 600; cursor: pointer; transition: .3s; }
        button:hover { background: #e0e0e0; transform: scale(1.03); }
    </style>
</head>
<body>
<div class="container">
    <h2>Personal Information</h2>

    <?php
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<div class='error'>* $error</div>";
        }
    }
    ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>">
        <input type="number" name="age" placeholder="Age" required value="<?= isset($_POST['age']) ? htmlspecialchars($_POST['age']) : '' ?>">
        <input type="text" name="address" placeholder="Address" required value="<?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?>">
        <input type="text" name="email" placeholder="Email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

        <button type="submit" name="finish">Submit</button>
    </form>
</div>
</body>
</html>