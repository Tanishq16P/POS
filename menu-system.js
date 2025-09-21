// ✅ Load Menu from Database (PHP)
async function loadMenu() {
  try {
    const res = await fetch("get_menu.php");
    const data = await res.json();

    for (let category in data) {
      const gridId = category.toLowerCase().replace(" ", "-");
      const grid = document.getElementById(gridId);
      if (!grid) continue;

      grid.innerHTML = "";

      data[category].forEach(item => {
        const card = document.createElement("div");
        card.className = "menu-card";
        card.innerHTML = `
          <h3>${item.name}</h3>
          <p class="price">Price: ₹${item.price}</p>
          <button onclick="addToOrder('${item.name}', ${item.price})">Add to Order</button>
        `;
        grid.appendChild(card);
      });
    }
  } catch (err) {
    console.error("Failed to load menu:", err);
  }
}

function addToOrder(name, price) {
  if (!activeTableId) {
    showNotification('Please select a table first by clicking on it', 'warning');
    return;
  }
  
  // Initialize order for this table if not exists
  if (!currentOrders[activeTableId]) {
    currentOrders[activeTableId] = {
      items: [],
      subtotal: 0,
      tax: 0,
      serviceCharge: 0,
      total: 0
    };
  }
  
  const order = currentOrders[activeTableId];
  
  // Check if item already exists in order
  const existingItem = order.items.find(item => item.name === name);
  
  if (existingItem) {
    existingItem.quantity += 1;
    existingItem.total = existingItem.price * existingItem.quantity;
  } else {
    order.items.push({
      name: name,
      price: price,
      quantity: 1,
      total: price
    });
  }
  
  calculateOrderTotal();
  
  // Update the table order panel if it's open
  const orderPanel = document.getElementById('tableOrderPanel');
  if (orderPanel.style.display === 'block') {
    renderTableOrderItems();
  }
  
  showNotification(`Added ${name} to Table ${activeTableId} order`, 'success');
}

// Call when page loads
document.addEventListener("DOMContentLoaded", loadMenu);

