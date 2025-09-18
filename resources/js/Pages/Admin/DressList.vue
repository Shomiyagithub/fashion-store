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
      <table class="admin-table">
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
              <button @click="confirmDelete(dress.id)" class="delete-btn">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, h } from "vue";
import axios from "axios";
import router from "@/router/router.js";
import DressForm from "./DressForm.vue";
import { useToast } from "vue-toastification";

const dresses = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedDress = ref(null);
const searchQuery = ref("");

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchDresses = async () => {
  try {
    const res = await axios.get("/api/dresses", {
      headers: { Authorization: `Bearer ${token}` },
    });
    dresses.value = res.data;
  } catch (err) {
    toast.error("Failed to fetch dresses!");
  }
};

const filteredDresses = computed(() => {
  if (!searchQuery.value) return dresses.value;

  const query = searchQuery.value.toLowerCase();

  return dresses.value.filter((dress) => {
    return (
      (dress.name && dress.name.toLowerCase().includes(query)) ||
      (dress.description && dress.description.toLowerCase().includes(query)) ||
      (dress.color && dress.color.toLowerCase().includes(query))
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
  for (let key in formData) data.append(key, formData[key]);

  try {
    if (isEdit.value) {
      await axios.post(`/api/admin/dresses/${formData.id}?_method=PUT`, data, {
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
  }
};

const confirmDelete = (id) => {
  let confirmToastId;
  confirmToastId = toast(
    (props) =>
      h("div", { class: "p-2" }, [
        h("p", { class: "mb-2 font-semibold" }, "Are you sure you want to delete this dress?"),
        h("div", { class: "flex gap-2" }, [
          h(
            "button",
            {
              class: "px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition",
              onClick: async () => {
                try {
                  await axios.delete(`/api/dresses/${id}`, {
                    headers: { Authorization: `Bearer ${token}` },
                  });
                  dresses.value = dresses.value.filter((d) => d.id !== id);
                  toast.success("Dress deleted successfully!");
                } catch (err) {
                  toast.error("Failed to delete dress!");
                }
                toast.dismiss(confirmToastId);
              },
            },
            "Yes, Delete"
          ),
          h(
            "button",
            {
              class: "px-3 py-1 bg-gray-400 text-white rounded hover:bg-gray-500 transition",
              onClick: () => {
                toast.info("Deletion cancelled");
                toast.dismiss(confirmToastId);
              },
            },
            "Cancel"
          ),
        ]),
      ]),
    { timeout: false, closeOnClick: false, draggable: false }
  );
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
  font-size: 14px;
}

.admin-table th {
  background: #f3f4f6;
  text-align: left;
  padding: 12px;
  font-weight: 600;
  color: #374151;
  border-bottom: 2px solid #e5e7eb;
}

.admin-table td {
  padding: 12px;
  border-bottom: 1px solid #e5e7eb;
  vertical-align: middle;
}

.dress-image {
  width: 45px;
  height: 45px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.actions {
  display: flex;
  gap: 9px;
}

.edit-btn {
  background: #fbbf24;
  color: white;
  padding: 5px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
}
.edit-btn:hover {
  background: #f59e0b;
}

.delete-btn {
  background: #ef4444;
  color: white;
  padding: 5px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
}
.delete-btn:hover {
  background: #b91c1c;
}

</style>
