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
            <i
              v-for="n in 5"
              :key="n"
              class="bi"
              :class="n <= review.rating ? 'bi-star-fill' : 'bi-star'"
            ></i>
          </td>
          <td>{{ review.comment }}</td>
          <td>{{ new Date(review.created_at).toLocaleDateString() }}</td>
          <td>
            <span :class="['status', review.status.toLowerCase()]">{{ review.status }}</span>
          </td>
          <td class="actions">
            <button
              @click="approveReview(review.id)"
              v-if="review.status === 'Pending'"
              class="approve-btn">Approve</button>

            <button
              @click="rejectReview(review.id)"
              v-if="review.status === 'Pending'"
              class="reject-btn">Reject</button>

            <button @click="deleteReview(review.id)" class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const reviews = ref([]);
const token = localStorage.getItem("auth_token");

const fetchReviews = async () => {
  try {
    const res = await axios.get("/api/admin/reviews", {
      headers: { Authorization: `Bearer ${token}` },
    });
    reviews.value = res.data;
  } catch (err) {
    console.error(err);
  }
};

const approveReview = async (id) => {
  try {
    await axios.put(`/api/admin/reviews/${id}/approve`, null, {
      headers: { Authorization: `Bearer ${token}` },
    });
    const index = reviews.value.findIndex(r => r.id === id);
    if (index !== -1) reviews.value[index].status = "Approved";
  } catch (err) {
    console.error(err);
    alert("Failed to approve review");
  }
};

const rejectReview = async (id) => {
  try {
    await axios.put(`/api/admin/reviews/${id}/reject`, null, {
      headers: { Authorization: `Bearer ${token}` },
    });
    const index = reviews.value.findIndex(r => r.id === id);
    if (index !== -1) reviews.value[index].status = "Rejected";
  } catch (err) {
    console.error(err);
    alert("Failed to reject review");
  }
};
const deleteReview = async (id) => {
  if (!confirm("Are you sure you want to delete this review?")) return;
  try {
    await axios.delete(`/api/admin/reviews/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    reviews.value = reviews.value.filter(r => r.id !== id);
  } catch (err) {
    console.error(err);
    alert("Failed to delete review");
  }
};

window.addEventListener("review-submitted", (event) => {
  reviews.value.unshift(event.detail);
});

onMounted(fetchReviews);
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
  margin-top: 15px;
}

.reviews-table th, .reviews-table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
  text-align: left;
  vertical-align: middle;
}

.reviews-table th {
  background-color: #f7f7f7;
  font-weight: 600;
}

td i.bi {
  font-size: 1rem;
}

td i.bi-star-fill {
  color: #f5b50a;
}

td i.bi-star {
  color: #ccc;
}

.status {
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 500;
  text-transform: capitalize;
  font-size: 0.85rem;
}

.status.pending {
  background-color: #ffeeba;
  color: #856404;
}

.status.approved {
  background-color: #c3e6cb;
  color: #155724;
}

.status.rejected {
  background-color: #f5c6cb;
  color: #721c24;
}

.actions button {
  margin-right: 6px;
  padding: 4px 10px;
  border: none;
  border-radius: 6px;
  font-size: 0.85rem;
  cursor: pointer;
  transition: background 0.2s;
}

.actions .approve-btn {
  background-color: #28a745;
  color: white;
}

.actions .approve-btn:hover {
  background-color: #218838;
}

.actions .reject-btn {
  background-color: #ffc107;
  color: black;
}

.actions .reject-btn:hover {
  background-color: #e0a800;
}

.actions .delete-btn {
  background-color: #dc3545;
  color: white;
}

.actions .delete-btn:hover {
  background-color: #c82333;
}
</style>
