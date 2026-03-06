<?php
require_once 'config.php';  

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Management - CWSMS | Niyoyita Cedrick</title>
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
        
        .student-info {
            text-align: center;
            color: white;
            margin-bottom: 10px;
            font-weight: 600;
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
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="car.php" class="active">Car</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="servicepackage.php">ServicePackage</a></li>
            <li><a href="payment.php">Payment</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <div class="student-info">Niyoyita Cedrick - L4 SWD</div>
            <h1 class="form-title">Car Registration</h1>
            
            <div class="form-container">
                <?php
                if(isset($_POST['submit'])) {
                    $plate = $conn->real_escape_string($_POST['plate']);
                    $type = $conn->real_escape_string($_POST['type']);
                    $size = $conn->real_escape_string($_POST['size']);
                    $driver = $conn->real_escape_string($_POST['driver']);
                    $phone = $conn->real_escape_string($_POST['phone']);
                    
                    $sql = "INSERT INTO Car (PlateNumber, CarType, CarSize, DriverName, PhoneNumber) 
                            VALUES ('$plate', '$type', '$size', '$driver', '$phone')";
                    
                    if($conn->query($sql)) {
                        echo '<div class="alert alert-success">Car registered successfully!</div>';
                    } else {
                        echo '<div class="alert alert-error">Error: ' . $conn->error . '</div>';
                    }
                }
                ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="plate">Plate Number</label>
                        <input type="text" id="plate" name="plate" required>
                    </div>
                    <div class="form-group">
                        <label for="type">Car Type</label>
                        <input type="text" id="type" name="type" required>
                    </div>
                    <div class="form-group">
                        <label for="size">Car Size</label>
                        <select id="size" name="size" required>
                            <option value="">Select Size</option>
                            <option value="Small">Small</option>
                            <option value="Medium">Medium</option>
                            <option value="Large">Large</option>
                            <option value="SUV">SUV</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="driver">Driver Name</label>
                        <input type="text" id="driver" name="driver" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <button type="submit" name="submit" class="btn">Register Car</button>
                </form>
            </div>
            
            <div class="table-container">
                <h3>Registered Cars</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Plate Number</th>
                            <th>Car Type</th>
                            <th>Size</th>
                            <th>Driver Name</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM Car ORDER BY PlateNumber DESC");
                        if($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['PlateNumber'] . "</td>";
                                echo "<td>" . $row['CarType'] . "</td>";
                                echo "<td>" . $row['CarSize'] . "</td>";
                                echo "<td>" . $row['DriverName'] . "</td>";
                                echo "<td>" . $row['PhoneNumber'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align: center;'>No cars registered yet</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>