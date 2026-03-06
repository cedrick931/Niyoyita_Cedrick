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
    <title>Service Packages - CWSMS</title>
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
        
        .package-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
        }
        
        .package-name {
            color: #667eea;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .package-desc {
            color: #666;
            margin-bottom: 10px;
        }
        
        .package-price {
            color: #333;
            font-size: 24px;
            font-weight: bold;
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
            <li><a href="packages.php" class="active">Packages</a></li>
            <li><a href="servicepackage.php">ServicePackage</a></li>
            <li><a href="payment.php">Payment</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="../login/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <div class="container">
            <h1 class="form-title">Service Packages</h1>
            
            <!-- Package Cards -->
            <?php
            $result = $conn->query("SELECT * FROM Package");
            while($row = $result->fetch_assoc()) {
                echo '<div class="package-card">';
                echo '<div class="package-name">' . $row['PackageName'] . '</div>';
                echo '<div class="package-desc">' . $row['PackageDescription'] . '</div>';
                echo '<div class="package-price">' . number_format($row['PackagePrice'], 0) . ' RWF</div>';
                echo '</div>';
            }
            ?>
            
            <div class="table-container" style="margin-top: 30px;">
                <h3>Package Details</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Package Name</th>
                            <th>Description</th>
                            <th>Price (RWF)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM Package");
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['PackageName'] . "</td>";
                            echo "<td>" . $row['PackageDescription'] . "</td>";
                            echo "<td>" . number_format($row['PackagePrice'], 0) . "</td>";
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