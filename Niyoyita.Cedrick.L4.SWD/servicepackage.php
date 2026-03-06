<?php
require_once 'config.php';
if(!isset($_SESSION['username'])) {
    header("Location: ../login/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Records - CWSMS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .navbar ul {
            list-style: none;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }
        
        .navbar ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .navbar ul li a:hover,
        .navbar ul li a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .main-content {
            margin-top: 80px;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: white;
            font-size: 24px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            width: 100%;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #48bb78 0%, #2f855a 100%);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f56565 0%, #c53030 100%);
        }
        
        .btn-edit {
            background: #4299e1;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
        }
        
        .btn-delete {
            background: #f56565;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        .table-container h3 {
            margin-bottom: 20px;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        table tr:hover {
            background-color: #f7f7f7;
        }
        
        .action-btns {
            display: flex;
            gap: 10px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
        
        @media (max-width: 768px) {
            .navbar ul {
                flex-direction: column;
                align-items: center;
            }
            
            .navbar ul li {
                margin: 5px 0;
            }
            
            .main-content {
                margin-top: 120px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            table {
                font-size: 14px;
            }
            
            .action-btns {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="car.php">Car</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="servicepackage.php" class="active">ServicePackage</a></li>
            <li><a href="payment.php">Payment</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="../login/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <h1 class="form-title">Service Records</h1>
            
            <div class="form-container">
                <?php
                if(isset($_POST['submit'])) {
                    $date = $conn->real_escape_string($_POST['date']);
                    $plate = $conn->real_escape_string($_POST['plate']);
                    $package = $conn->real_escape_string($_POST['package']);
                    
                    $sql = "INSERT INTO ServicePackage (ServiceDate, PlateNumber, PackageNumber) 
                            VALUES ('$date', '$plate', '$package')";
                    
                    if($conn->query($sql)) {
                        echo '<div class="alert alert-success">Service record created successfully!</div>';
                    } else {
                        echo '<div class="alert alert-error">Error: ' . $conn->error . '</div>';
                    }
                }
                
                // Handle Delete
                if(isset($_GET['delete'])) {
                    $id = $conn->real_escape_string($_GET['delete']);
                    $conn->query("DELETE FROM ServicePackage WHERE RecordNumber = $id");
                    echo '<div class="alert alert-success">Record deleted successfully!</div>';
                }
                
                // Handle Update
                if(isset($_POST['update'])) {
                    $id = $conn->real_escape_string($_POST['id']);
                    $date = $conn->real_escape_string($_POST['date']);
                    $plate = $conn->real_escape_string($_POST['plate']);
                    $package = $conn->real_escape_string($_POST['package']);
                    
                    $sql = "UPDATE ServicePackage SET ServiceDate='$date', PlateNumber='$plate', PackageNumber='$package' 
                            WHERE RecordNumber=$id";
                    
                    if($conn->query($sql)) {
                        echo '<div class="alert alert-success">Record updated successfully!</div>';
                    }
                }
                ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="date">Service Date</label>
                        <input type="date" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="plate">Select Car</label>
                        <select id="plate" name="plate" required>
                            <option value="">Select Car</option>
                            <?php
                            $cars = $conn->query("SELECT PlateNumber, DriverName FROM Car");
                            while($car = $cars->fetch_assoc()) {
                                echo "<option value='" . $car['PlateNumber'] . "'>" . $car['PlateNumber'] . " - " . $car['DriverName'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="package">Select Package</label>
                        <select id="package" name="package" required>
                            <option value="">Select Package</option>
                            <?php
                            $packages = $conn->query("SELECT PackageNumber, PackageName, PackagePrice FROM Package");
                            while($pkg = $packages->fetch_assoc()) {
                                echo "<option value='" . $pkg['PackageNumber'] . "'>" . $pkg['PackageName'] . " - " . number_format($pkg['PackagePrice'], 0) . " RWF</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn">Create Service Record</button>
                </form>
            </div>
            
            <div class="table-container">
                <h3>Service Records</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Record #</th>
                            <th>Date</th>
                            <th>Plate Number</th>
                            <th>Driver</th>
                            <th>Package</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("
                            SELECT s.*, c.DriverName, p.PackageName, p.PackagePrice 
                            FROM ServicePackage s
                            JOIN Car c ON s.PlateNumber = c.PlateNumber
                            JOIN Package p ON s.PackageNumber = p.PackageNumber
                            ORDER BY s.ServiceDate DESC
                        ");
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['RecordNumber'] . "</td>";
                            echo "<td>" . $row['ServiceDate'] . "</td>";
                            echo "<td>" . $row['PlateNumber'] . "</td>";
                            echo "<td>" . $row['DriverName'] . "</td>";
                            echo "<td>" . $row['PackageName'] . "</td>";
                            echo "<td class='action-btns'>";
                            echo "<a href='?edit=" . $row['RecordNumber'] . "'><button class='btn-edit'>Edit</button></a>";
                            echo "<a href='?delete=" . $row['RecordNumber'] . "' onclick='return confirm(\"Are you sure?\")'><button class='btn-delete'>Delete</button></a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(isset($_GET['edit'])): 
                $editId = $_GET['edit'];
                $editResult = $conn->query("SELECT * FROM ServicePackage WHERE RecordNumber = $editId")->fetch_assoc();
            ?>
            <div class="form-container" style="margin-top: 30px;">
                <h3>Edit Service Record</h3>
                <form method="POST" action="">
                    <input type="hidden" name="id" value="<?php echo $editResult['RecordNumber']; ?>">
                    <div class="form-group">
                        <label for="edit_date">Service Date</label>
                        <input type="date" id="edit_date" name="date" value="<?php echo $editResult['ServiceDate']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_plate">Select Car</label>
                        <select id="edit_plate" name="plate" required>
                            <?php
                            $cars = $conn->query("SELECT PlateNumber, DriverName FROM Car");
                            while($car = $cars->fetch_assoc()) {
                                $selected = ($car['PlateNumber'] == $editResult['PlateNumber']) ? 'selected' : '';
                                echo "<option value='" . $car['PlateNumber'] . "' $selected>" . $car['PlateNumber'] . " - " . $car['DriverName'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_package">Select Package</label>
                        <select id="edit_package" name="package" required>
                            <?php
                            $packages = $conn->query("SELECT PackageNumber, PackageName FROM Package");
                            while($pkg = $packages->fetch_assoc()) {
                                $selected = ($pkg['PackageNumber'] == $editResult['PackageNumber']) ? 'selected' : '';
                                echo "<option value='" . $pkg['PackageNumber'] . "' $selected>" . $pkg['PackageName'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update Record</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>