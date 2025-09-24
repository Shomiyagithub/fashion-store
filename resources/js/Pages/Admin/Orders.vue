<template>
  <div class="admin-orders-page">
    <h2>Orders</h2>
    <div class="table-container">
      <table class="orders-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date</th>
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

                      <td class="actions">
              <button class="view-btn" @click="viewOrder(order.id)">View</button>
              <button class="delete-btn" @click="deleteOrder(order)">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

       <div v-if="selectedOrder" class="modal view-modal" @click.self="closeModal">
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
        <button class="close-btn" @click="closeModal">Close</button>
      </div>
    </div>

        <div v-if="orderToDelete" class="modal delete-modal" @click.self="closeDeleteModal">
      <div class="modal-content">
        <h3>Delete Order #{{ orderToDelete.id }}</h3>
        <p>Are you sure you want to delete this order?</p>
        <div class="button-actions">
          <button class="delete-confirm-btn" @click="confirmDelete">Yes, Delete</button>
          <button class="cancel-btn" @click="closeDeleteModal">Cancel</button>
        </div>
      </div>
    </div>

    <div v-if="showStatusModal" class="modal status-modal" @click.self="showStatusModal = false">
      <div class="modal-content">
        <h3>Status Updated</h3>
        <p>{{ statusModalMessage }}</p>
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
      orderToDelete: null,
      showStatusModal: false,
      statusModalMessage: '',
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
        this.statusModalMessage = `Order #${order.id} status updated to "${order.status}"`;
        this.showStatusModal = true;

        setTimeout(() => {
          this.showStatusModal = false;
        }, 2000);
      } catch (error) {
        console.error("Error updating status:", error);
      }
    },

    deleteOrder(order) {
      this.orderToDelete = order;
    },

    async confirmDelete() {
      try {
        await axios.delete(`/api/admin/orders/${this.orderToDelete.id}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.fetchOrders();
        this.orderToDelete = null;
      } catch (error) {
        console.error("Error deleting order:", error);
      }
    },

    closeDeleteModal() {
      this.orderToDelete = null;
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
.orders-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}

.orders-table th,
.orders-table td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
  vertical-align: middle;
}

.orders-table th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}

.orders-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.orders-table tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

.actions {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.actions button {
  margin-right: 6px;
  padding: 6px 6px;
  border: none;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s;
  flex: 1 1 auto;
  min-width: 2px;
}

.actions .view-btn {
  background-color: #4caf50;
  color: #fff;
  width: 23px;
}

.actions .view-btn:hover {
  background-color: #43a047;
}

.actions .delete-btn {
  background-color: #dc3545;
  color: #fff;
  width: 50px;
  height: 35px;

}

.actions .delete-btn:hover {
  background-color: #c82333;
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
  padding: 20px 15px;
  border-radius: 10px;
  width: 350px;
  height: 450px;
  max-width: 90%;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
  animation: fadeIn 0.3s ease-out forwards;
}

.modal-content h3 {
  margin-bottom: 12px;
  text-align: center;
  font-size: 1.2rem;
  border-bottom: 1px solid #ddd;
  padding-bottom: 6px;
  color: #222;
}

.modal-content p, .modal-content h4, .modal-content li {
  font-size: 0.85rem;
}

.modal-content ul {
  list-style: none;
  margin: 0;
  padding: 0;
  max-height: 120px;
  overflow-y: auto;
}

.modal-content li {
  background: #f9f9f9;
  padding: 4px 6px;
  margin-bottom: 4px;
  border-radius: 4px;
}

.modal-content .close-btn {
  display: block;
  width: 100%;
  margin-top: 15px;
  background: #333;
  color: #fff;
  padding: 8px 12px;
  border-radius: 6px;
  font-weight: 500;
}
.modal-content .close-btn:hover {
  background: #000;
}

.modal.delete-modal .modal-content {
  width: 400px;
  height: 200px;
  max-width: 90%;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
  text-align: center;
}

.modal.delete-modal .button-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.modal.delete-modal .delete-confirm-btn {
  background-color: #f44336;
  color: #fff;
  padding: 8px 0;
  flex: 1;
}
.modal.delete-modal .cancel-btn {
  background-color: #ddd;
  color: #333;
  padding: 8px 0;
  flex: 1;
}
.modal.delete-modal .delete-confirm-btn:hover { background-color: #c82333; }
.modal.delete-modal .cancel-btn:hover { background-color: #ccc; }

.modal.status-modal .modal-content {
  width: 400px;
  background-color: #4caf50;
  color: white;
  text-align: center;
}

@media (max-width: 768px) {
  .orders-table th,
  .orders-table td {
    font-size: 0.8rem;
    padding: 6px 8px;
  }

  .actions button {
    padding: 5px 8px;
    font-size: 0.75rem;
  }

  .modal-content {
    width: 95%;
    height: auto;
    max-height: 90vh;
    overflow-y: auto;
  }
}

@media (max-width: 480px) {
  .orders-table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }

  .modal-content {
    padding: 15px;
    font-size: 0.8rem;
  }

  .modal.delete-modal .modal-content,
  .modal.status-modal .modal-content {
    width: 90%;
  }

  .actions button {
    flex: 1 1 48%;
    font-size: 0.75rem;
    padding: 4px 6px;
  }
}


</style>
