<?php

session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$timeout = 10;
if (time() - $_SESSION["last_activity"] > $timeout) {
    session_unset();
    session_destroy();
    header("Location: index.php?");
    exit();
}
$_SESSION["last_activity"] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workout Dashboard</title>
    
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION["user"]; ?></h2>
    <p>Role: <?php echo $_SESSION["role"]; ?></p>

    <h3>🏋️ Basic Workouts</h3>
    <ul>
        <li>Push-ups</li>
        <li>Squats</li>
        <li>Jumping Jacks</li>
    </ul>

    <?php if ($_SESSION["role"] === "VIP"): ?>
        <div style="border:2px solid gold; padding: 10px;">
          <h3>👑 Gold VIP Box</h3>  
          <p>Personal Trainer Videos</p>
          <p>Advanced Workout Plans</p>
        </div>
    
        <?php endif; ?>

        <p><strong>Logged in at:</strong> <?php echo $_SESSION["login_time"]; ?></p>
        <br>
        <a href="logout.php">Logout</a>
</body>
</html>