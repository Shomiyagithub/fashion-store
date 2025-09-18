<template>
  <div class="shoes-list">
    <h1>Manage Shoes</h1>

    <div class="actions">
      <button @click="openAddForm" class="add-btn">+ Add Shoe</button>
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Search by name or description..."
        class="search-input"
      />
    </div>

   <ShoeForm
  :visible="showForm"
  :isEdit="isEdit"
  :shoe="selectedShoe"
  @close="closeForm"
  @submit="handleFormSubmit"
/>


    <div class="table-container">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Shoe</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
              <tr v-for="(shoe, i) in filteredShoes" :key="shoe.id">
              <td>{{ i + 1 }}</td>
              <td class="fw-bold">{{ shoe.name }}</td>
              <td>{{ shoe.description }}</td>
              <td>Rs {{ shoe.price }}</td>
           <td>
              <img v-if="shoe.image_url" :src="shoe.image_url" class="shoe-image" />
          </td>
           <td class="actions">
              <button @click="openEditForm(shoe)" class="edit-btn">Edit</button>
              <button @click="confirmDelete(shoe.id)" class="delete-btn">Delete</button>
          </td>
         </tr>

      </table>

    </div>
  </div>
</template>


<script setup>
import { ref, computed, onMounted, h } from "vue";
import axios from "axios";
import ShoeForm from "./ShoeForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const shoes = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedShoe = ref(null);
const searchQuery = ref("");

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchShoes = async () => {
  try {
    const res = await axios.get("/api/admin/shoes", {
      headers: { Authorization: `Bearer ${token}` },
    });
    shoes.value = res.data;
  } catch {
    toast.error("Failed to fetch shoes!");
  }
};

const filteredShoes = computed(() =>
  shoes.value.filter(
    (shoe) =>
      shoe.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      shoe.description.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
);

const openAddForm = () => {
  isEdit.value = false;
  selectedShoe.value = null;
  showForm.value = true;
};

const openEditForm = (shoe) => {
  isEdit.value = true;
  selectedShoe.value = { ...shoe };
  showForm.value = true;
};

const closeForm = () => {
  showForm.value = false;
  selectedShoe.value = null;
};

const handleFormSubmit = async (formData) => {
  const data = new FormData();
  for (let key in formData) data.append(key, formData[key]);

  try {
    if (isEdit.value) {
      await axios.post(
        `/api/admin/shoes/${formData.id}?_method=PUT`,
        data,
        { headers: { Authorization: `Bearer ${token}` } }
      );
      toast.success("Shoe updated successfully!");
    } else {
      await axios.post("/api/admin/shoes", data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success("Shoe added successfully!");
    }
    fetchShoes();
    closeForm();
  } catch {
    toast.error("Failed to save shoe!");
  }
};

const confirmDelete = (id) => {
  let confirmToastId;
  confirmToastId = toast(
    (props) =>
      h("div", { class: "p-2" }, [
        h("p", { class: "mb-2 font-semibold" }, "Are you sure you want to delete this shoe?"),
        h("div", { class: "flex gap-2" }, [
          h("button", {
            class: "px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition",
            onClick: async () => {
              try {
                await axios.delete(`/api/admin/shoes/${id}`, {
                  headers: { Authorization: `Bearer ${token}` },
                });
                shoes.value = shoes.value.filter(b => b.id !== id);
                toast.success("Shoe deleted successfully!");
              } catch {
                toast.error("Failed to delete shoe!");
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

onMounted(fetchShoes);
</script>

<style scoped>
.shoes-list {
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

.shoe-image {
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
