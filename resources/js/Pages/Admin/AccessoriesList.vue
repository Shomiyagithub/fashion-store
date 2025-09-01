<template>
  <div class="accessories-list">
    <h1>Accessories</h1>
    <button @click="openAddForm" class="add-btn">Add New Accessory</button>

    <AccessoriesForm
      :visible="showForm"
      :isEdit="isEdit"
      :accessory="selectedAccessory"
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
        <tr v-for="acc in accessories" :key="acc.id">
          <td>{{ acc.id }}</td>
          <td>{{ acc.name }}</td>
          <td>{{ acc.description }}</td>
          <td>Rs {{ acc.price }}</td>
          <td>
            <img v-if="acc.image_url" :src="acc.image_url" alt="" class="acc-image" />
          </td>
          <td>
            <button @click="openEditForm(acc)" class="edit-btn">Edit</button>
            <button @click="confirmDelete(acc.id)" class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from "vue";
import axios from "axios";
import AccessoriesForm from "./AccessoriesForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const accessories = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedAccessory = ref(null);

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchAccessories = async () => {
  try {
    const res = await axios.get("/api/admin/accessories", {
      headers: { Authorization: `Bearer ${token}` }
    });
    accessories.value = res.data;
  } catch (err) {
    toast.error("Failed to fetch accessories!");
  }
};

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
  for (let key in formData) data.append(key, formData[key]);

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
  }
};

const confirmDelete = (id) => {
  let confirmToastId;
  confirmToastId = toast(
    (props) =>
      h("div", { class: "p-2" }, [
        h("p", { class: "mb-2 font-semibold" }, "Are you sure you want to delete this accessory?"),
        h("div", { class: "flex gap-2" }, [
          h("button", {
            class: "px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition",
            onClick: async () => {
              try {
                await axios.delete(`/api/admin/accessories/${id}`, {
                  headers: { Authorization: `Bearer ${token}` }
                });
                accessories.value = accessories.value.filter(a => a.id !== id);
                toast.success("Accessory deleted successfully!");
              } catch (err) {
                toast.error("Failed to delete accessory!");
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

onMounted(fetchAccessories);
</script>

<style scoped>
.accessories-list {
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
.acc-image {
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
