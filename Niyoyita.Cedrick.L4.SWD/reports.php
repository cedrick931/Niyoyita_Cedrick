<?php
require_once 'config.php';
if(!isset($_SESSION['username'])) {
    header("Location: ../login/login.php");
    exit();
}

$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Reports - CWSMS</title>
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
        
        .report-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .report-header h3 {
            color: #333;
            font-size: 20px;
        }
        
        .date-selector {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .date-selector input[type="date"] {
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .date-selector button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .print-btn {
            background: #4299e1;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow-x: auto;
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
        
        .total-row {
            background: #f0f4f8;
            font-weight: bold;
        }
        
        .total-row td {
            border-top: 2px solid #667eea;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 16px;
        }
        
        @media print {
            .navbar, .report-header .date-selector, .print-btn, .main-content > .container > h1 {
                display: none;
            }
            
            .main-content {
                margin-top: 0;
                padding: 0;
            }
            
            .report-header {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            table th {
                background: #667eea;
                color: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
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
            
            .report-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .date-selector {
                flex-direction: column;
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
            <li><a href="payment.php">Payment</a></li>
            <li><a href="reports.php" class="active">Reports</a></li>
            <li><a href="../login/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <h1 class="form-title">Daily Revenue Reports</h1>
            
            <div class="report-header">
                <h3>Report for: <?php echo date('F j, Y', strtotime($selected_date)); ?></h3>
                <div class="date-selector">
                    <form method="GET" action="">
                        <input type="date" name="date" value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
                    </form>
                    <button onclick="window.print()" class="print-btn">Print Report</button>
                </div>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Plate Number</th>
                            <th>Package Name</th>
                            <th>Package Description</th>
                            <th>Amount Paid (RWF)</th>
                            <th>Payment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("
                            SELECT 
                                c.PlateNumber,
                                pkg.PackageName,
                                pkg.PackageDescription,
                                pay.AmountPaid,
                                pay.PaymentDate
                            FROM Payment pay
                            JOIN ServicePackage sp ON pay.RecordNumber = sp.RecordNumber
                            JOIN Car c ON sp.PlateNumber = c.PlateNumber
                            JOIN Package pkg ON sp.PackageNumber = pkg.PackageNumber
                            WHERE DATE(pay.PaymentDate) = '$selected_date'
                            ORDER BY pay.PaymentDate DESC
                        ");
                        
                        $total = 0;
                        if($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $total += $row['AmountPaid'];
                                echo "<tr>";
                                echo "<td>" . $row['PlateNumber'] . "</td>";
                                echo "<td>" . $row['PackageName'] . "</td>";
                                echo "<td>" . $row['PackageDescription'] . "</td>";
                                echo "<td>" . number_format($row['AmountPaid'], 0) . "</td>";
                                echo "<td>" . $row['PaymentDate'] . "</td>";
                                echo "</tr>";
                            }
                            echo "<tr class='total-row'>";
                            echo "<td colspan='3' style='text-align: right;'><strong>Total Revenue:</strong></td>";
                            echo "<td colspan='2'><strong>" . number_format($total, 0) . " RWF</strong></td>";
                            echo "</tr>";
                        } else {
                            echo "<tr><td colspan='5' class='no-data'>No payments recorded for this date</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>