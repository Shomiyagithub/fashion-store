<template>
  <div>
    <h2>Customers</h2>
    <table>
      <thead>
        <tr>
          <th>Customer ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Address</th>
          <th>Profile</th>
          <th>Language</th>
          <th>Actions</th>

        </tr>
      </thead>
      <tbody>
        <tr v-for="customer in customers" :key="customer.id">
          <td>{{ customer.id }}</td>
          <td>{{ customer.user.name }}</td>
          <td>{{ customer.user.email }}</td>
          <td>{{ customer.contact_no }}</td>
          <td>{{ customer.address }}</td>
          <td>
            <img v-if="customer.user.profile_pic_url" :src="customer.user.profile_pic_url" width="50" />
          </td>
          <td>{{ customer.language }}</td>
          <td>
            <button @click="openEditForm(customer)" class="edit-btn">Edit</button>
            <button @click="confirmDelete(customer.id)" class="delete-btn">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="showEdit" class="modal">
      <div class="modal-content">
        <h3>Edit Customer</h3>
        <form @submit.prevent="updateCustomer" class="edit-form">
          <div class="form-group">
            <label>Name</label>
            <input type="text" v-model="editForm.name" required />
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" v-model="editForm.email" required />
          </div>

          <div class="form-group">
            <label>Contact</label>
            <input type="text" v-model="editForm.contact_no" />
          </div>

          <div class="form-group">
            <label>Address</label>
            <input type="text" v-model="editForm.address" />
          </div>

          <div class="form-group">
            <label>Profile Photo</label>
           <input type="file" @change="handleFileChange" accept="image/*" />
         </div>

          <div class="form-group">
            <label>Language</label>
            <select v-model="editForm.language">
              <option value="en">English</option>
              <option value="de">German</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn save-btn">Save</button>
            <button type="button" class="btn cancel-btn" @click="showEdit = false">Cancel</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useToast } from "vue-toastification"

const customers = ref([])
const showEdit = ref(false)
const editForm = ref({ id: null, name: '', email: '', contact_no: '', address: '', language: 'en' })

const token = localStorage.getItem('auth_token')
const emit = defineEmits(['customersChange'])
const toast = useToast()

const fetchCustomers = async () => {
  try {
    const res = await axios.get('/api/admin/customers', { headers: { Authorization: `Bearer ${token}` } })
    customers.value = res.data
    emit('customersChange')
  } catch (err) { console.error(err) }
}

const openEditForm = (customer) => {
  editForm.value = {
    id: customer.id,
    name: customer.user.name,
    email: customer.user.email,
    contact_no: customer.contact_no,
    address: customer.address,
    profile_photo: null,
    language: customer.language,
  }
  showEdit.value = true
}

const handleFileChange = (event) => {
  editForm.value.profile_photo = event.target.files[0];
};

const updateCustomer = async () => {
  try {
    const { id, name, email, contact_no, address, profile_photo, language } = editForm.value
    await axios.put(`/api/admin/customers/${id}`,
      { name, email, contact_no, address, profile_photo, language },
      { headers: { Authorization: `Bearer ${token}` } }
    )
    showEdit.value = false
    fetchCustomers()
    toast.success("Customer updated successfully ")
  } catch (err) {
    console.error(err)
    toast.error("Failed to update customer ")
  }
}


const confirmDelete = async (id) => {
  if (!confirm('Are you sure you want to delete this customer?')) return
  try {
    await axios.delete(`/api/admin/customers/${id}`, { headers: { Authorization: `Bearer ${token}` } })
    fetchCustomers()
  } catch (err) { console.error(err) }
}


onMounted(fetchCustomers)
</script>


<style scoped>
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: center;
}
th {
  background: #4c5254;
  color: white;
}
.edit-btn {
  background-color: #4caf50;
  color: white;
  margin-right: 5px;
  padding: 4px 8px;
  border: none;
  cursor: pointer;
}
.delete-btn {
  background-color: #f44336;
  color: white;
  padding: 4px 8px;
  border: none;
  cursor: pointer;
}


.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.4);
  display: flex; justify-content: center; align-items: center;
  z-index: 1000;
}
.modal-content {
  background: #fff;
  padding: 20px 30px;
  border-radius: 10px;
  width: 400px;
  max-width: 90%;
}
.edit-form .form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}
.edit-form .form-group label {
  font-weight: 500;
  margin-bottom: 5px;
}
.edit-form .form-group input,.edit-form .form-group select {
  padding: 8px 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
}
.form-actions {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
}
.btn.save-btn {
  background-color: #4caf50;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}
.btn.save-btn:hover {
  background-color: #45a049;
}
.btn.cancel-btn {
  background-color: #f44336;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}
.btn.cancel-btn:hover {
  background-color: #e53935;
}
</style>
