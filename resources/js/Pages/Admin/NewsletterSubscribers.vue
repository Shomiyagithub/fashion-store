<template>
  <div>
    <h2>Newsletter Subscribers</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>Subscribed At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="subscriber in subscribers" :key="subscriber.id">
          <td>{{ subscriber.id }}</td>
          <td>{{ subscriber.email }}</td>
          <td>{{ subscriber.formatted_created_at }}</td>
          <td>
            <button class="delete-btn" @click="confirmDeleteSubscriber(subscriber)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="subscriberToDelete" class="modal delete-modal" @click.self="closeDeleteModal">
      <div class="modal-content">
        <h3>Delete Subscriber #{{ subscriberToDelete.id }}</h3>
        <p>Are you sure you want to delete this subscriber?</p>
        <div class="button-actions">
          <button class="delete" @click="deleteSubscriber(subscriberToDelete.id)">Yes, Delete</button>
          <button class="cancel" @click="closeDeleteModal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const subscribers = ref([])
const subscriberToDelete = ref(null)
const token = localStorage.getItem('auth_token')

const fetchSubscribers = async () => {
  try {
    const res = await axios.get('/api/admin/newsletter-subscribers', {
      headers: { Authorization: `Bearer ${token}` }
    })
    subscribers.value = res.data
  } catch (err) {
    console.error(err)
  }
}

const confirmDeleteSubscriber = (subscriber) => {
  subscriberToDelete.value = subscriber
}

const closeDeleteModal = () => {
  subscriberToDelete.value = null
}

const deleteSubscriber = async (id) => {
  try {
    await axios.delete(`/api/admin/newsletter-subscribers/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    subscriberToDelete.value = null
    fetchSubscribers()
  } catch (err) {
    console.error(err)
  }
}

onMounted(() => fetchSubscribers())
</script>

<style scoped>
h2 {
  margin-bottom: 20px;
  font-size: 1.5rem;
  font-weight: 600;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}

th, td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
}

th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}

tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

button.delete-btn {
  background: #dc3545;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}

button.delete-btn:hover {
  background: #c82333;
}

/* Modal */
.modal.delete-modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal.delete-modal .modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 350px;
  max-width: 90%;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  font-size: 0.9rem;
}

.modal.delete-modal h3 {
  margin-bottom: 15px;
  font-size: 1.2rem;
  font-weight: 600;
}

.modal.delete-modal p {
  margin-bottom: 20px;
  font-size: 0.95rem;
  color: #555;
}

.modal.delete-modal .button-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.modal.delete-modal .button-actions button {
  flex: 1;
  padding: 8px 0;
  font-size: 0.9rem;
  border-radius: 6px;
  font-weight: 500;
  border: none;
  cursor: pointer;
  transition: 0.3s ease;
}

.modal.delete-modal .button-actions button.delete {
  background: #f44336;
  color: #fff;
}

.modal.delete-modal .button-actions button.cancel {
  background: #6c757d;
  color: #fff;
}

.modal.delete-modal .button-actions button.cancel:hover {
  background: #5a6268;
}

.modal.delete-modal .button-actions button.delete:hover {
  background: #c82333;
}
</style>
