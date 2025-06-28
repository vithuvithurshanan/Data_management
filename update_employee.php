<!DOCTYPE html>
<html>
<head>
    <title>Update Staff</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .error { color: red; }
        .success { color: green; }
        .pass-word {
            background-color: #080808;
            color: white;
            border-radius: 20px;
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            box-sizing: border-box;
        }
        select.pass-word {
            width: 100%;
            padding: 10px;
        }
        textarea.pass-word {
            width: 100%;
        }
        .alert {
            color: green;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="ui1.php" class="logo">Data<span>Management</span></a>
        <nav class="navbar">
            <a href="ui1.php" class="">Home</a>
            <a href="ui1.php">Contact</a>
            <a href="ui1.php">About</a>
            <a href="dash_bord.php">Dashboard</a>
        </nav>
        <a href="logout.php" class="btn">LOGOUT</a>   
    </header>

    <section class="add" id="add">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Update Staff</h2>
                
                <?php
                require_once 'config.php';
                
                // Check if form is submitted
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
                    // Get and sanitize form data
                    $Sf_no = trim(htmlspecialchars($_POST['Sf_no']));
                    $Sf_name = trim(htmlspecialchars($_POST['Sf_name']));
                    $Dob = trim(htmlspecialchars($_POST['Dob']));
                    $Address = trim(htmlspecialchars($_POST['Address']));
                    $Nic = trim(htmlspecialchars($_POST['Nic']));
                    $Religion = trim(htmlspecialchars($_POST['Religion']));
                    $Sf_type = trim(htmlspecialchars($_POST['Sf_type']));
                    $Gender = trim(htmlspecialchars($_POST['Gender']));
                    $Phone = trim(htmlspecialchars($_POST['Phone']));
                    $Email = trim(htmlspecialchars($_POST['Email']));
                    $Salary = trim(htmlspecialchars($_POST['Salary']));

                    // Update query for staff
                    $stmt = $conn->prepare("UPDATE st_aff SET 
                        Sf_name=?, Dob=?, Address=?, Nic=?, Religion=?, 
                        Sf_type=?, Gender=?, Phone=?, Email=?, Salary=? 
                        WHERE Sf_no=?");
                    
                    $stmt->bind_param("sssssssssss", 
                        $Sf_name, $Dob, $Address, $Nic, $Religion, 
                        $Sf_type, $Gender, $Phone, $Email, $Salary, $Sf_no);

                    if ($stmt->execute()) {
                        echo '<div id="successMessage" class="alert">
                                <h3>Staff updated successfully!</h3>
                              </div>';
                        echo '<script>
                                setTimeout(function(){
                                    window.location.href = "staff.php";
                                }, 1000);
                              </script>';
                              exit();
                    } else {
                        echo "<div class='error'>Failed to update staff: " . $conn->error . "</div>";
                    }
                    $stmt->close();
                }

                // Check if we're editing an existing staff record
                if (isset($_GET['Sf_no'])) {
                    $Sf_no = htmlspecialchars($_GET['Sf_no']);
                    $stmt = $conn->prepare("SELECT * FROM st_aff WHERE Sf_no = ?");
                    $stmt->bind_param("s", $Sf_no);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                    } else {
                        echo "<div class='error'>Staff member not found!</div>";
                        exit;
                    }
                    $stmt->close();
                } else {
                    echo "<div class='error'>Invalid request!</div>";
                    exit;
                }
                ?>

                <form id="staffform" action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
                    <input type="hidden" name="Sf_no" value="<?php echo $row['Sf_no']; ?>">
                    
                    <div class="hi">
                        <div class="input-box">
                            <label>Staff Name</label>
                            <input type="text" name="Sf_name" value="<?php echo isset($row['Sf_name']) ? $row['Sf_name'] : ''; ?>" required>

                            <label>Date of Birth</label>
                            <input type="date" name="Dob" value="<?php echo isset($row['Dob']) ? $row['Dob'] : ''; ?>" required>
                        </div>

                        <div class="input-box">
                            <label>Address</label>
                            <input type="text" name="Address" value="<?php echo $row['Address']; ?>" required>

                            <label>NIC</label>
                            <input type="number" name="Nic" value="<?php echo $row['Nic']; ?>" required>
                        </div>

                        <div class="input-box">
                            <label>Staff Type</label>
                            <select name="Sf_type" required>
                                <option value="Permenent Lectures" <?php if ($row['Sf_type'] == 'Permenent Lectures') echo 'selected'; ?>>Permanent Lectures</option>
                                <option value="Visiting Lectures" <?php if ($row['Sf_type'] == 'Visiting Lectures') echo 'selected'; ?>>Visiting Lectures</option>
                                <option value="Non Accadamy Staff" <?php if ($row['Sf_type'] == 'Non Accadamy Staff') echo 'selected'; ?>>Non Academy Staff</option>
                                <option value="Management Staff" <?php if ($row['Sf_type'] == 'Management Staff') echo 'selected'; ?>>Management Staff</option>
                                <option value="Other" <?php if ($row['Sf_type'] == 'Other') echo 'selected'; ?>>Other</option>
                            </select>
                        </div>

                        <div class="input-box">
                            <label>Religion</label>
                            <select name="Religion" required>
                                <option value="Hindu" <?php if ($row['Religion'] == 'Hindu') echo 'selected'; ?>>Hindu</option>
                                <option value="Christian" <?php if ($row['Religion'] == 'Christian') echo 'selected'; ?>>Christian</option>
                                <option value="Islam" <?php if ($row['Religion'] == 'Islam') echo 'selected'; ?>>Islam</option>
                                <option value="Buddhis" <?php if ($row['Religion'] == 'Buddhis') echo 'selected'; ?>>Buddhist</option>
                            </select>
                        </div>

                        <div class="input-box">
                            <label>Basic Salary</label>
                            <input type="number" name="Salary" value="<?php echo $row['Salary']; ?>" required>
                        </div>

                        <div class="input-box">
                            <label>Gender</label>
                            <select name="Gender" required>
                                <option value="Male" <?php if ($row['Gender'] == 'Male') echo 'selected'; ?>>Male</option>
                                <option value="Female" <?php if ($row['Gender'] == 'Female') echo 'selected'; ?>>Female</option>
                                <option value="Other" <?php if ($row['Gender'] == 'Other') echo 'selected'; ?>>Other</option>
                            </select>
                        </div>

                        <div class="input-box">
                            <label>Phone Number</label>
                            <input type="number" name="Phone" value="<?php echo $row['Phone']; ?>" required>

                            <label>Email</label>
                            <input type="email" name="Email" value="<?php echo $row['Email']; ?>" required>
                        </div>
                        
                        <button type="submit" name="submit" class="bt">Update Staff</button>
                        <a href="dash_bord.php" class="btn">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
</html>