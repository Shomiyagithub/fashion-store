<template>
  <div class="shoe-list">
    <h1>Shoes</h1>
    <button @click="openAddForm" class="add-btn">Add New Shoe</button>

    <ShoeForm
      :visible="showForm"
      :isEdit="isEdit"
      :shoe="selectedShoe"
      @close="closeForm"
      @submit="handleFormSubmit"
    />

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Description</th>
          <th>Price</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="shoe in shoes" :key="shoe.id">
          <td>{{ shoe.id }}</td>
          <td>{{ shoe.name }}</td>
          <td>{{ shoe.description }}</td>
          <td>Rs {{ shoe.price }}</td>
          <td>
            <img v-if="shoe.image_url" :src="shoe.image_url" alt="" class="shoe-image" />
          </td>
          <td>
            <button @click="openEditForm(shoe)" class="edit-btn">Edit</button>
            <button @click="confirmDelete(shoe.id)" class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from "vue";
import axios from "axios";
import ShoeForm from "./ShoeForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const shoes = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedShoe = ref(null);

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchShoes = async () => {
  try {
    const res = await axios.get("/api/admin/shoes", {
      headers: { Authorization: `Bearer ${token}` }
    });
    shoes.value = res.data;
  } catch {
    toast.error("Failed to fetch shoes!");
  }
};

const openAddForm = () => {
  isEdit.value = false;
  selectedShoe.value = null;
  showForm.value = true;
};
const openEditForm = (shoe) => {
  isEdit.value = true;
  selectedShoe.value = { ...shoe};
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
                  headers: { Authorization: `Bearer ${token}` }
                });
                shoes.value = shoes.value.filter(b => b.id !== id);
                toast.success("Shoe deleted successfully!");
              } catch {
                toast.error("Failed to delete shoe!");
              }
              toast.dismiss(confirmToastId);
            }
          }, "Yes, Delete"),
          h("button", {
            class: "px-3 py-1 bg-gray-400 text-white rounded hover:bg-gray-500 transition",
            onClick: () => {
              toast.info("Deletion cancelled");
              toast.dismiss(confirmToastId);
            }
          }, "Cancel")
        ])
      ]),
    { timeout: false, closeOnClick: false, draggable: false }
  );
};

onMounted(fetchShoes);
</script>


<style scoped>
.shoe-list {
  padding: 20px;
}
.add-btn {
  margin-bottom: 15px;
  padding: 10px 20px;
  background: #4f46e5;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.add-btn:hover {
  background: #4338ca;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border: 1px solid #d1d5db;
  padding: 8px;
}
.shoe-image {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 4px;
}
.edit-btn {
  background: #fbbf24;
  color: white;
  margin-right: 5px;
  padding: 5px 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.edit-btn:hover {
  background: #f59e0b;
}
.delete-btn {
  background: #ef4444;
  color: white;
  padding: 5px 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
.delete-btn:hover {
  background: #b91c1c;
}
</style>
