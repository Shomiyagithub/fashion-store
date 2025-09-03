<template>
  <div v-if="visible" class="modal-overlay">
    <div class="modal-card">
      <h2>{{ isEdit ? "Edit Dress" : "Add New Dress" }}</h2>

      <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
        <div class="form-group">
          <label>Name:</label>
          <input type="text" v-model="localForm.name" required />
        </div>

        <div class="form-group">
          <label>Description:</label>
          <input type="text" v-model="localForm.description" required />
        </div>

        <div class="form-group">
          <label>Price:</label>
          <input type="number" v-model="localForm.price" required />
        </div>

        <div class="form-group">
          <label>Size:</label>
          <select v-model="localForm.size" required>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
          </select>
        </div>

        <div class="form-group">
          <label>Color:</label>
          <input type="text" v-model="localForm.color" required />
        </div>

        <div class="form-group">
          <label>Image:</label>
          <input type="file" @change="handleImage" />
          <div v-if="previewImage" class="preview">
            <img v-if="previewImage" :src="previewImage" alt="Preview" />

          </div>
        </div>

         <div class="form-group">
          <label>Status:</label>
          <label>
            <input type="radio" value="1" v-model="localForm.sale" /> Sale
          </label>
          <label>
            <input type="radio" value="0" v-model="localForm.sale" /> Not Sale
          </label>
        </div>

        <div class="modal-actions">
          <button type="submit" class="save-btn">{{ isEdit ? "Update" : "Save" }}</button>
          <button type="button" class="close-btn" @click="closeForm">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  visible: Boolean,
  isEdit: Boolean,
  dress: Object
});

const emit = defineEmits(["close", "submit"]);

const localForm = ref({
  id: null,
  name: "",
  description: "",
  price: "",
  size: "",
  color: "",
  sale: "0",
  image: null
});

const previewImage = ref(null);

const resetForm = () => {
  localForm.value = {
    id: null,
    name: "",
    description: "",
    price: "",
    size: "",
    color: "",
    sale: "0",
    image: null
  };
  previewImage.value = null;
};
watch(() => props.dress, (newVal) => {
  if (newVal) {
     localForm.value = { ...newVal, sale: newVal.sale ? "1" : "0" };
    previewImage.value = newVal.image_url || null;
  } else {
    resetForm();
  }
}, { immediate: true });



const handleImage = (e) => {
  const file = e.target.files[0];
  localForm.value.image = file;
  if (file) previewImage.value = URL.createObjectURL(file);
};

const handleSubmit = () => {
  emit("submit", localForm.value);
  resetForm();
};

const closeForm = () => {
  resetForm();
  emit("close");
};
</script>

<style scoped>
.modal-overlay {
position: fixed;
top: 0; left:0;
right:0;
bottom:0;
background: rgba(0,0,0,0.5);
display:flex;
justify-content:center;
align-items:center;
z-index:1000;
padding:20px;
overflow-y:auto;
}
.modal-card {
background:white;
width:100%;
max-width:600px;
padding:30px;
border-radius:12px;
box-shadow:0 15px 35px rgba(0,0,0,0.25);
position:relative;
max-height:90vh;
overflow-y:auto;
}
form {
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}
form .form-group:nth-last-child(2), form .modal-actions {
grid-column:1/-1;
}
.form-group {
display:flex;
flex-direction:column;
}
.form-group label {
margin-bottom:6px;
font-weight:600;
color:#4b5563;
font-size:14px;
}
.form-group input, .form-group select {
width:100%;
padding:12px 15px;
border:1px solid #d1d5db;
border-radius:8px;
font-size:14px;
outline:none;
transition:all 0.2s ease;
}
.form-group input:focus, .form-group select:focus {
border-color:#4f46e5;
box-shadow:0 0 0 3px rgba(79,70,229,0.15);
}
.preview {
margin-top:10px;
display:flex;
justify-content:center;
}
.preview img {
max-width:250px;
max-height:250px;
object-fit:contain;
border-radius:10px;
border:1px solid #e5e7eb;
}
.modal-actions {
display:flex;
justify-content:flex-end;
gap:12px;
margin-top:25px;
flex-wrap:wrap;
}
.save-btn, .close-btn {
padding:10px 25px;
border:none;
border-radius:8px;
font-weight:600;
cursor:pointer;
font-size:14px;
transition:all 0.3s ease;
 }
.save-btn {
background:#4f46e5;
color:white;
}
.save-btn:hover {
background:#4338ca;
}
.close-btn {
background:#ef4444;
color:white;
}
.close-btn:hover {
background:#dc2626;
}
@media (max-width:768px){form
{grid-template-columns:1fr;}}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  font-weight: 400;
  color: #1f2937;
  margin-bottom: 5px;
}

.form-group .radio-group {
  display: flex;
  gap: 15px;
  align-items: center;
}

.form-group input[type="radio"] {
  accent-color: black;
  width: 18px;
  height: 18px;
  cursor: pointer;
}

.form-group .radio-label {
  font-weight: 400;
  color: #374151;
  cursor: pointer;
}

.form-group .radio-label:hover {
  color: #4f46e5;
}





</style>
