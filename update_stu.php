<!DOCTYPE html>
<html>
    <head>
        <title>Search Student</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css"> 
        <style>
            .error { color: red; }
            .success { color: green; }
        </style>
    </head>
    <body>
        <header class="header">
            <a href="ui1.php" class="logo">
                Data <span>Management</span>
            </a>
            <i class="bx bx-menu" id="menu-icon"></i>
            <nav class="navbar">
                <a href="ui1.php" class="">Home</a>
                <a href="ui1.php">Contact</a>
                <a href="ui1.php">About</a>
                <a href="dash_bord.php">Dashboard</a>
            </nav>
            <a href="logout.php" class="btn">LOGOUT</a>   
        </header>
        <section class="Login">
          <div class="wraper1">
            <div class="testimonials-items">
                <form method="post" action="">
                    <h2>Search Student to Update</h2>
                    <div class="input-box">
                        <input type="text" name="Add_no" placeholder="Enter Student ID (Add_no)" required>
                    </div>
                    <button type="submit" name="search" class="bt">Search</button>
                    <a href="dash_bord.php" class="btn">Cancel</a>
                </form>
                <?php
                if (isset($_POST['search'])) {
                    require_once 'config.php';
                    if ($conn->connect_error) {
                        die("<div class='error'>Connection failed: ". $conn->connect_error. "</div>");
                    }

                    $Add_no = htmlspecialchars($_POST['Add_no']); // Prevent XSS

                    $stmt = $conn->prepare("SELECT * FROM stu_dent WHERE Add_no = ?");
                    $stmt->bind_param("s", $Add_no);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        echo "<div class='success'>Student Found! Redirecting...</div>";
                        echo "<script>setTimeout(function(){ window.location.href = 'update_st.php?Add_no=" . urlencode($Add_no) . "';}, 1500);</script>";
                    } else {
                        echo "<div class='error'>Student Not Found!</div>";
                    }
                    $stmt->close();
                    $conn->close();
                }
                ?>
            </div>
          </div>
        </section>
    </body>
</html>