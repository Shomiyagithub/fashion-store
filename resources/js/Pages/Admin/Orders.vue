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
              <option>pending</option>
              <option>confirmed</option>
              <option>delivered</option>
            </select>
          </td>
          <td>
            <button @click="deleteOrder(order)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Order Modal -->
    <div v-if="selectedOrder" class="modal">
      <h3>Order #{{ selectedOrder.id }}</h3>
      <p><strong>Customer:</strong> {{ selectedOrder.name }}</p>
      <p><strong>Email:</strong> {{ selectedOrder.email || '—' }}</p>
      <p><strong>Phone:</strong> {{ selectedOrder.phone }}</p>
      <p><strong>Payment:</strong> {{ selectedOrder.payment_method }}</p>
      <p><strong>Total:</strong> Rs {{ parseFloat(selectedOrder.total).toFixed(2) }}</p>
      <h4>Items:</h4>
      <ul>
        <li v-for="item in selectedOrder.items" :key="item.id">
          {{ item.name }} x {{ item.quantity }} ({{ item.size || '-' }}) - Rs {{ parseFloat(item.price).toFixed(2) }}
        </li>
      </ul>
      <button @click="selectedOrder = null">Close</button>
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
    async viewOrder(order) {
      try {
        const res = await axios.get(`/api/admin/orders/${order.id}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.selectedOrder = res.data;
      } catch (error) {
        console.error("Error fetching order details:", error);
      }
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
      if (confirm("Are you sure you want to delete this order?")) {
        try {
          await axios.delete(`/api/admin/orders/${order.id}`, {
            headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
          });
          this.fetchOrders();
        } catch (error) {
          console.error("Error deleting order:", error);
        }
      }
    },
  },
  mounted() {
    this.fetchOrders();
  },
};
</script>


<style scoped>
.orders-page {
  padding: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

th, td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

th {
  background: #4c5254;
  color: white;
}

ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.modal {
  position: fixed;
  top: 10%;
  left: 10%;
  width: 80%;
  background: white;
  border: 1px solid #ccc;
  padding: 20px;
  z-index: 100;
  box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
}
</style>
