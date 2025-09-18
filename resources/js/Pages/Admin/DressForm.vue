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
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  padding: 10px;
}

.modal-card {
  background: #fff;
  width: 100%;
  max-width: 420px;  
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}

form {
  display: grid;
  grid-template-columns: 1fr;
  gap: 12px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 600;
  color: #4b5563;
  font-size: 13px;
  margin-bottom: 4px;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 8px 10px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 13px;
  outline: none;
}

.form-group input:focus,
.form-group select:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 2px rgba(79,70,229,0.15);
}

.preview {
  margin-top: 8px;
  display: flex;
  justify-content: center;
}

.preview img {
  max-width: 200px;
  max-height: 200px;
  object-fit: contain;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 15px;
  flex-wrap: wrap;
}

.save-btn, .close-btn {
  padding: 8px 18px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  font-size: 13px;
  transition: all 0.2s ease;
}

.save-btn {
  background: #4f46e5;
  color: white;
}

.save-btn:hover {
  background: #4338ca;
}

.close-btn {
  background: #ef4444;
  color: white;
}

.close-btn:hover {
  background: #dc2626;
}

.form-group .radio-group {
  display: flex;
  gap: 10px;
  align-items: center;
}

.form-group input[type="radio"] {
  accent-color: black;
  width: 16px;
  height: 16px;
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

@media (max-width: 480px) {
  .modal-card {
    max-width: 95%;
    padding: 15px;
  }
  .preview img {
    max-width: 150px;
    max-height: 150px;
  }
}

</style>
