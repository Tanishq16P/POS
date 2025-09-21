// Order Management Functions
function renderOrderManagement() {
  const ordersList = document.getElementById('ordersList');
  
  // Get all completed orders from all tables
  const completedOrders = [];
  Object.keys(placedOrders).forEach(tableId => {
    placedOrders[tableId].forEach(order => {
      if (order.status === 'completed') {
        completedOrders.push(order);
      }
    });
  });
  
  if (completedOrders.length === 0) {
    ordersList.innerHTML = `
      <div class="empty-orders">
        <i class="fas fa-check-circle"></i>
        <h3>No completed orders found</h3>
        <p>Completed orders will appear here for bill generation</p>
      </div>
    `;
    return;
  }
  
  // Sort orders by completed time (newest first)
  completedOrders.sort((a, b) => new Date(b.completedAt || b.placedAt) - new Date(a.completedAt || a.placedAt));
  
  let ordersHtml = '';
  completedOrders.forEach(order => {
    ordersHtml += `
      <div class="order-card completed">
        <div class="order-header">
          <div class="order-info">
            <h4>${order.orderId} - Table ${order.tableId}</h4>
            <p>Completed: ${order.completedAt || order.placedAt}</p>
          </div>
          <div class="order-status completed">Completed</div>
        </div>
        
        <div class="order-items-list">
          ${order.items.map(item => `
            <div class="order-item-summary">
              <div class="order-item-name">${item.name}</div>
              <div class="order-item-quantity">x${item.quantity}</div>
              <div class="order-item-price">₹${item.total.toFixed(2)}</div>
            </div>
          `).join('')}
        </div>
        
        <div class="order-total">
          <span class="label">Total:</span>
          <span class="amount">₹${order.total.toFixed(2)}</span>
        </div>
        
        <div class="order-actions">
          ${getCompletedOrderActionButtons(order)}
        </div>
      </div>
    `;
  });
  
  ordersList.innerHTML = ordersHtml;
}

function getCompletedOrderActionButtons(order) {
  return `
        <button class="pos-button primary" onclick="generateBill('${order.orderId}')">
          <i class="fas fa-file-pdf"></i> Generate Bill
        </button>
      `;
}

function updateOrderStatus(orderId, newStatus) {
  // Find and update the order
  Object.keys(placedOrders).forEach(tableId => {
    const orderIndex = placedOrders[tableId].findIndex(order => order.orderId === orderId);
    if (orderIndex !== -1) {
      placedOrders[tableId][orderIndex].status = newStatus;
      if (newStatus === 'preparing') {
        placedOrders[tableId][orderIndex].startedAt = new Date().toLocaleString();
      } else if (newStatus === 'ready') {
        placedOrders[tableId][orderIndex].readyAt = new Date().toLocaleString();
      }
    }
  });
  
  renderOrderManagement();
  showNotification(`Order ${orderId} status updated to ${newStatus}`, 'success');
}

function completeOrder(orderId) {
  // Find and update the order
  Object.keys(placedOrders).forEach(tableId => {
    const orderIndex = placedOrders[tableId].findIndex(order => order.orderId === orderId);
    if (orderIndex !== -1) {
      placedOrders[tableId][orderIndex].status = 'completed';
      placedOrders[tableId][orderIndex].completedAt = new Date().toLocaleString();
    }
  });
  
  renderOrderManagement();
  showNotification(`Order ${orderId} completed! Ready for billing.`, 'success');
}

function cancelOrder(orderId) {
  if (confirm('Are you sure you want to cancel this order?')) {
    // Find and remove the order
    Object.keys(placedOrders).forEach(tableId => {
      placedOrders[tableId] = placedOrders[tableId].filter(order => order.orderId !== orderId);
    });
    
    renderOrderManagement();
    showNotification(`Order ${orderId} cancelled`, 'info');
  }
}

function editOrder(orderId) {
  // Find the order
  let order = null;
  let tableId = null;
  Object.keys(placedOrders).forEach(tId => {
    const foundOrder = placedOrders[tId].find(o => o.orderId === orderId);
    if (foundOrder) {
      order = foundOrder;
      tableId = tId;
    }
  });
  
  if (!order) {
    showNotification('Order not found', 'error');
    return;
  }
  
  // Create edit modal
  const editModal = document.createElement('div');
  editModal.className = 'modal-overlay';
  editModal.innerHTML = `
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-edit"></i> Edit Order ${order.orderId}</h3>
        <button class="close-modal" onclick="closeEditModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="edit-order-form">
          <div class="form-group">
            <label>Table Number:</label>
            <input type="number" id="editTableId" value="${order.tableId}" min="1">
          </div>
          <div class="form-group">
            <label>Order Items:</label>
            <div id="editOrderItems">
              ${order.items.map((item, index) => `
                <div class="edit-item-row">
                  <input type="text" value="${item.name}" onchange="updateOrderItem(${index}, 'name', this.value)">
                  <input type="number" value="${item.quantity}" min="1" onchange="updateOrderItem(${index}, 'quantity', this.value)">
                  <input type="number" value="${item.price}" step="0.01" min="0" onchange="updateOrderItem(${index}, 'price', this.value)">
                  <button class="btn-danger" onclick="removeOrderItem(${index})">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              `).join('')}
            </div>
            <button class="pos-button secondary" onclick="addOrderItem()">
              <i class="fas fa-plus"></i> Add Item
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="pos-button secondary" onclick="closeEditModal()">Cancel</button>
        <button class="pos-button primary" onclick="saveOrderChanges('${orderId}')">Save Changes</button>
      </div>
    </div>
  `;
  
  document.body.appendChild(editModal);
  
  // Store current order data for editing
  window.currentEditOrder = JSON.parse(JSON.stringify(order));
  window.currentEditTableId = tableId;
}

