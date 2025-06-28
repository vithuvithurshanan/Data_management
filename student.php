<html>
    <head>
        <title>DATA MANAGEMENT SYSTEM</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css"> 
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
   
    </head>
    <body>
        <header class="header">
        <link rel="javascript" href="script.js"> 
            <a href="ui1.php" class="logo">
                DATA <span>MANAGEMENT</span>
            </a>
              <i class="bx bx-menu" id="menu-icon"></i>
            <nav class="navbar">
                <a href="ui1.php" class="">Home</a>
                              <a href="ui1.php" >Contact</a>
                <a href="ui1.php">About</a>
<a href="dash_bord.php">Dashboard</a>
            </nav>
            <a href="logout.php" class="btn" >LOGOUT</a> 
        </header>
        <section class="Login" id="Login">
            
            <div class="services-container"> <a href="add_student.php">             
                   <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-user-plus' style="font-size: 40px; color: #007bff;"></i>
                        <h4>
                            Add Students
                        </h4>
                        <p>
                           A student management system helps add new students efficiently. It ensures that personal and academic information is recorded accurately for smooth operations.

                        </p>
                    </div>
                </div></a>
                <a href="update_stu.php">
                <div class="services-box">
                    <div class="services-info">
                        <i class='bx bx-edit' style="font-size: 40px; color: #28a745;"></i>
                        <h4>
                            Update Students
                        </h4>
                        <p>
                            This feature enables updating student data when changes occur—like address, contact info, or academic performance.

                        </p>
                    </div>
                </div></a>
                <a href="delete_student.php">
                <div class="services-box">
                    <div class="services-info">
                         <i class='bx bx-user-x' style="font-size: 40px; color: #dc3545;"></i>
                        <h4>
                           Delete Students
                        </h4>
                        <p>
                           The system provides a secure way to remove student records when necessary, ensuring outdated data is cleared safely.
 
                        </p>
                    </div>
                </div></a>
                 <a href="students_details.php">
                <div class="services-box">
                    <div class="services-info">
                         <i class='bx bx-id-card' style="font-size: 40px; color: #ffc107;"></i>
                        <h4>
                            Overview Details                        </h4>
                        <p>
                            The system allows staff to view student details easily. It gives quick access to profiles, academic history, and attendance records.

                        </p>
                    </div>
                </div></a>
            </div>
        </section>
    </body>
</html>