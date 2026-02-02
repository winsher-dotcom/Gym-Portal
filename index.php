<?php

session_start();

$users = [
    "members1" => ["password" => "pass123", "role" => "Regular"],
    "boss_vip" => ["password" => "vip999", "role" => "VIP"],
];

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if(isset($users[$username]) && $users[$username]["password"] === $password) {
        $_SESSION["user"] = $username;
        $_SESSION["role"] = $users[$username]["role"];
        $_SESSION["login_time"] = date("Y-m-d H:i:s");
        $_SESSION["last_activity"] = time();
        header("Location: workout.php");
        exit();
    } else {
        $error = "Invalid login credentials.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack Login</title>
    
</head>
<body>
    <h2>FitTrack Portal</h2>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
       <label>Username:</label><br>
       <input type="text" name="username" required><br><br>

       <label>Password:</label><br>
       <input type="password" name="password" required><br><br>

       <button type="submit">Login</button>

    </form>
    
</body>
</html>