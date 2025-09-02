<template>
  <div v-if="visible" class="modal-overlay">
    <div class="modal-card">
      <h2>{{ isEdit ? "Edit Accessory" : "Add New Accessory" }}</h2>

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
          <input type="number" v-model.number="localForm.price" required />
        </div>

        <div class="form-group">
          <label>Image:</label>
          <input type="file" @change="handleImage" />
          <div v-if="previewImage" class="preview">
            <img :src="previewImage" alt="Preview" />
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


          <div class="form-group">
          <label>Sale:</label>
       <div class="radio-group">
         <label>
         <input type="radio" value="true" v-model="localForm.sale" /> Sale
        </label>
        <label>
      <input type="radio" value="false" v-model="localForm.sale" /> Not Sale
       </label>
     </div>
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
  accessory: Object
});
const emit = defineEmits(["close", "submit"]);

const localForm = ref({
  id: null,
  name: "",
  description: "",
  price: 0,
  sale: "0",
  image: null
});
const previewImage = ref(null);

const resetForm = () => {
  localForm.value = { id: null, name: "", description: "", price: 0, sale: "0", image: null };
  previewImage.value = null;
};


watch(() => props.accessory, (newVal) => {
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
.modal-overlay{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.5);
  display:flex;
  justify-content:center;
  align-items:center;
}
.modal-card{
  background:white;
  padding:20px;
  border-radius:8px;
  width:400px;
}

.form-group{
    margin-bottom:15px;
 }
.form-group input{
    width:100%;
    padding:6px;
    border:1px solid #ccc;
    border-radius:4px;
}
.modal-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
}
.save-btn{
    background:#4f46e5;
    color:white;
    padding:6px 12px;
    border:none;
    border-radius:4px;
    cursor:pointer;
}
.save-btn:hover{
    background:#4338ca;
}
.close-btn{
    background:gray;
    color:white;
    padding:6px 12px;
    border:none;
    border-radius:4px;
    cursor:pointer;
}
.preview img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:4px;
    margin-top:5px;
}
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
