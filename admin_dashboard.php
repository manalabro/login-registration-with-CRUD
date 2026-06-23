<?php
session_start();
include 'db.php';

if(isset($_POST['add_employee']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>alert('Email already exists');</script>";
    }
    else
    {
        mysqli_query($conn, "INSERT INTO users(fullname,email,password,role) VALUES('$fullname','$email','$password','$role')");
        header("Location: admin_dashboard.php");
        exit();
    }
}

if($_SESSION['role'] != "admin")
{
    header("Location: login.php");
}

$employees = mysqli_query($conn, "SELECT * FROM users WHERE role='employee'");

$leaves = mysqli_query($conn, "SELECT leave_requests.*, users.fullname FROM leave_requests JOIN users ON leave_requests.employee_id = users.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --bg-color: #8cb38d; 
            --table-header: #1e2460; 
            --btn-green: #388e3c;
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

        /* --- Workspace Main Container --- */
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
            background-color: var(--btn-green);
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

        .btn-custom-action {
            background-color: var(--btn-green) ;
            color: white ;
            font-weight: 500;
            padding: 6px 16px;
            margin: 0 2px;
            border-radius: 5px;
            border: none;
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">Menu Panel</div>
        <ul class="sidebar-menu">
            <li class="sidebar-item" onclick="showSection('admin-details')">Admin Details</li>
            <li class="sidebar-item" onclick="showSection('employee-records')">Employee Records</li>
            <li class="sidebar-item" onclick="showSection('leave-requests')">Leave Requests</li>
        </ul>
    </nav>

    <main class="main-container">
        
        <header class="header-section">
            <h2>Welcome Admin: <?php echo $_SESSION['name']; ?></h2>
            <div class="mb-3">
                <a href="logout.php" class="btn-logout-custom">Logout</a>
            </div>
        </header>

        <section id="admin-details" class="content-section">
            <h3 class="section-title">Admin Profile Summary</h3>
            <div class="p-4" style="background: white; border-radius: 12px; max-width: 500px;">
                <p><strong>Account Name:</strong> <?php echo $_SESSION['name']; ?></p>
                <p><strong>System Role:</strong> <?php echo ucfirst($_SESSION['role']); ?></p>
            </div>
        </section>

        <section id="employee-records" class="content-section">
            <h3 class="section-title">Employee Records</h3>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($employees)){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['fullname']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-custom-action" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id']; ?>">
                                Edit
                            </button>
                            <a href="delete_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-custom-action text-decoration-none">
                                Delete
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="edit<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="update_employee.php" method="POST">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Employee</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="text" name="fullname" class="form-control mb-2" value="<?php echo $row['fullname']; ?>" required>
                                        <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </tbody>
            </table>

            <div class="mt-3">
                <button class="btn btn-custom-action" style="padding: 10px 24px;" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    Add New Employee
                </button>
            </div>
        </section>

        <section id="leave-requests" class="content-section">
            <h3 class="section-title">Leave Requests</h3>
            
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($leave = mysqli_fetch_assoc($leaves)){ ?>
                    <tr>
                        <td><?php echo $leave['fullname']; ?></td>
                        <td><?php echo $leave['leave_type']; ?></td>
                        <td><?php echo $leave['from_date']; ?></td>
                        <td><?php echo $leave['to_date']; ?></td>
                        <td><?php echo $leave['reason']; ?></td>
                        <td><?php echo $leave['status']; ?></td>
                        <td>
                            <a href="approve_leave.php?id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-custom-action text-decoration-none">
                                Approve
                            </a>
                            <a href="reject_leave.php?id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-custom-action text-decoration-none">
                                Reject
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

    <div class="modal fade" id="addEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content emp-box">
                <form method="POST">
                    <div class="modal-header emp-top">
                        <h5 class="modal-title emp-heading">Add Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body emp-body">
                        <input type="text" name="fullname" class="form-control mb-3" placeholder="Full Name" required>
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                        <select name="role" class="form-control mb-3" required>
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="modal-footer emp-bottom">
                        <button type="submit" name="add_employee" class="btn btn-success w-100">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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