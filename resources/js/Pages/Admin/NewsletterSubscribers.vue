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
      <button @click="deleteSubscriber(subscriber.id)">Delete</button>
    </td>
  </tr>
</tbody>

    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const subscribers = ref([])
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

const deleteSubscriber = async (id) => {
  if (!confirm('Are you sure you want to delete this subscriber?')) return;

  try {
    await axios.delete(`/api/admin/newsletter-subscribers/${id}`, {
      headers: { Authorization: `Bearer ${token}` }
    })
    fetchSubscribers()
  } catch (err) {
    console.error(err)
  }
}

onMounted(() => fetchSubscribers())
</script>


<style scoped>
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}

th, td {
  border: 1px solid #ddd;
  padding: 0.5rem;
  text-align: left;
}

th {
  background-color: #f4f4f4;
}

button {
  background-color: #e74c3c;
  color: white;
  border: none;
  padding: 0.3rem 0.6rem;
  cursor: pointer;
}

button:hover {
  background-color: #c0392b;
}
</style>
