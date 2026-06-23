<?php
session_start();
include 'db.php';

if($_SESSION['role']!="employee")
{
    header("Location: login.php");
}

$id = $_SESSION['id'];

$emp_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$emp_details = mysqli_fetch_assoc($emp_query);

$history = mysqli_query($conn, "SELECT * FROM leave_requests WHERE employee_id='$id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --bg-color: #8cb38d;
            --table-header: #1e2460; 
            --btn-green: #236c2a; 
            --card-dark-blue: #23225c; 
            --label-muted: #8e90bd; 
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color) ;
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            padding: 0;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 25px 20px;
            font-size: 1.3rem;
            font-weight: bold;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding-left: 0;
            margin-top: 15px;
            margin-bottom: 0;
        }

        .sidebar-item {
            padding: 14px 20px;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.2s ease;
        }

        .sidebar-item:hover, .sidebar-item.active {
            background-color: rgba(255, 255, 255, 0.25);
            padding-left: 25px;
        }

        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 40px;
            height: 100vh;
        }

        .header-section h2 {
            color: #ffffe0;
            font-size: 2.3rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-logout-custom {
            background-color: #388e3c;
            color: white ;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            border: none;
        }

        .content-section {
            display: none;
            margin-top: 30px;
        }

        .content-section.active {
            display: block;
        }

        .section-title {
            color: #1a331e;
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .profile-card {
            background-color: #ffffff ;
            padding: 35px 40px;
            border-radius: 18px;
            max-width: 550px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .profile-text {
            color: #333333;
            font-size: 1.15rem;
            margin-bottom: 15px;
        }

        .profile-text strong {
            color: #000000;
            font-weight: bold;
            display: inline-block;
            width: 150px; 
        }

        .emp {
            background-color: var(--card-dark-blue);
            padding: 40px;
            border-radius: 18px;
            max-width: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .emp h3 {
            color: #ffffff;
            font-size: 2.4rem;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .emp label {
            font-weight: bold;
            color: var(--label-muted);
            font-size: 1.05rem;
            margin-top: 15px;
            margin-bottom: 6px;
            display: block;
        }

        .emp .form-control {
            background-color: #ffffff ;
            color: #333333 ;
            border: none ;
            border-radius: 12px ;
            padding: 14px 18px ;
            font-size: 1.1rem ;
        }

        .emp .form-control::placeholder {
            color: #b0b0b0;
        }

        .emp select.form-control {
            margin-bottom: 20px ;
            height: auto ;
        }

        .btn-apply-leave {
            background-color: var(--btn-green) ;
            color: #ffffff ;
            font-weight: bold ;
            font-size: 1.1rem ;
            padding: 12px 30px ;
            border-radius: 10px ;
            border: none ;
            margin-top: 25px;
            transition: opacity 0.2s;
        }

        .btn-apply-leave:hover {
            opacity: 0.9;
        }

        .table {
            background-color: white ;
            border-radius: 12px ;
            overflow: hidden;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            background-color: var(--table-header) ;
            color: white ;
            text-align: center;
            padding: 14px;
            font-weight: 600;
            border: none ;
        }

        .table td {
            text-align: center;
            padding: 14px;
            vertical-align: middle;
            background-color: white ;
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">Menu Panel</div>
        <ul class="sidebar-menu">
            <li class="sidebar-item" onclick="showSection('employee-details')">Employee Details</li>
            <li class="sidebar-item" onclick="showSection('apply-leave')">Apply For Leave</li>
            <li class="sidebar-item" onclick="showSection('leave-history')">Leave History</li>
        </ul>
    </nav>

    <main class="main-container">
        
        <header class="header-section">
            <h2>Welcome <?php echo $_SESSION['name']; ?></h2>
            <div class="mb-3">
                <a href="logout.php" class="btn-logout-custom">Logout</a>
            </div>
        </header>

        <section id="employee-details" class="content-section">
            <h3 class="section-title">Employee Profile Summary</h3>
            <div class="profile-card">
                <p class="profile-text"><strong>Account Name:</strong> <?php echo htmlspecialchars($emp_details['fullname']); ?></p>
                <p class="profile-text mb-0"><strong>System Role:</strong> <?php echo ucfirst($emp_details['role']); ?></p>
            </div>
        </section>

        <section id="apply-leave" class="content-section">
            <div class="emp">
                <h3>Apply For Leave</h3>
                
                <form action="apply_leave.php" method="POST">
                    <select name="leave_type" class="form-control mb-2" required>
                        <option>Sick Leave</option>
                        <option>Casual Leave</option>
                        <option>Annual Leave</option>
                    </select>

                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control mb-2" required>

                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control mb-2" required>

                    <label style="display: none;">Reason</label>
                    <textarea name="reason" class="form-control" placeholder="Reason" rows="3" required></textarea>

                    <button type="submit" class="btn btn-apply-leave">
                        Apply Leave
                    </button>
                </form>
            </div>
        </section>

        <section id="leave-history" class="content-section">
            <h3 class="section-title">Leave History</h3>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $historyModal = mysqli_query($conn, "SELECT * FROM leave_requests WHERE employee_id='$id'");
                    while($row=mysqli_fetch_assoc($historyModal)){ 
                    ?>
                    <tr>
                        <td><?php echo $row['leave_type']; ?></td>
                        <td><?php echo $row['from_date']; ?></td>
                        <td><?php echo $row['to_date']; ?></td>
                        <td><?php echo $row['reason']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(sectionId) {
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));

            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => item.classList.remove('active'));

            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.add('active');
            }

            const clickedItem = Array.from(sidebarItems).find(item => item.getAttribute('onclick').includes(sectionId));
            if (clickedItem) {
                clickedItem.classList.add('active');
            }
        }
    </script>
</body>
</html>