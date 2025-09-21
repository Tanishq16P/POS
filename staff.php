<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Restaurant POS System</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
  <div class="container">
    <aside class="sidebar">
      <div class="logo">
        <i class="fas fa-utensils"></i>
        HighOnn POS
      </div>
      <ul class="nav">
        <li class="nav-item active" onclick="navigateTo('menu')">
          <i class="fas fa-book-open"></i>
          Menu
        </li>
        <li class="nav-item" onclick="navigateTo('table')">
          <i class="fas fa-table"></i>
          Tables
        </li>
        <li class="nav-item" onclick="navigateTo('order')">
          <i class="fas fa-shopping-cart"></i>
          Orders
        </li>
        <li class="nav-item" onclick="navigateTo('bill')">
          <i class="fas fa-receipt"></i>
          Bills
        </li>
      </ul>
      <div class="logout" onclick="location.href='logout.php'">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </div>
    </aside>

    <main class="main-content">
      <!-- Menu Section -->
      <div id="menu" class="section active">
        <h1>Menu</h1>
        <div class="tabs">
          <span class="tab active" data-target="appetizers">Appetizers</span>
          <span class="tab" data-target="main-courses">Main Courses</span>
          <span class="tab" data-target="desserts">Desserts</span>
          <span class="tab" data-target="drinks">Drinks</span>
        </div>

        <!-- Category Grids (filled dynamically from PHP) -->
        <div id="appetizers" class="menu-grid"></div>
        <div id="main-courses" class="menu-grid" style="display:none;"></div>
        <div id="desserts" class="menu-grid" style="display:none;"></div>
        <div id="drinks" class="menu-grid" style="display:none;"></div>
      </div>

      <!-- Table Section -->
      <div id="table" class="section">
        <h1><i class="fas fa-table"></i> Restaurant Layout</h1>
        <input type="text" id="search" placeholder="🔍 Search Tables..."/>
        <div class="filters">
          <span class="filter active" data-status="all">All Tables</span>
          <span class="filter" data-status="available">Available</span>
          <span class="filter" data-status="occupied">Occupied</span>
          <span class="filter" data-status="reserved">Reserved</span>
        </div>
        
        <div class="table-layout">
          <div class="table-grid" id="tableGrid">
            <!-- Tables will be rendered here by JavaScript -->
          </div>
          
          <!-- Inline Order Management Panel -->
          <div class="table-order-panel" id="tableOrderPanel" style="display: none;">
            <div class="order-panel-header">
              <h3><i class="fas fa-shopping-cart"></i> Table <span id="selectedTableNumber">-</span> Order</h3>
              <button class="close-panel" onclick="closeOrderPanel()">
                <i class="fas fa-times"></i>
              </button>
            </div>
            
            <div class="order-panel-content">
              <div class="order-items-panel">
                <h4>Current Order Items</h4>
                <div class="order-items-list" id="orderItemsList">
                  <!-- Order items will be rendered here -->
                </div>
              </div>
              
              <div class="order-summary-panel">
                <h4>Order Summary</h4>
                <div class="summary-details">
                  <div class="summary-line">
                    <span>Subtotal:</span>
                    <span id="orderSubtotal">0.00</span>
                  </div>
                  <div class="summary-line">
                    <span>Tax (8.5%):</span>
                    <span id="orderTax">0.00</span>
                  </div>
                  <div class="summary-line">
                    <span>Service Charge:</span>
                    <span id="orderServiceCharge">0.00</span>
                  </div>
                  <div class="summary-line total">
                    <span>Total:</span>
                    <span id="orderTotal">0.00</span>
                  </div>
                </div>
                
                <div class="order-actions">
                  <button class="pos-button success" onclick="placeTableOrder()">
                    <i class="fas fa-check"></i> Place Order
                  </button>
                  <button class="pos-button danger" onclick="cancelTableOrder()">
                    <i class="fas fa-times"></i> Cancel
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="table-actions">
          <div class="left-actions">
            <button class="pos-button secondary" onclick="clearFilters()">
              <i class="fas fa-undo"></i> Clear Filters
            </button>
            <button class="pos-button warning" onclick="refreshTables()">
              <i class="fas fa-sync"></i> Refresh
            </button>
          </div>
          <div class="right-actions">
            <button class="pos-button success" onclick="addTable()">
              <i class="fas fa-plus"></i> Add Table
            </button>
            <button class="pos-button primary" onclick="updateStatus()">
              <i class="fas fa-save"></i> Update Status
            </button>
          </div>
        </div>
      </div>

      <!-- Order Section -->
      <div id="order" class="section">
        <h1><i class="fas fa-shopping-cart"></i> Order Management</h1>
        
        <!-- Order Management Header -->
        <div class="order-management-header">
          <h2><i class="fas fa-check-circle"></i> Completed Orders</h2>
          <p>Generate bills for completed orders</p>
        </div>
        
        <!-- Orders List -->
        <div class="orders-container">
          <div class="orders-list" id="ordersList">
            <!-- Orders will be rendered here by JavaScript -->
          </div>
        </div>
      </div>

      <!-- Bill Section -->
      <div id="bill" class="section">
        <h1><i class="fas fa-receipt"></i> Billing</h1>
        <div class="bill-container">
          <div class="bill-receipt">
            <div class="header">
              <div class="restaurant-name">HighOnn Restaurant</div>
              <div class="restaurant-info">
                123 Main Street, City<br>
                Phone: (555) 123-4567<br>
                Receipt #: 001234
              </div>
            </div>
            <div class="bill-details">
              <div class="bill-line">
                <span>Table: 2</span>
                <span>2:45 PM</span>
              </div>
              <div class="bill-line">
                <span>Server: John Doe</span>
                <span></span>
              </div>
              <hr style="margin: 15px 0; border: none; border-top: 1px solid #ccc;">
              <div class="bill-line">
                <span>Chicken Burger x2</span>
                <span>$25.98</span>
              </div>
              <div class="bill-line">
                <span>Caesar Salad x1</span>
                <span>$8.99</span>
              </div>
              <div class="bill-line">
                <span>Coca Cola x3</span>
                <span>$8.97</span>
              </div>
              <hr style="margin: 15px 0; border: none; border-top: 1px solid #ccc;">
              <div class="bill-line">
                <span>Subtotal:</span>
                <span>$43.94</span>
              </div>
              <div class="bill-line">
                <span>Tax (8.5%):</span>
                <span>$3.73</span>
              </div>
              <div class="bill-line">
                <span>Service Charge:</span>
                <span>$2.00</span>
              </div>
              <div class="bill-line total">
                <span>TOTAL:</span>
                <span>$49.67</span>
              </div>
            </div>
            <div style="text-align: center; margin-top: 20px; font-size: 12px; color: #6c757d;">
              Thank you for dining with us!
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px; justify-content: center;">
              <button class="pos-button warning">
                <i class="fas fa-print"></i> Print Receipt
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="script.js"></script>
</body>
</html>