function deleteOrder(orderId) {
  if (confirm('Are you sure you want to delete this completed order? This action cannot be undone.')) {
    // Find and remove the order
    Object.keys(placedOrders).forEach(tableId => {
      placedOrders[tableId] = placedOrders[tableId].filter(order => order.orderId !== orderId);
    });
    
      renderOrderManagement();
    showNotification(`Order ${orderId} deleted`, 'info');
  }
}

function closeEditModal() {
  const modal = document.querySelector('.modal-overlay');
  if (modal) {
    modal.remove();
  }
  window.currentEditOrder = null;
  window.currentEditTableId = null;
}

function updateOrderItem(index, field, value) {
  if (window.currentEditOrder && window.currentEditOrder.items[index]) {
    if (field === 'quantity' || field === 'price') {
      window.currentEditOrder.items[index][field] = parseFloat(value) || 0;
    } else {
      window.currentEditOrder.items[index][field] = value;
    }
    
    // Recalculate totals
    window.currentEditOrder.items[index].total = 
      window.currentEditOrder.items[index].quantity * window.currentEditOrder.items[index].price;
    
    // Recalculate order totals
    window.currentEditOrder.subtotal = window.currentEditOrder.items.reduce((sum, item) => sum + item.total, 0);
    window.currentEditOrder.tax = window.currentEditOrder.subtotal * 0.085;
    window.currentEditOrder.serviceCharge = 2.00;
    window.currentEditOrder.total = window.currentEditOrder.subtotal + window.currentEditOrder.tax + window.currentEditOrder.serviceCharge;
  }
}

function removeOrderItem(index) {
  if (window.currentEditOrder && window.currentEditOrder.items.length > 1) {
    window.currentEditOrder.items.splice(index, 1);
    // Re-render the edit form
    const editItemsContainer = document.getElementById('editOrderItems');
    editItemsContainer.innerHTML = window.currentEditOrder.items.map((item, idx) => `
      <div class="edit-item-row">
        <input type="text" value="${item.name}" onchange="updateOrderItem(${idx}, 'name', this.value)">
        <input type="number" value="${item.quantity}" min="1" onchange="updateOrderItem(${idx}, 'quantity', this.value)">
        <input type="number" value="${item.price}" step="0.01" min="0" onchange="updateOrderItem(${idx}, 'price', this.value)">
        <button class="btn-danger" onclick="removeOrderItem(${idx})">
          <i class="fas fa-trash"></i>
        </button>
      </div>
    `).join('');
  }
}

function addOrderItem() {
  if (window.currentEditOrder) {
    window.currentEditOrder.items.push({
      name: 'New Item',
      quantity: 1,
      price: 0.00,
      total: 0.00
    });
    
    // Re-render the edit form
    const editItemsContainer = document.getElementById('editOrderItems');
    editItemsContainer.innerHTML = window.currentEditOrder.items.map((item, idx) => `
      <div class="edit-item-row">
        <input type="text" value="${item.name}" onchange="updateOrderItem(${idx}, 'name', this.value)">
        <input type="number" value="${item.quantity}" min="1" onchange="updateOrderItem(${idx}, 'quantity', this.value)">
        <input type="number" value="${item.price}" step="0.01" min="0" onchange="updateOrderItem(${idx}, 'price', this.value)">
        <button class="btn-danger" onclick="removeOrderItem(${idx})">
          <i class="fas fa-trash"></i>
        </button>
      </div>
    `).join('');
  }
}

function saveOrderChanges(orderId) {
  if (!window.currentEditOrder || !window.currentEditTableId) {
    showNotification('No changes to save', 'error');
    return;
  }
  
  // Update the order in the placedOrders object
  const tableId = window.currentEditOrder.tableId;
  const orderIndex = placedOrders[tableId].findIndex(order => order.orderId === orderId);
  
  if (orderIndex !== -1) {
    // Update the order with new data
    placedOrders[tableId][orderIndex] = { ...window.currentEditOrder };
    
    // If table changed, move order to new table
    if (tableId !== window.currentEditTableId) {
      placedOrders[tableId].push(placedOrders[window.currentEditTableId][orderIndex]);
      placedOrders[window.currentEditTableId].splice(orderIndex, 1);
    }
    
    renderOrderManagement();
    closeEditModal();
    showNotification(`Order ${orderId} updated successfully`, 'success');
  } else {
    showNotification('Order not found', 'error');
  }
}

// Order management is now focused on completed orders only
