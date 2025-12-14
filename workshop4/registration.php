<?php
$name = $email = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = $fileErr = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    
    if (empty($name)) {
        $nameErr = "Name is required";
    }

    if (empty($email)) {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    if (empty($password)) {
        $passwordErr = "Password is required";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters";
    }

    if ($password != $confirm) {
        $confirmErr = "Passwords do not match";
    }

    
    if ($nameErr == "" && $emailErr == "" && $passwordErr == "" && $confirmErr == "") {

        $file = "users.json";

        $data = file_get_contents($file);
        if ($data === false) {
            $fileErr = "Error reading file";
        } else {
            $users = json_decode($data, true);

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $newUser = array(
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            );

           
            $users[] = $newUser;

        
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $successMsg = "Registration successful!";
                $name = $email = "";
            } else {
                $fileErr = "Error writing to file";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; }
        .success { color: green; }
        form { width: 500px; margin-left: 20px; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<form method="post">

    Name:<br>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <span class="error"><?php echo $nameErr; ?></span><br><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error"><?php echo $emailErr; ?></span><br><br>

    Password:<br>
    <input type="password" name="password">
    <span class="error"><?php echo $passwordErr; ?></span><br><br>

    Confirm Password:<br>
    <input type="password" name="confirm_password">
    <span class="error"><?php echo $confirmErr; ?></span><br><br>

    <input type="submit" value="Register">

</form>

<p class="error"><?php echo $fileErr; ?></p>
<p class="success"><?php echo $successMsg; ?></p>

</body>
</html>

