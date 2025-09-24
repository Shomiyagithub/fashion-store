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
            <button @click="openDeleteModal(review)" class="delete-btn">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="reviews.length === 0" class="no-reviews">
      No reviews found.
    </div>

    <div v-if="reviewToDelete" class="modal delete-modal" @click.self="closeDeleteModal">
      <div class="modal-content">
        <h3>Delete Review</h3>
        <p>Are you sure you want to delete this review from {{ reviewToDelete.customer_name }}?</p>
        <div class="button-actions">
          <button class="delete" @click="confirmDelete">Yes, Delete</button>
          <button class="cancel" @click="closeDeleteModal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const reviews = ref([]);
const reviewToDelete = ref(null);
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

const openDeleteModal = (review) => {
  reviewToDelete.value = review;
};

const confirmDelete = async () => {
  try {
    await axios.delete(`/api/admin/review/${reviewToDelete.value.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    reviews.value = reviews.value.filter(r => r.id !== reviewToDelete.value.id);
    closeDeleteModal();
  } catch (err) {
    console.error(err);
    alert('Failed to delete review');
  }
};

const closeDeleteModal = () => {
  reviewToDelete.value = null;
};

onMounted(fetchReview);
</script>

<style scoped>
h2 {
  margin-bottom: 20px;
  font-size: 1.5rem;
  font-weight: 600;
}

.reviews-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}

.reviews-table th,
.reviews-table td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
  vertical-align: middle;
}

.reviews-table th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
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
  padding: 4px 10px;
  border-radius: 6px;
  font-weight: 500;
  font-size: 0.85rem;
  text-transform: capitalize;
  display: inline-block;
  text-align: center;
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
  transition: background 0.2s;
}
.actions .approve-btn {
  background-color: #28a745;
  color: #fff;
}
.actions .approve-btn:hover {
  background-color: #218838;
}
.actions .reject-btn {
  background-color: #ffc107;
  color: #000;
}
.actions .reject-btn:hover {
  background-color: #e0a800;
}
.actions .delete-btn {
  background-color: #dc3545;
  color: #fff;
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
  text-align: center;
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
