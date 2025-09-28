<template>
  <div v-if="visible" class="modal-overlay">
    <div class="modal-card">
      <h2>{{ isEdit ? "Edit Dress" : "Add Dress" }}</h2>

      <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
        <div class="form-grid">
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
            <input type="number" v-model.number="localForm.price" required />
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
              <img :src="previewImage" alt="Preview" />
            </div>
          </div>
        </div>

        <div class="form-group radio-group">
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
  price: 0,
  size: "S",
  color: "",
  sale: "0",
  image: null
});

const previewImage = ref(null);

const resetForm = () => {
  localForm.value = { id: null, name: "", description: "", price: 0, size: "S", color: "", sale: "0", image: null };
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
  padding: 20px;
}

.modal-card {
  background: #fff;
  width: 105%;
  max-width: 500px;
  padding: 15px 20px;
  border-radius: 10px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  display: flex;
  flex-direction: column;
  margin-top: 40px;
  height: 475px;
}

h2 {
  font-size: 20px;
  margin-bottom: 10px;
  text-align: center;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px 15px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 3px;
}

.form-group input,
.form-group select {
  padding: 6px 8px;
  font-size: 13px;
  border: 1px solid #d1d5db;
  border-radius: 5px;
}

.preview img {
  max-width: 100px;
  max-height: 100px;
  margin-top: 4px;
  object-fit: contain;
  border-radius: 4px;
  border: 1px solid #e5e7eb;
}

.radio-group {
  display: flex;
  gap: 15px;
  margin-top: 10px;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 10px;
}

.save-btn, .close-btn {
  padding: 6px 12px;
  font-size: 12px;
  border-radius: 5px;
  font-weight: 600;
  border: none;
  cursor: pointer;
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

@media (max-width: 480px) {
  .form-grid {
    grid-template-columns: 1fr;
  }
  .preview img {
    max-width: 80px;
    max-height: 80px;
  }
  .modal-card {
    width: 95%;
    padding: 15px;
  }
}

</style>
