<template>
  <div class="admin-reviews-page">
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
            <span :class="['status', review.status.toLowerCase()]">
              {{ review.status }}
            </span>
          </td>
          <td class="actions">
            <button
              v-if="review.status === 'Pending'"
              @click="approveReview(review.id)"
              class="approve-btn"
            >
              Approve
            </button>
            <button
              v-if="review.status === 'Pending'"
              @click="rejectReview(review.id)"
              class="reject-btn"
            >
              Reject
            </button>
            <button @click="deleteReview(review.id)" class="delete-btn">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="reviews.length === 0" class="no-reviews">
      No reviews found.
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const reviews = ref([]);
const token = localStorage.getItem('auth_token');

const fetchReview = async () => {
  try {
    const res = await axios.get('/api/admin/review', {
      headers: { Authorization: `Bearer ${token}` },
    });
    reviews.value = res.data;
  } catch (err) {
    console.error('Failed to fetch reviews:', err);
    alert('Failed to load reviews. Check console for details.');
  }
};

const approveReview = async (id) => {
  try {
    await axios.put(`/api/admin/review/${id}/approve`, null, {
      headers: { Authorization: `Bearer ${token}` },
    });
    const index = reviews.value.findIndex(r => r.id === id);
    if (index !== -1) reviews.value[index].status = 'Approved';
  } catch (err) {
    console.error(err);
    alert('Failed to approve review');
  }
};

const rejectReview = async (id) => {
  try {
    await axios.put(`/api/admin/review/${id}/reject`, null, {
      headers: { Authorization: `Bearer ${token}` },
    });
    const index = reviews.value.findIndex(r => r.id === id);
    if (index !== -1) reviews.value[index].status = 'Rejected';
  } catch (err) {
    console.error(err);
    alert('Failed to reject review');
  }
};

const deleteReview = async (id) => {
  if (!confirm('Are you sure you want to delete this review?')) return;
  try {
    await axios.delete(`/api/admin/review/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    reviews.value = reviews.value.filter(r => r.id !== id);
  } catch (err) {
    console.error(err);
    alert('Failed to delete review');
  }
};

onMounted(fetchReview);
</script>

<style scoped>
.admin-reviews-page {
  max-width: 1100px;
  margin: 40px auto;
  padding: 25px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.reviews-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  font-size: 0.9rem;
}

.reviews-table th, .reviews-table td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #eee;
  vertical-align: middle;
}

.reviews-table th {
  background-color: #4c5254;
  color: #fff;
  text-transform: uppercase;
  font-weight: 600;
}

.reviews-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.reviews-table tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}
td i.bi {
  font-size: 1rem;
  margin-right: 2px;
}

td i.bi-star-fill {
  color: #f5b50a;
}

td i.bi-star {
  color: #ccc;
}

.status {
  padding: 5px 10px;
  border-radius: 6px;
  font-weight: 500;
  font-size: 0.85rem;
  text-transform: capitalize;
  text-align: center;
  display: inline-block;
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
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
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
.no-reviews {
  text-align: center;
  padding: 25px;
  font-weight: 500;
  color: #6b7280;
}

@media (max-width: 768px) {
  .reviews-table th, .reviews-table td {
    font-size: 0.8rem;
    padding: 8px 10px;
  }
  .actions button {
    padding: 4px 8px;
    font-size: 0.75rem;
  }
}

</style>
