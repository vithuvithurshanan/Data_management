
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Bar Example</title>
    <link rel="stylesheet" href="style.css"> 
     <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 95%;
            margin: 0 auto;
            padding: 20px;
           
        }

      

        h1 {
            margin-top: 30px;
            font-size: 24px;
        }

        .search-container {
           
            padding: 12rem;
            border-radius: 8px;
        }

        .search-bar {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #70aaec;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        input[type="submit"] {
            padding: 10px 16px;
            background-color: rgb(139, 125, 219);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .table-wrapper {
          
            margin-top: 20px;
        }

        table {
            font-size: 15px;
            min-width: 1200px;
            border-collapse: collapse;
            width: 100%;
           
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            color: #333;
        }

        tr:nth-child(even) {
            background-color:rgb(61, 60, 60);
        } tr:nth-child(odd) {
            background-color:rgb(155, 150, 150);
        }

        tr:hover {
            background-color:rgb(104, 101, 101);
        }
       tbody{
        color: black;

       }
    </style>
</head>
<body>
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
    </header><br><br>
    <section>
    <div class="search-container">
   
    <h1>Search First year IT</h1>
    <form method="POST" action="">
        <input type="text" name="search" class="search-bar" placeholder="Search by Admission Number ..." required>
     <button type="submit" class="bt" value="Search">Search</button>
    </form>

   <?php
   session_start();
$servername = "localhost";
$username = "root1";
$password = "Vithu0001";
$dbname = "ati_Data";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = $_POST['search'];
}

if (!empty($search)) {
    // Search with Admission Number
    $stmt = $conn->prepare("SELECT * FROM stu_dent WHERE Dep = '1st Year IT' AND Add_no LIKE ?");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("s", $searchParam);
} else {
    // Show all 2nd Year English students
    $stmt = $conn->prepare("SELECT * FROM stu_dent WHERE Dep = '1st Year IT'");
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<div class="table-wrapper">';
            echo "<table id='myTable'>
                    <thead>
                        <tr>
                            <th>Admission No</th>
                            <th>Student Name</th>
                            <th>Date of Birth</th>
                            <th>Address</th>
                            <th>NIC</th>
                            <th>Department</th>
                            <th>Religion</th>
                            <th>Phone No</th>
                            <th>Email</th>
                            <th>Submitted Docs</th>
                            <th>Gender</th>
                            <th>Image</th>
                        </tr>
                    </thead><tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row["Add_no"]) . "</td>
                        <td>" . htmlspecialchars($row["St_name"]) . "</td>
                        <td>" . htmlspecialchars($row["Dob"]) . "</td>
                        <td>" . htmlspecialchars($row["Address"]) . "</td>
                        <td>" . htmlspecialchars($row["Nic"]) . "</td>
                        <td>" . htmlspecialchars($row["Dep"]) . "</td>
                        <td>" . htmlspecialchars($row["Religion"]) . "</td>
                        <td>" . htmlspecialchars($row["Phone_no"]) . "</td>
                        <td>" . htmlspecialchars($row["Email"]) . "</td>
                        <td>" . htmlspecialchars($row["Submit_doc"]) . "</td>
                        <td>" . htmlspecialchars($row["Gender"]) . "</td>
                         <td><img src='uploads/". htmlspecialchars($row["pic"]). "' alt='Student Image' width='100px'></td>

                      </tr>";
            }
            echo "</tbody></table></div>";
        }else {
    echo "<p>No results found.</p>";
}

$stmt->close();
$conn->close();
?>
    </div>
     <button id="download" class="bt">Download PDF</button>
    <a href="students_details.php" class="btn">BACK</a>
    </section>
   

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const { jsPDF} = window.jspdf;

    document.getElementById("download").addEventListener("click", () => {
        const table = document.getElementById("myTable");
        html2canvas(table, {
            allowTaint: true,
            useCORS: true,
            scale: 2
}).then(canvas => {
            const imgData = canvas.toDataURL("image/png");
            const pdf = new jsPDF({ orientation: "landscape"});
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 0, 10, pdfWidth, pdfHeight);
            pdf.save("1st_Year_IT_Students_With_Images.pdf");
});
    });
}); </script>
</body>
</html> 