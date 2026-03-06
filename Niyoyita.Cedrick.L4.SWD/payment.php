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
    <title>Payment - CWSMS</title>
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
        
        .info-text {
            background: #e6f7ff;
            color: #0052cc;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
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
            <li><a href="car.php">Car</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="servicepackage.php">ServicePackage</a></li>
            <li><a href="payment.php" class="active">Payment</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="../login/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <h1 class="form-title">Process Payment</h1>
            
            <div class="form-container">
                <?php
                if(isset($_POST['submit'])) {
                    $amount = $conn->real_escape_string($_POST['amount']);
                    $date = $conn->real_escape_string($_POST['date']);
                    $record = $conn->real_escape_string($_POST['record']);
                    
                    // Check if payment already exists for this record
                    $check = $conn->query("SELECT * FROM Payment WHERE RecordNumber = $record");
                    if($check->num_rows > 0) {
                        echo '<div class="alert alert-error">Payment already processed for this service record!</div>';
                    } else {
                        $sql = "INSERT INTO Payment (AmountPaid, PaymentDate, RecordNumber) 
                                VALUES ('$amount', '$date', '$record')";
                        
                        if($conn->query($sql)) {
                            echo '<div class="alert alert-success">Payment recorded successfully!</div>';
                        } else {
                            echo '<div class="alert alert-error">Error: ' . $conn->error . '</div>';
                        }
                    }
                }
                ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="record">Select Service Record</label>
                        <select id="record" name="record" required>
                            <option value="">Select Record</option>
                            <?php
                            $services = $conn->query("
                                SELECT s.RecordNumber, s.ServiceDate, c.PlateNumber, c.DriverName, p.PackageName, p.PackagePrice
                                FROM ServicePackage s
                                JOIN Car c ON s.PlateNumber = c.PlateNumber
                                JOIN Package p ON s.PackageNumber = p.PackageNumber
                                LEFT JOIN Payment pm ON s.RecordNumber = pm.RecordNumber
                                WHERE pm.RecordNumber IS NULL
                                ORDER BY s.ServiceDate DESC
                            ");
                            while($service = $services->fetch_assoc()) {
                                echo "<option value='" . $service['RecordNumber'] . "'>";
                                echo "Record #" . $service['RecordNumber'] . " - " . $service['PlateNumber'] . " - " . $service['PackageName'] . " - " . number_format($service['PackagePrice'], 0) . " RWF";
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount Paid (RWF)</label>
                        <input type="number" id="amount" name="amount" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="date">Payment Date</label>
                        <input type="date" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <button type="submit" name="submit" class="btn">Process Payment</button>
                </form>
            </div>
            
            <div class="table-container">
                <h3>Payment History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Payment #</th>
                            <th>Record #</th>
                            <th>Plate Number</th>
                            <th>Driver</th>
                            <th>Amount Paid</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("
                            SELECT p.*, s.PlateNumber, c.DriverName 
                            FROM Payment p
                            JOIN ServicePackage s ON p.RecordNumber = s.RecordNumber
                            JOIN Car c ON s.PlateNumber = c.PlateNumber
                            ORDER BY p.PaymentDate DESC
                        ");
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['PaymentNumber'] . "</td>";
                            echo "<td>" . $row['RecordNumber'] . "</td>";
                            echo "<td>" . $row['PlateNumber'] . "</td>";
                            echo "<td>" . $row['DriverName'] . "</td>";
                            echo "<td>" . number_format($row['AmountPaid'], 0) . " RWF</td>";
                            echo "<td>" . $row['PaymentDate'] . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>