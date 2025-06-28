<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
nav .btn:hover {
    color: black;
}
</style>
<body>
    <?php
    require_once 'config.php';
    session_start();
    
    $error_message = '';
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
        $Email = trim($_POST["Email"]);
        $Cpass = trim($_POST["Cpass"]);
    
        $stmt = $conn->prepare("SELECT id, Cpass FROM log_in WHERE Email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $Email);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result && $result->num_rows === 1) {
                $row = $result->fetch_assoc();
    
                if ($Cpass === $row["Cpass"]) {
                    $_SESSION["login"] = true;
                    $_SESSION["id"] = $row["id"];
                    header("Location: dash_bord.php");
                    exit();
                } else {
                    $error_message = "Wrong Password";
                }
            } else {
                $error_message = "User not registered";
            }
            $stmt->close();
        } else {
            $error_message = "Database error: " . $conn->error;
        }
    }
    $conn->close();
    ?>

    <header class="header">
        <a href="ui.php" class="logo">Data <span>Management</span></a>
        <i class="bx bx-menu" id="menu-icon"></i>
        <nav class="navbar">
            <a href="ui.php" class="">Home</a>
            <a href="ui.php">Contact</a>
            <a href="ui.php">About</a>
        </nav>
        <a href="st_login.php" class="btn"> Student Login</a>
    </header>

    <section class="Login" id="Login">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">LOGIN</h2>
              
                <form method="POST" action="">
                    <?php if (!empty($error_message)): ?>
                        <p style="color: red;"><?php echo $error_message; ?></p>
                    <?php endif; ?>

                    <div class="input-box">
                        <input type="email" name="Email" placeholder="Email" class="pass-word" required autofocus>
                        <input type="password" name="Cpass" placeholder="Password" class="pass-word" required>
                    </div>
                    <div class="aio">
                        <input type="submit" name="submit" value="Login" class="bt">
                        <a href="ui.php" class="btn">Cancel</a>
                    </div>
                </form>
                <a href="signup.php" class="btn">Create Account</a>
            </div>
        </div>
    </section>
</body>
</html>