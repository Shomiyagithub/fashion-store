<template>
  <div class="bags-list">
    <h1>Manage Bags</h1>

    <div class="actions">
      <button @click="openAddForm" class="add-btn">+ Add Bag</button>
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Search by name or description..."
        class="search-input"
      />
    </div>

   <BagForm
  :visible="showForm"
  :isEdit="isEdit"
  :bag="selectedBag"
  @close="closeForm"
  @submit="handleFormSubmit"
/>


    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Bag</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(bag, i) in filteredBags" :key="bag.id">
            <td>{{ i + 1 }}</td>
            <td class="fw-bold">{{ bag.name }}</td>
            <td>{{ bag.description }}</td>
            <td>Rs {{ bag.price }}</td>
            <td>
              <img v-if="bag.image_url" :src="bag.image_url" class="bag-image" />
            </td>
            <td class="actions">
              <button @click="openEditForm(bag)" class="edit-btn">Edit</button>
              <button @click="confirmDelete(bag.id)" class="delete-btn">Delete</button>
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
import BagForm from "./BagForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const bags = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedBag = ref(null);
const searchQuery = ref("");

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchBags = async () => {
  try {
    const res = await axios.get("/api/admin/bags", {
      headers: { Authorization: `Bearer ${token}` },
    });
    bags.value = res.data;
  } catch {
    toast.error("Failed to fetch bags!");
  }
};

const filteredBags = computed(() =>
  bags.value.filter(
    (bag) =>
      bag.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      bag.description.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
);

const openAddForm = () => {
  isEdit.value = false;
  selectedBag.value = null;
  showForm.value = true;
};
const openEditForm = (bag) => {
  isEdit.value = true;
  selectedBag.value = { ...bag };
  showForm.value = true;
};

const closeForm = () => {
  showForm.value = false;
  selectedBag.value = null;
};

const handleFormSubmit = async (formData) => {
  const data = new FormData();
  for (let key in formData) data.append(key, formData[key]);

  try {
    if (isEdit.value) {
      await axios.post(
        `/api/admin/bags/${formData.id}?_method=PUT`,
        data,
        { headers: { Authorization: `Bearer ${token}` } }
      );
      toast.success("Bag updated successfully!");
    } else {
      await axios.post("/api/admin/bags", data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success("Bag added successfully!");
    }
    fetchBags();
    closeForm();
  } catch {
    toast.error("Failed to save bag!");
  }
};

const confirmDelete = (id) => {
  let confirmToastId;
  confirmToastId = toast(
    (props) =>
      h("div", { class: "p-2" }, [
        h("p", { class: "mb-2 font-semibold" }, "Are you sure you want to delete this bag?"),
        h("div", { class: "flex gap-2" }, [
          h("button", {
            class: "px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition",
            onClick: async () => {
              try {
                await axios.delete(`/api/admin/bags/${id}`, {
                  headers: { Authorization: `Bearer ${token}` },
                });
                bags.value = bags.value.filter((b) => b.id !== id);
                toast.success("Bag deleted successfully!");
              } catch {
                toast.error("Failed to delete bag!");
              }
              toast.dismiss(confirmToastId);
            },
          }, "Yes, Delete"),
          h("button", {
            class: "px-3 py-1 bg-gray-400 text-white rounded hover:bg-gray-500 transition",
            onClick: () => {
              toast.info("Deletion cancelled");
              toast.dismiss(confirmToastId);
            },
          }, "Cancel"),
        ]),
      ]),
    { timeout: false, closeOnClick: false, draggable: false }
  );
};

onMounted(fetchBags);
</script>

<style scoped>
.bags-list {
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

.bag-image {
  width: 45px;
  height: 45px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
}

.actions {
  display: flex;
  gap: 1px;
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
