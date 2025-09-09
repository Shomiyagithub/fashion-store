<template>
  <div class="reviews-page">
    <h2>Customer Reviews</h2>
    <table class="reviews-table">
      <thead>
        <tr>
          <th>Customer</th>
          <th>Product</th>
          <th>Rating</th>
          <th>Review</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="review in reviews" :key="review.id">
          <td>{{ review.customer_name }}</td>
          <td>{{ review.product_name }}</td>
          <td>
            <span v-for="n in 5" :key="n" class="star" :class="{ filled: n <= review.rating }">★</span>
          </td>
          <td>{{ review.comment }}</td>
          <td>{{ new Date(review.created_at).toLocaleDateString() }}</td>
          <td>
            <span :class="['status', review.status.toLowerCase()]">{{ review.status }}</span>
          </td>
          <td>
            <button @click="approveReview(review.id)" v-if="review.status === 'Pending'">Approve</button>
            <button @click="rejectReview(review.id)" v-if="review.status === 'Pending'">Reject</button>
            <button @click="deleteReview(review.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue"
import axios from "axios"

const reviews = ref([])

const token = localStorage.getItem("auth_token")

const fetchReviews = async () => {
  try {
    const res = await axios.get("/api/reviews", {
      headers: { Authorization: `Bearer ${token}` }
    })
    reviews.value = res.data
  } catch (err) {
    console.error(err)
  }
}

const approveReview = async (id) => {
  await axios.put(`/api/reviews/${id}/approve`, {}, { headers: { Authorization: `Bearer ${token}` } })
  fetchReviews()
}

const rejectReview = async (id) => {
  await axios.put(`/api/reviews/${id}/reject`, {}, { headers: { Authorization: `Bearer ${token}` } })
  fetchReviews()
}

const deleteReview = async (id) => {
  await axios.delete(`/api/reviews/${id}`, { headers: { Authorization: `Bearer ${token}` } })
  fetchReviews()
}

onMounted(fetchReviews)
</script>

<style scoped>
.reviews-page {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.reviews-table {
  width: 100%;
  border-collapse: collapse;
}
.reviews-table th, .reviews-table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
  text-align: left;
}

</style>
