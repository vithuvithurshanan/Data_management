<!DOCTYPE html>
<html>
<head>
    <title>FACE ATTENDANCE SYSTEM</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="style.css"> 
    
    <!-- Boxicons for icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <a href="ui1.php" class="logo">
            DATA <span>MANAGEMENT</span>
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

    <!-- Main Section -->
    <section class="Login" id="Login">
        

        <div class="services-container">

            <!-- Add Staff -->
            <a href="add_employee.php">
                <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-user-plus' style="font-size: 40px; color: #007bff;"></i>
                        <h4>Add Staff</h4>
                        <p>
                            A staff management system helps add new employees efficiently.
                            It ensures personal, professional, and departmental data is recorded accurately.
                        </p>
                    </div>
                </div>
            </a>

            <!-- Update Staff -->
            <a href="update_emp.php">
                <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-edit' style="font-size: 40px; color: #28a745;"></i>
                        <h4>Update Staff</h4>
                        <p>
                            This feature allows updating staff info like designation, contact details, 
                            or department changes whenever needed.
                        </p>
                    </div>
                </div>
            </a>

            <!-- Delete Staff -->
            <a href="delete_employee.php">
                <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-user-x' style="font-size: 40px; color: #dc3545;"></i>
                        <h4>Delete Staff</h4>
                        <p>
                            The system allows secure removal of staff records when they resign or retire,
                            keeping the database clean and up-to-date.
                        </p>
                    </div>
                </div>
            </a>

            <!-- Staff Overview -->
            <a href="staff_details.php">
                <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-id-card' style="font-size: 40px; color: #ffc107;"></i>
                        <h4>Overview Details</h4>
                        <p>
                            The system enables quick access to staff profiles, roles, 
                            attendance, and work history for better decision-making.
                        </p>
                    </div>
                </div>
            </a>

        </div>
    </section>

</body>
</html>