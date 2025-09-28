<template>
  <div class="accessories-list">
    <h1>Manage Accessories</h1>

    <div class="actions">
      <button @click="openAddForm" class="add-btn">+ Add Accessory</button>
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Search by name or description..."
        class="search-input"
      />
    </div>

    <AccessoriesForm
      :visible="showForm"
      :isEdit="isEdit"
      :accessory="selectedAccessory"
      @close="closeForm"
      @submit="handleFormSubmit"
    />

    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Accessory</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(acc, i) in filteredAccessories" :key="acc.id">
            <td>{{ i + 1 }}</td>
            <td class="fw-bold">{{ acc.name }}</td>
            <td>{{ acc.description }}</td>
            <td>Rs {{ acc.price }}</td>
            <td>
              <img v-if="acc.image_url" :src="acc.image_url" class="acc-image" />
            </td>
            <td class="actions">
              <button @click="openEditForm(acc)" class="edit-btn">Edit</button>
              <button @click="confirmDelete(acc)" class="delete-btn">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="accessoryToDelete" class="modal delete-modal" @click.self="cancelDelete">
      <div class="modal-content">
        <h3>Delete Accessory</h3>
        <p>Are you sure you want to delete the accessory: <strong>{{ accessoryToDelete.name }}</strong>?</p>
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
import AccessoriesForm from "./AccessoriesForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const accessories = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedAccessory = ref(null);
const searchQuery = ref("");
const accessoryToDelete = ref(null);

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchAccessories = async () => {
  try {
    const res = await axios.get("/api/admin/accessories", {
      headers: { Authorization: `Bearer ${token}` },
    });
    accessories.value = res.data;
  } catch (err) {
    toast.error("Failed to fetch accessories!");
  }
};

const filteredAccessories = computed(() =>
  accessories.value.filter(
    (acc) =>
      acc.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      acc.description.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
);

const openAddForm = () => {
  isEdit.value = false;
  selectedAccessory.value = null;
  showForm.value = true;
};

const openEditForm = (acc) => {
  isEdit.value = true;
  selectedAccessory.value = { ...acc };
  showForm.value = true;
};

const closeForm = () => {
  showForm.value = false;
  selectedAccessory.value = null;
};

const handleFormSubmit = async (formData) => {
  const data = new FormData();
  for (let key in formData) {
    data.append(key, formData[key]);
  }

  try {
    if (isEdit.value) {
      await axios.post(
        `/api/admin/accessories/${formData.id}?_method=PUT`,
        data,
        { headers: { Authorization: `Bearer ${token}` } }
      );
      toast.success("Accessory updated successfully!");
    } else {
      await axios.post("/api/admin/accessories", data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success("Accessory added successfully!");
    }
    fetchAccessories();
    closeForm();
  } catch (err) {
    toast.error("Failed to save accessory!");
    console.error(err);
  }
};

const confirmDelete = (accessory) => {
  accessoryToDelete.value = accessory;
};

const executeDelete = async () => {
  try {
    await axios.delete(`/api/admin/accessories/${accessoryToDelete.value.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    toast.success("Accessory deleted successfully!");
    fetchAccessories();
    cancelDelete();
  } catch (err) {
    toast.error("Failed to delete accessory!");
    console.error(err);
  }
};

const cancelDelete = () => {
  accessoryToDelete.value = null;
};

onMounted(fetchAccessories);
</script>

<style scoped>
.accessories-list {
  padding: 25px;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

h1 {
  margin-bottom: 20px;
  font-size: 1.5rem;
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
  background: #2563eb;
  color: white;
  padding: 8px 16px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-size: 0.95rem;
  transition: background 0.3s;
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

.admin-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.95rem;
  overflow-x: auto;
}

.admin-table th,
.admin-table td {
  padding: 10px 15px;
  text-align: left;
  border: 1px solid #ddd;
}

.admin-table th {
  background-color: #4c5254;
  color: #fff;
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
  font-size: 0.9rem;
  font-weight: 500;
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
  font-size: 0.9rem;
  font-weight: 500;
  transition: background 0.3s;
}

.delete-btn:hover {
  background-color: #c82333;
}

.acc-image {
  width: 50px;
  height: 70px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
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
  width: 500px;
  max-width: 90%;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  animation: fadeIn 0.3s ease-out forwards;
  text-align: left;
}

.modal.delete-modal h3 {
  margin-bottom: 15px;
  font-size: 1.2rem;
  color: #222;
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

.modal.delete-modal .button-actions button.delete {
  background-color: #f44336;
  color: #fff;
}

.modal.delete-modal .button-actions button.cancel {
  background-color: #6c757d;
  color: #fff;
}

.modal.delete-modal .button-actions button:hover {
  opacity: 0.9;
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
