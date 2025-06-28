<?php
/* ---------------- 1. CONNECT ------------------------------------------------ */
session_start();
$conn = new mysqli("localhost","root1","Vithu0001","ati_Data");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

/* ---------------- 2. BUILD THE RESULT SET ----------------------------------- */
$results = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {          // user clicked “Search”
    $search = trim($_POST["search"]);

    if ($search !== '') {                             // filtered query
        $stmt  = $conn->prepare(
            "SELECT * FROM stu_dent
             WHERE Add_no LIKE ? OR St_name LIKE ?"
        );
        $param = "%{$search}%";
        $stmt->bind_param("ss", $param, $param);
    } else {                                          // empty box → all rows
        $stmt = $conn->prepare("SELECT * FROM stu_dent");
    }
} else {                                              // FIRST page load (GET)
    $stmt = $conn->prepare("SELECT * FROM stu_dent"); // <‑‑ this line is new
}

$stmt->execute();
$results = $stmt->get_result();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Search Student</title>

    <link rel="stylesheet" href="style.css" />
    <style>
/* 2. ---------- trimmed CSS (duplicate or unused rules removed) --------------- */

    .search-bar{width:100%;padding:10px;border:1px solidrgb(143, 181, 224);border-radius:4px;margin-bottom:10px;font-size:16px;}
        .table-wrapper{margin-top:20px;}
    table{border-collapse:collapse;width:100%;min-width:1200px;box-shadow:0 0 5px rgba(0,0,0,.1);}
    th,td{border:1px solid #ddd;padding:10px 12px;text-align:left;white-space:nowrap;font-size:15px;}
    th{background:#f0f0f0; color:rgb(48, 49, 49);}
    tr:nth-child(even){background:#f7f7f7; color: black;}
     tr:nth-child(odd){background:#70aaec; color: lightslategray;}
    tr:hover{background:#e6e6e6;}
    </style>

    <!-- 3. ---------- ONE copy of each library only ---------------------------- -->
   </head>
<body>

<header class="header">
    <a href="ui1.php" class="logo">DATA <span>MANAGEMENT</span></a>
    <nav class="navbar">
        <a href="ui1.php">Home</a>
        <a href="ui1.php">Contact</a>
        <a href="ui1.php">About</a>
        <a href="dash_bord.php">Dashboard</a>
    </nav>
    <a href="logout.php" class="btn">LOGOUT</a>
</header>

<section class="search-container"><!-- 4. added opening <section> -->
    <br><br>
    <h1>Search Student</h1>

    <form method="POST" action="">
        <input
            type="text"
            name="search"
            class="search-bar"
            placeholder="Search by Admission Number or Name …"
            required
        />
       <button type="submit" class="bt">Search</button>
    </form><?php
 $search = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = $_POST['search'];
}

if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM stu_dent WHERE Add_no LIKE ? OR St_name LIKE ?");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
} else {
     $stmt = $conn->prepare("SELECT * FROM stu_dent ORDER BY Add_no");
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
                        <td><img src='uploads/". htmlspecialchars($row["pic"]). "' alt='Student Image' width='160'></td>

                      </tr>";
            }
            echo "</tbody></table></div>";
        } else {
            echo "<p>No results found.</p>";
        }

        $stmt->close();
        $conn->close();
        ?>
</section><!-- matching close -->

<a href="students_details.php" class="btn">BACK</a>
<button id="download" class="bt">Download PDF</button>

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
            pdf.save("Students_With_Images.pdf");
});
    });
}); </script>
</body>
</html>
