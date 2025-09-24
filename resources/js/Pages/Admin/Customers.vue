<template>
  <div class="admin-customers-page">
    <h2>Customers</h2>

    <table class="customers-table" v-if="customers.length">
      <thead>
        <tr>
          <th>ID</th>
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
            <img v-if="customer.user.profile_pic_url" :src="customer.user.profile_pic_url" alt="profile" />
          </td>
          <td>{{ customer.language }}</td>
          <td class="actions">
            <button class="edit-btn" @click="openEditForm(customer)">Edit</button>
            <button class="delete-btn" @click="confirmDelete(customer.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-else class="no-customers">
      No customers found.
    </div>

   <!-- Edit Modal -->
<div v-if="showEdit" class="modal" @click.self="showEdit = false">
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


    <div v-if="customerToDelete" class="modal delete-modal" @click.self="customerToDelete = null">
      <div class="modal-content">
        <h3>Delete Customer</h3>
        <p>Are you sure you want to delete customer: <strong>{{ customerToDelete.user.name }}</strong>?</p>
        <div class="button-actions">
          <button class="delete" @click="confirmDeleteCustomer">Yes, Delete</button>
          <button class="cancel" @click="customerToDelete = null">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useToast } from "vue-toastification"

const customers = ref([])
const customerToDelete = ref(null)
const showEdit = ref(false)
const editForm = ref({ id: null, name: '', email: '', contact_no: '', address: '', language: 'en', profile_photo: null })
const token = localStorage.getItem('auth_token')
const toast = useToast()

const fetchCustomers = async () => {
  try {
    const res = await axios.get('/api/admin/customers', { headers: { Authorization: `Bearer ${token}` } })
    customers.value = res.data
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
    language: customer.language
  }
  showEdit.value = true
}

const handleFileChange = (e) => { editForm.value.profile_photo = e.target.files[0] }

const updateCustomer = async () => {
  try {
    const { id, name, email, contact_no, address, profile_photo, language } = editForm.value
    await axios.put(`/api/admin/customers/${id}`, { name, email, contact_no, address, profile_photo, language }, { headers: { Authorization: `Bearer ${token}` } })
    showEdit.value = false
    fetchCustomers()
    toast.success("Customer updated successfully")
  } catch (err) {
    console.error(err)
    toast.error("Failed to update customer")
  }
}

const confirmDelete = (customerId) => {
  customerToDelete.value = customers.value.find(c => c.id === customerId)
}

const confirmDeleteCustomer = async () => {
  try {
    await axios.delete(`/api/admin/customers/${customerToDelete.value.id}`, { headers: { Authorization: `Bearer ${token}` } })
    customers.value = customers.value.filter(c => c.id !== customerToDelete.value.id)
    customerToDelete.value = null
    toast.success("Customer deleted successfully")
  } catch (err) {
    console.error(err)
    toast.error("Failed to delete customer")
  }
}

onMounted(fetchCustomers)
</script>

<style scoped>
h2 {
  margin-bottom: 20px;
  font-size: 1.5rem;
  font-weight: 600;
}

.customers-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}
.customers-table th, .customers-table td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
  vertical-align: middle;
}
.customers-table th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}
.customers-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}
.customers-table tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #ddd;
 }

 .actions {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.actions button {
  margin-right: 6px;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s;
  flex: 1 1 auto;
  min-width: 2px;
}
.edit-btn {
  background-color:  #4caf50;;
  color: #fff;
  width: 34px;

}

.edit-btn:hover {
  background-color: #43a047;;
}

.delete-btn {
  background-color: #dc3545;
  color: #fff;
  width: 50px;
  height: 35px;

}

.delete-btn:hover {
  background-color: #c82333;
}

.no-customers {
  text-align: center;
  padding: 25px;
  font-weight: 500;
  color: #6b7280;
}


.modal {
  position: fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background: rgba(0,0,0,0.5);
  display:flex;
  justify-content:center;
  align-items:center;
  z-index:1000;
}

.modal-content {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  width: 600px;
  max-width: 95%;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  animation: fadeIn 0.3s ease-out forwards;
  text-align: left;
  font-size: 0.95rem;
}

.edit-form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
}
.form-group label {
  font-weight: 600;
  margin-bottom: 6px;
  color: #111827;
}
.form-group input,
.form-group select,
.form-group input[type="file"] {
  padding: 8px 10px;
  font-size: 0.95rem;
  border-radius: 6px;
  border: 1px solid #d1d5db;
  background-color: #fff;
  box-sizing: border-box;
  height: 38px;
}
.form-group input[type="file"] { height: auto; padding: 6px; }

.form-group input:focus,
.form-group select:focus,
.form-group input[type="file"]:focus {
  border-color: #2563eb;
  outline: none;
}

.form-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 20px;
}

.btn.save-btn {
  background-color: #2563eb;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s;
}
.btn.save-btn:hover {
  background-color: #1d4ed8;
}

.btn.cancel-btn {
  background-color: #dc3545;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s;
}
.btn.cancel-btn:hover {
  background-color: #b91c1c;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* Responsive for mobile */
@media (max-width: 700px) {
  .edit-form { grid-template-columns: 1fr; }
  .modal-content { width: 90%; padding: 20px; }
}

.modal.delete-modal .modal-content {
  width:400px;
  text-align:center;
}

.modal.delete-modal .button-actions {
  display:flex;
  justify-content:center;
  gap:15px;
}

.modal.delete-modal .button-actions button {
  flex:1;
  padding:8px 0;
  border-radius:6px;
  font-weight:500;
  border:none;
  cursor:pointer;
}

.modal.delete-modal .button-actions .delete {
  background:#f44336;
  color:#fff;
}

.modal.delete-modal .button-actions .cancel {
  background:#6c757d;
  color:#fff;
}

.modal.delete-modal .button-actions .delete:hover {
  background:#c82333;
}
.modal.delete-modal .button-actions .cancel:hover {
  background:#5a6268;
}

@media (max-width: 480px) {
  .actions button {
    flex: 1 1 48%;
    font-size: 0.75rem;
    padding: 4px 6px;
  }
}


@keyframes fadeIn { from
{ opacity:0; } to { opacity:1; }
}
</style>
