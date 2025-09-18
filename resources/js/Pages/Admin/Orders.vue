<template>
  <div class="orders-page">
    <h2>Orders</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Total</th>
          <th>Payment</th>
          <th>Items</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders" :key="order.id">
          <td>{{ order.id }}</td>
          <td>{{ order.name }}</td>
          <td>{{ order.email || '—' }}</td>
          <td>{{ order.phone }}</td>
          <td>{{ new Date(order.created_at).toLocaleDateString() }}</td>
          <td>Rs {{ parseFloat(order.total).toFixed(2) }}</td>
          <td>{{ order.payment_method }}</td>
          <td>
            <ul>
              <li v-for="item in order.items" :key="item.id">
                {{ item.name }} x {{ item.quantity }} ({{ item.size || '-' }})
              </li>
            </ul>
          </td>
          <td>
            <select v-model="order.status" @change="updateStatus(order)">
              <option value="pending">Pending</option>
              <option value="confirmed">Confirmed</option>
              <option value="delivered">Delivered</option>
            </select>
          </td>
          <td class="button-actions">
            <button class="view" @click="viewOrder(order.id)">View</button>
            <button class="delete" @click="deleteOrder(order)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal for order-->
    <div v-if="selectedOrder" class="modal" @click.self="closeModal">
      <div class="modal-content">
        <h3>Order #{{ selectedOrder.id }} Details</h3>
        <p><strong>Customer:</strong> {{ selectedOrder.name }}</p>
        <p><strong>Email:</strong> {{ selectedOrder.email || '—' }}</p>
        <p><strong>Phone:</strong> {{ selectedOrder.phone }}</p>
        <p><strong>Address:</strong> {{ selectedOrder.address || '—' }}</p>
        <p><strong>Date:</strong> {{ new Date(selectedOrder.created_at).toLocaleString() }}</p>
        <p><strong>Payment Method:</strong> {{ selectedOrder.payment_method }}</p>
        <p><strong>Payment Status:</strong> {{ selectedOrder.payment_status }}</p>
        <p><strong>Total:</strong> Rs {{ parseFloat(selectedOrder.total).toFixed(2) }}</p>
        <h4>Items:</h4>
        <ul>
          <li v-for="item in selectedOrder.items" :key="item.id">
            {{ item.name }} x {{ item.quantity }} ({{ item.size || '-' }}) - Rs {{ parseFloat(item.price).toFixed(2) }}
          </li>
        </ul>
        <button @click="closeModal">Close</button>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      orders: [],
      selectedOrder: null,
    };
  },
  methods: {
    async fetchOrders() {
      try {
        const res = await axios.get("/api/admin/orders", {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.orders = res.data;
      } catch (error) {
        console.error("Error fetching orders:", error);
      }
    },

    viewOrder(orderId) {
      this.selectedOrder = this.orders.find(order => order.id === orderId);
    },

    async updateStatus(order) {
      try {
        await axios.put(
          `/api/admin/orders/${order.id}/status`,
          { status: order.status },
          { headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` } }
        );
        alert("Status updated!");
      } catch (error) {
        console.error("Error updating status:", error);
      }
    },

    async deleteOrder(order) {
      if (!confirm("Are you sure you want to delete this order?")) return;
      try {
        await axios.delete(`/api/admin/orders/${order.id}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.fetchOrders();
      } catch (error) {
        console.error("Error deleting order:", error);
      }
    },

    closeModal() {
      this.selectedOrder = null;
    },
  },
  mounted() {
    this.fetchOrders();

    this.showOrderDetailsHandler = (event) => {
      if (event.detail && event.detail.orderId) {
        this.viewOrder(event.detail.orderId);
      }
    };
    window.addEventListener("show-order-details", this.showOrderDetailsHandler);
  },
  beforeUnmount() {
    window.removeEventListener("show-order-details", this.showOrderDetailsHandler);
  },
};
</script>


<style scoped>
.orders-page {
  padding: 20px;
  background: #f8f9fa;
  min-height: 100vh;

}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

th, td {
  padding: 12px 15px;
  text-align: center;
  border-bottom: 1px solid #eee;
}

tr, th {
  font-size: 0.85rem;

}

th {
  background: #4c5254;
  color: white;
  text-transform: uppercase;
  font-size: 0.9rem;
  letter-spacing: 0.5px;
}

tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

td ul {
  padding: 0;
  margin: 0;
  list-style: none;
}

td ul li {
  background: #f1f1f1;
  padding: 4px 6px;
  margin: 2px 0;
  border-radius: 4px;
  font-size: 0.8rem;
}

select {
  padding: 6px 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  background: #fff;
  cursor: pointer;
  font-size: 0.8rem;
}

select:focus {
  outline: none;
  border-color: #4c5254;
}
button {
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 500;
  transition: all 0.3s ease;
  outline: none;

}
.button-actions {
  display: flex;
  justify-content: center;
  gap:10px;
   margin-bottom: 40px;
}

button.delete {
  background-color: #f44336;
  color: white;

}


button.view {
  background-color: #007bff;
  color: white;
}

.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  width: 600px;
  max-width: 90%;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
  animation: fadeIn 0.3s ease-out forwards;
  text-align: left;
}

.modal-content h3 {
  margin-bottom: 20px;
  text-align: center;
  color: #222;
  font-size: 1.4rem;
  border-bottom: 1px solid #ddd;
  padding-bottom: 10px;
}

.modal-content p {
  margin-bottom: 8px;
  color: #444;
  font-size: 0.95rem;
  line-height: 1.5;
}

.modal-content h4 {
  margin-top: 20px;
  margin-bottom: 10px;
  color: #333;
  font-size: 1.1rem;
  border-bottom: 1px solid #eee;
  padding-bottom: 6px;
}

.modal-content ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.modal-content li {
  background: #f9f9f9;
  padding: 6px 10px;
  margin-bottom: 6px;
  border-radius: 6px;
  font-size: 0.9rem;
  color: #555;
}

.modal-content button {
  display: block;
  width: 100%;
  margin-top: 20px;
  background: black;
  color: #fff;
  padding: 12px 16px;
  border-radius: 6px;
  font-size: 1rem;
  font-weight: 600;
  transition: background 0.3s ease;
}

@keyframes slideDown {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>

