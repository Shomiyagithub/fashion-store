<template>
  <div class="bag-list">
    <h1>Bags</h1>
    <button @click="openAddForm" class="add-btn">Add New Bag</button>

    <BagForm
      :visible="showForm"
      :isEdit="isEdit"
      :bag="selectedBag"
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
        <tr v-for="bag in bags" :key="bag.id">
          <td>{{ bag.id }}</td>
          <td>{{ bag.name }}</td>
          <td>{{ bag.description }}</td>
          <td>Rs {{ bag.price }}</td>
          <td>
            <img v-if="bag.image_url" :src="bag.image_url" alt="" class="bag-image" />
          </td>
          <td>
            <button @click="openEditForm(bag)" class="edit-btn">Edit</button>
            <button @click="confirmDelete(bag.id)" class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from "vue";
import axios from "axios";
import BagForm from "./BagForm.vue";
import { useToast } from "vue-toastification";
import router from "@/router/router.js";

const bags = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedBag = ref(null);

const token = localStorage.getItem("auth_token");
if (!token) router.push("/login");

const toast = useToast();

const fetchBags = async () => {
  try {
    const res = await axios.get("/api/admin/bags", {
      headers: { Authorization: `Bearer ${token}` }
    });
    bags.value = res.data;
  } catch {
    toast.error("Failed to fetch bags!");
  }
};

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
                  headers: { Authorization: `Bearer ${token}` }
                });
                bags.value = bags.value.filter(b => b.id !== id);
                toast.success("Bag deleted successfully!");
              } catch {
                toast.error("Failed to delete bag!");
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

onMounted(fetchBags);
</script>


<style scoped>
.bag-list {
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
.bag-image {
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
