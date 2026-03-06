<?php
// Niyoyita Cedrick - L4 SWD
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
    <title>Dashboard - CWSMS | Niyoyita Cedrick</title>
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
        
        .welcome-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .welcome-header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .welcome-header p {
            color: #667eea;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .dashboard-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .dashboard-card h3 {
            color: #555;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .dashboard-card .number {
            font-size: 48px;
            color: #667eea;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: white;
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
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="car.php">Car</a></li>
            <li><a href="packages.php">Packages</a></li>
            <li><a href="servicepackage.php">ServicePackage</a></li>
            <li><a href="payment.php">Payment</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <div class="welcome-header">
                <h1>Welcome, <?php echo $_SESSION['fullname'] ?? 'Niyoyita Cedrick'; ?>!</h1>
                <p>Car Washing Sales Management System</p>
            </div>
            
            <div class="dashboard-grid">
                <?php
                // Get counts
                $carCount = $conn->query("SELECT COUNT(*) as count FROM Car")->fetch_assoc()['count'] ?? 0;
                $packageCount = $conn->query("SELECT COUNT(*) as count FROM Package")->fetch_assoc()['count'] ?? 3;
                $serviceCount = $conn->query("SELECT COUNT(*) as count FROM ServicePackage")->fetch_assoc()['count'] ?? 0;
                $todayPayments = $conn->query("SELECT SUM(AmountPaid) as total FROM Payment WHERE PaymentDate = CURDATE()")->fetch_assoc()['total'] ?? 0;
                ?>
                
                <div class="dashboard-card">
                    <h3>Total Cars</h3>
                    <div class="number"><?php echo $carCount; ?></div>
                </div>
                
                <div class="dashboard-card">
                    <h3>Total Packages</h3>
                    <div class="number"><?php echo $packageCount; ?></div>
                </div>
                
                <div class="dashboard-card">
                    <h3>Total Services</h3>
                    <div class="number"><?php echo $serviceCount; ?></div>
                </div>
                
                <div class="dashboard-card">
                    <h3>Today's Revenue</h3>
                    <div class="number"><?php echo number_format($todayPayments, 0); ?> RWF</div>
                </div>
            </div>
            
            <div class="footer">
                Developed by Niyoyita Cedrick - L4 SWD
            </div>
        </div>
    </div>
</body>
</html>