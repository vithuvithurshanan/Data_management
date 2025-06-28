<?php
session_start();

$servername = "localhost";
$username = "root1";
$password = "Vithu0001";
$dbname = "ati_Data";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = '';
$rows = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_input'])) {
    $search = trim($_POST['search_input']);
}

if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM st_aff WHERE Sf_type = 'Visiting Lectures' AND Sf_no LIKE ?");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("s", $searchParam);
} else {
    $stmt = $conn->prepare("SELECT * FROM st_aff WHERE Sf_type = 'Visiting Lectures'");
}

$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Search Visiting Lecturers</title>
    <link rel="stylesheet" href="style.css" />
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
            padding: 2rem 1rem;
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

      

        .table-wrapper {
            margin-top: 20px;
            overflow-x: auto;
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

        tr:nth-child(even){background:#fafcff; color: black;}
tr:nth-child(odd){background:#e9f0ff; color: lightslategrey;}

        tr:hover {
            background-color: rgb(104, 101, 101);
            color: white;
        }

      
    </style>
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

<section>
    <div class="search-container">
        <h1>Search Visiting Lecturers</h1>
        <form method="POST" action="">
            <input
                type="text"
                name="search_input"
                class="search-bar"
                placeholder="Search by Staff Number ..."
                value="<?= htmlspecialchars($search) ?>"
            />
            <button type="submit" class="bt">Search</button>
        </form>

        <?php if (!empty($rows)): ?>
        <div class="table-wrapper">
            <table id="myTable">
                <thead>
                    <tr>
                        <th>Staff Name</th>
                        <th>Staff No</th>
                        <th>Date of Birth</th>
                        <th>Address</th>
                        <th>NIC</th>
                        <th>Gender</th>
                        <th>Staff Type</th>
                        <th>Salary</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Religion</th>
                        <th>Image</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r["Sf_name"]) ?></td>
                        <td><?= htmlspecialchars($r["Sf_no"]) ?></td>
                        <td><?= htmlspecialchars($r["Dob"]) ?></td>
                        <td><?= htmlspecialchars($r["Address"]) ?></td>
                        <td><?= htmlspecialchars($r["Nic"]) ?></td>
                        <td><?= htmlspecialchars($r["Gender"]) ?></td>
                        <td><?= htmlspecialchars($r["Sf_type"]) ?></td>
                        <td><?= htmlspecialchars($r["Salary"]) ?></td>
                        <td><?= htmlspecialchars($r["Phone"]) ?></td>
                        <td><?= htmlspecialchars($r["Email"]) ?></td>
                        <td><?= htmlspecialchars($r["Religion"]) ?></td>
                        <td>
                            <?php if (!empty($r["pic"])): ?>
                                <img src="staff/<?= htmlspecialchars($r["pic"]) ?>" alt="Staff Image" width="160" />
                            <?php else: ?>
                                &mdash;
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p>No results found.</p>
        <?php endif; ?>

        <br />
        <a href="students_details.php" class="btn">BACK</a>
        <button id="download" class="bt">Download PDF</button>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const { jsPDF } = window.jspdf;

    document.getElementById("download").addEventListener("click", () => {
        const table = document.getElementById("myTable");
        if (!table) {
            alert("No table to download!");
            return;
        }

        html2canvas(table, {
            allowTaint: true,
            useCORS: true,
            scale: 2
        }).then(canvas => {
            const imgData = canvas.toDataURL("image/png");
            const pdf = new jsPDF({ orientation: "landscape" });
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 0, 10, pdfWidth, pdfHeight);
            pdf.save("Visiting_Lecturers.pdf");
        });
    });
});
</script>

</body>
</html>
