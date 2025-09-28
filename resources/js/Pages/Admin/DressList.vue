<template>
  <div class="dresses-list">
    <h1>Manage Dresses</h1>

    <div class="actions">
      <button @click="openAddForm" class="add-btn">+ Add Dress</button>
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Search by name or description..."
        class="search-input"
      />
    </div>

    <DressForm
      :visible="showForm"
      :isEdit="isEdit"
      :dress="selectedDress"
      @close="closeForm"
      @submit="handleFormSubmit"
    />

    <div class="table-container">
  <div v-if="loading" class="loading">Loading dresses...</div>
  <table v-else class="admin-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Dress</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
        <th class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="(dress, i) in filteredDresses" :key="dress.id">
        <td>{{ i + 1 }}</td>
        <td class="fw-bold">{{ dress.name }}</td>
        <td>{{ dress.description }}</td>
        <td>Rs {{ dress.price }}</td>
        <td>
          <img v-if="dress.image_url" :src="dress.image_url" class="dress-image" />
        </td>
        <td class="actions">
          <button @click="openEditForm(dress)" class="edit-btn">Edit</button>
          <button @click="confirmDelete(dress)" class="delete-btn">Delete</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>


    <div v-if="dressToDelete" class="modal delete-modal" @click.self="cancelDelete">
      <div class="modal-content">
        <h3>Delete Dress</h3>
        <p>Are you sure you want to delete the dress: <strong>{{ dressToDelete.name }}</strong>?</p>
        <div class="button-actions">
          <button class="delete" @click="executeDelete">Yes, Delete</button>
          <button class="cancel" @click="cancelDelete">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import router from "@/router/router.js";
import DressForm from "./DressForm.vue";
import { useToast } from "vue-toastification";

const dresses = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedDress = ref(null);
const searchQuery = ref("");
const dressToDelete = ref(null);
const loading = ref(true);


const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchDresses = async () => {
  loading.value = true;
  try {
    const res = await axios.get("/api/dresses", {
      headers: { Authorization: `Bearer ${token}` },
    });
    dresses.value = res.data;
  } catch (err) {
    toast.error("Failed to fetch dresses!");
    console.error(err);
  } finally {
    loading.value = false;
  }
};

const filteredDresses = computed(() => {
  if (!searchQuery.value) return dresses.value;

  const query = searchQuery.value.toLowerCase();

  return dresses.value.filter((dress) => {
    return (
      (dress.name && dress.name.toLowerCase().includes(query)) ||
      (dress.description && dress.description.toLowerCase().includes(query))
    );
  });
});

const openAddForm = () => {
  isEdit.value = false;
  selectedDress.value = null;
  showForm.value = true;
};

const openEditForm = (dress) => {
  isEdit.value = true;
  selectedDress.value = { ...dress };
  showForm.value = true;
};

const closeForm = () => {
  showForm.value = false;
  selectedDress.value = null;
};

const handleFormSubmit = async (formData) => {
  const data = new FormData();
  for (let key in formData) {
    if (key === 'image' && typeof formData[key] !== 'string') {
      data.append(key, formData[key]);
    } else if (key !== 'image') {
       data.append(key, formData[key]);
    }
  }

  try {
    if (isEdit.value) {
      data.append("_method", "PUT");
      await axios.post(`/api/admin/dresses/${formData.id}`, data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success("Dress updated successfully!");
    } else {
      await axios.post("/api/admin/dresses", data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success("Dress added successfully!");
    }
    fetchDresses();
    closeForm();
  } catch (err) {
    toast.error("Failed to save dress!");
    console.error(err);
  }
};

const confirmDelete = (dress) => {
  dressToDelete.value = dress;
};

const executeDelete = async () => {
  try {
    await axios.delete(`/api/admin/dresses/${dressToDelete.value.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    toast.success("Dress deleted successfully!");
    fetchDresses();
    cancelDelete();
  } catch (err) {
    toast.error("Failed to delete dress!");
    console.error(err);
  }
};

const cancelDelete = () => {
  dressToDelete.value = null;
};


onMounted(fetchDresses);
</script>

<style scoped>
.dresses-list {
  padding: 20px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

h1 {
  font-size: 20px;
  margin-bottom: 20px;
  font-weight: 600;
  color: #111827;
}

.actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.add-btn {
  padding: 8px 16px;
  background: #2563eb;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}
.add-btn:hover {
  background: #1d4ed8;
}

.search-input {
  padding: 8px 12px;
  border-radius: 6px;
  border: 1px solid #d1d5db;
  width: 260px;
}

.table-container {
  overflow-x: auto;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.95rem;
}

.admin-table th,
.admin-table td {
  padding: 10px 15px;
  text-align: left;
  border: 1px solid #ddd;
}

.admin-table th {
  background-color: #4c5254;
  color: white;
  font-weight: 600;
  text-transform: uppercase;
}

.admin-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.admin-table tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

.admin-table td.actions {
  white-space: nowrap;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  border: 1px
}

.edit-btn {
  background-color: #4caf50;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  transition: background 0.3s;
}

.edit-btn:hover {
  background-color: #43a047;
}

.delete-btn {
  background-color: #dc3545;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  transition: background 0.3s;
}

.delete-btn:hover {
  background-color: #c82333;
}

.dress-image {
  width: 50px;
  height: 70px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  width: 550px;
  max-width: 90%;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  animation: fadeIn 0.3s ease-out forwards;
}

.modal.delete-modal .button-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.modal.delete-modal .button-actions button.delete {
  background-color: #f44336;
  color: #fff;
}

.modal.delete-modal .button-actions button.cancel {
  background-color: #6c757d;
  color: #fff;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@media (max-width: 480px) {
  .actions {
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }

  .search-input {
    width: 100%;
    margin-top: 10px;
  }

  .modal-content {
    width: 95%;
    padding: 15px;
  }
}


</style>
