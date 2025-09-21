<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "menu_system";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submissions
$message = "";
$messageType = "";

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_menu_item':
                $name = $_POST['item_name'];
                $price = $_POST['item_price'];
                $category = $_POST['item_category'];
                $description = $_POST['item_description'] ?? '';
                
                $stmt = $conn->prepare("INSERT INTO menu_items (name, price, category, description) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sdss", $name, $price, $category, $description);
                
                if ($stmt->execute()) {
                    $message = "Menu item added successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error adding menu item: " . $conn->error;
                    $messageType = "error";
                }
                $stmt->close();
                break;
                
            case 'add_table':
                $table_number = $_POST['table_number'];
                $capacity = $_POST['table_capacity'];
                $status = $_POST['table_status'];
                
                $stmt = $conn->prepare("INSERT INTO restaurant_tables (table_number, capacity, status) VALUES (?, ?, ?)");
                $stmt->bind_param("iis", $table_number, $capacity, $status);
                
                if ($stmt->execute()) {
                    $message = "Table added successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error adding table: " . $conn->error;
                    $messageType = "error";
                }
                $stmt->close();
                break;
                
            case 'delete_menu_item':
                $item_id = $_POST['item_id'];
                $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
                $stmt->bind_param("i", $item_id);
                
                if ($stmt->execute()) {
                    $message = "Menu item deleted successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error deleting menu item: " . $conn->error;
                    $messageType = "error";
                }
                $stmt->close();
                break;
                
            case 'delete_table':
                $table_id = $_POST['table_id'];
                $stmt = $conn->prepare("DELETE FROM restaurant_tables WHERE id = ?");
                $stmt->bind_param("i", $table_id);
                
                if ($stmt->execute()) {
                    $message = "Table deleted successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error deleting table: " . $conn->error;
                    $messageType = "error";
                }
                $stmt->close();
                break;
        }
    }
}

// Fetch existing menu items
$menu_query = "SELECT * FROM menu_items ORDER BY category, name";
$menu_result = $conn->query($menu_query);

// Fetch existing tables
$tables_query = "SELECT * FROM restaurant_tables ORDER BY table_number";
$tables_result = $conn->query($tables_query);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Restaurant Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .admin-dashboard {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .admin-header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: 300;
        }
        
        .admin-header p {
            margin: 10px 0 0 0;
            opacity: 0.8;
        }
        
        .admin-content {
            padding: 30px;
        }
        
        .admin-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .admin-tab {
            padding: 15px 30px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            color: #7f8c8d;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .admin-tab.active {
            color: #2c3e50;
            border-bottom-color: #3498db;
        }
        
        .admin-tab:hover {
            color: #2c3e50;
            background: #f8f9fa;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            margin-top: 0;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-success:hover {
            background: #229954;
        }
        
        .btn-logout {
            background: #95a5a6;
            color: white;
            position: absolute;
            top: 20px;
            right: 20px;
        }
        
        .btn-logout:hover {
            background: #7f8c8d;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .data-table th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .status-available {
            background: #d4edda;
            color: #155724;
        }
        
        .status-occupied {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-reserved {
            background: #fff3cd;
            color: #856404;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>
<body class="admin-container">
    <div class="admin-dashboard">
        <div class="admin-header">
            <button class="btn btn-logout" onclick="location.href='logout.php'">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
            <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> - Manage your restaurant</p>
        </div>
        
        <div class="admin-content">
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-tabs">
                <button class="admin-tab active" onclick="switchTab('menu')">
                    <i class="fas fa-utensils"></i> Menu Management
                </button>
                <button class="admin-tab" onclick="switchTab('tables')">
                    <i class="fas fa-chair"></i> Table Management
                </button>
                <button class="admin-tab" onclick="switchTab('overview')">
                    <i class="fas fa-chart-bar"></i> Overview
                </button>
            </div>
            
            <!-- Menu Management Tab -->
            <div id="menu-tab" class="tab-content active">
                <div class="form-section">
                    <h3><i class="fas fa-plus-circle"></i> Add New Menu Item</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_menu_item">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="item_name">Item Name *</label>
                                <input type="text" id="item_name" name="item_name" required>
                            </div>
                            <div class="form-group">
                                <label for="item_price">Price *</label>
                                <input type="number" id="item_price" name="item_price" step="0.01" min="0" required>
                            </div>
                            <div class="form-group">
                                <label for="item_category">Category *</label>
                                <select id="item_category" name="item_category" required>
                                    <option value="">Select Category</option>
                                    <option value="Appetizers">Appetizers</option>
                                    <option value="Main Course">Main Course</option>
                                    <option value="Desserts">Desserts</option>
                                    <option value="Beverages">Beverages</option>
                                    <option value="Salads">Salads</option>
                                    <option value="Soups">Soups</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="item_description">Description</label>
                            <textarea id="item_description" name="item_description" rows="3" placeholder="Optional description..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Menu Item
                        </button>
                    </form>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-list"></i> Current Menu Items</h3>
                    <?php if ($menu_result && $menu_result->num_rows > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $menu_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><span class="status-badge"><?php echo htmlspecialchars($row['category']); ?></span></td>
                                        <td>₹<?php echo number_format($row['price'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>
                                        <td>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_menu_item">
                                                <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this menu item?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-utensils"></i>
                            <h3>No Menu Items Found</h3>
                            <p>Add your first menu item using the form above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Table Management Tab -->
            <div id="tables-tab" class="tab-content">
                <div class="form-section">
                    <h3><i class="fas fa-plus-circle"></i> Add New Table</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_table">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="table_number">Table Number *</label>
                                <input type="number" id="table_number" name="table_number" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="table_capacity">Capacity *</label>
                                <input type="number" id="table_capacity" name="table_capacity" min="1" max="20" required>
                            </div>
                            <div class="form-group">
                                <label for="table_status">Status *</label>
                                <select id="table_status" name="table_status" required>
                                    <option value="available">Available</option>
                                    <option value="occupied">Occupied</option>
                                    <option value="reserved">Reserved</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Table
                        </button>
                    </form>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-chair"></i> Current Tables</h3>
                    <?php if ($tables_result && $tables_result->num_rows > 0): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Table Number</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $tables_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong>Table <?php echo $row['table_number']; ?></strong></td>
                                        <td><?php echo $row['capacity']; ?> seats</td>
                                        <td>
                                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_table">
                                                <input type="hidden" name="table_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this table?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-chair"></i>
                            <h3>No Tables Found</h3>
                            <p>Add your first table using the form above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Overview Tab -->
            <div id="overview-tab" class="tab-content">
                <div class="form-section">
                    <h3><i class="fas fa-chart-bar"></i> Restaurant Overview</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <h4>Menu Statistics</h4>
                            <p>Total Menu Items: <strong><?php echo $menu_result ? $menu_result->num_rows : 0; ?></strong></p>
                        </div>
                        <div class="form-group">
                            <h4>Table Statistics</h4>
                            <p>Total Tables: <strong><?php echo $tables_result ? $tables_result->num_rows : 0; ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.admin-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>