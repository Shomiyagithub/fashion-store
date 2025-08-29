<template>
  <div class="dress-list">
    <h1>Dress List</h1>
    <button @click="openAddForm" class="add-btn">Add New Dress</button>

    <DressForm
      :visible="showForm"
      :isEdit="isEdit"
      :dress="selectedDress"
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
          <th>Size</th>
          <th>Color</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="dress in dresses" :key="dress.id">
          <td>{{ dress.id }}</td>
          <td>{{ dress.name }}</td>
          <td>{{ dress.description }}</td>
          <td>{{ dress.price }}</td>
          <td>{{ dress.size }}</td>
          <td>{{ dress.color }}</td>
          <td>
            <img
              v-if="dress.image_url"
              :src="dress.image_url"
              class="dress-image"
            />
          </td>
          <td>
            <button @click="openEditForm(dress)" class="edit-btn">Edit</button>
            <button @click="confirmDelete(dress.id)" class="delete-btn">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from "vue";
import axios from "axios";
import router from "@/router/router.js";
import DressForm from "./DressForm.vue";
import { useToast } from "vue-toastification";

const dresses = ref([]);
const showForm = ref(false);
const isEdit = ref(false);
const selectedDress = ref(null);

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
    toast.error(" Failed to fetch dresses!");
  }
};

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
      await axios.post(`/api/dresses/${formData.id}?_method=PUT`, data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      toast.success(" Dress updated successfully!");
    } else {
      const res = await axios.post("/api/dresses", data, {
        headers: { Authorization: `Bearer ${token}` },
      });
      dresses.value.push(res.data);
      toast.success(" Dress added successfully!");
    }
    fetchDresses();
    closeForm();
  } catch (err) {
    toast.error(" Failed to save dress!");
  }
};


const confirmDelete = (id) => {
  let confirmToastId; // store the toast id

  confirmToastId = toast(
    (props) =>
      h("div", { class: "p-2" }, [
        h("p", { class: "mb-2 font-semibold" }, "Are you sure you want to delete this dress?"),
        h("div", { class: "flex gap-2" }, [
          h(
            "button",
            {
              class:
                "px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition",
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
                toast.dismiss(confirmToastId); // close the confirm toast
              },
            },
            "Yes, Delete"
          ),

          h(
            "button",
            {
              class:
                "px-3 py-1 bg-gray-400 text-white rounded hover:bg-gray-500 transition",
              onClick: () => {
                toast.info("Deletion cancelled");
                toast.dismiss(confirmToastId);
              },
            },
            "Cancel"
          ),
        ]),
      ]),
    {
      timeout: false, // keep open until user clicks
      closeOnClick: false,
      draggable: false,
    }
  );
};

onMounted(fetchDresses);
</script>

<style scoped>
.dress-list{
width:100%;
padding:20px;
}
.add-btn{
margin-bottom:15px;
padding:10px 20px;
background:#4f46e5;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
.add-btn:hover{
background:#4338ca;
}
table{
width:100%;
border-collapse:collapse;
}
th, td{
border:1px solid #d1d5db;
padding:10px;
text-align:left;
}
.dress-image{
width:50px;
height:50px;
object-fit:cover;
border-radius:4px;
}
.edit-btn{
background:#fbbf24;
color:white;
margin-right:5px;
padding:5px 10px;
border:none;
border-radius:4px;
cursor:pointer;
}
.edit-btn:hover{
background:#f59e0b;
}
.delete-btn{
background:#ef4444;
color:white;
padding:5px 10px;
border:none;
border-radius:4px;
cursor:pointer;
}
.delete-btn:hover{
background:#b91c1c;
}

</style>
