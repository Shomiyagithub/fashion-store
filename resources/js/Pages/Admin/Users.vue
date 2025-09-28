<template>
  <div class="page-container">
    <h2 class="title">Manage Admin Users</h2>
    <button class="btn-create" @click="openModal('create')">+ Add Admin</button>

    <table class="permissions-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="admin in admins" :key="admin.id">
          <td>{{ admin.name }}</td>
          <td>{{ admin.email }}</td>
          <td>{{ admin.roles?.[0]?.name ?? "No role" }}</td>
          <td class="actions">
            <button class="btn-edit" @click="editAdmin(admin)">Edit</button>
            <button class="btn-delete" @click="deleteAdmin(admin)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="showModal" class="modal">
      <div class="modal-content">
        <h3>{{ isEdit ? "Edit Admin" : "Add Admin" }}</h3>

        <input type="text" v-model="form.name" placeholder="Name" class="input" />
        <input type="email" v-model="form.email" placeholder="Email" class="input" />
        <input v-if="!isEdit" type="password" v-model="form.password" placeholder="Password" class="input" />

        <select v-model="form.roles[0]" class="input">
          <option value="admin">Admin</option>
          <option value="super admin">Super Admin</option>
        </select>

        <div class="modal-actions">
          <button class="btn" @click="submitForm">{{ isEdit ? "Update" : "Save" }}</button>
          <button class="btn-cancel" @click="closeModal">Cancel</button>
        </div>
      </div>
    </div>

<!-- Admin Delete Modal -->
<div v-if="adminToDelete" class="modal delete-modal" @click.self="closeDeleteModal">
  <div class="modal-content">
    <h3>Delete Admin #{{ adminToDelete.id }}</h3>
    <p>Are you sure you want to delete <strong>{{ adminToDelete.name }}</strong>?</p>
    <div class="button-actions">
      <button class="delete-confirm-btn" @click="confirmDelete">Yes, Delete</button>
      <button class="cancel-btn" @click="closeDeleteModal">Cancel</button>
    </div>
  </div>
</div>


  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      showModal: false,
      isEdit: false,
      admins: [],
      adminToDelete: null,
      form: {
        id: null,
        name: "",
        email: "",
        password: "",
        roles: ["admin"],
      },
    };
  },
  methods: {
    openModal(type, admin = null) {
      this.showModal = true;
      if (type === "edit" && admin) {
        this.isEdit = true;
        this.form = {
          id: admin.id,
          name: admin.name,
          email: admin.email,
          password: "",
          roles: [admin.roles?.[0]?.name || "admin"],
        };
      } else {
        this.isEdit = false;
        this.form = { id: null, name: "", email: "", password: "", roles: ["admin"] };
      }
    },

    closeModal() {
      this.showModal = false;
    },

    async fetchAdmins() {
      const token = localStorage.getItem("auth_token");
      try {
        const res = await axios.get("/api/admin/users", {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.admins = res.data;
      } catch (err) {
        console.error(err);
      }
    },

    deleteAdmin(admin) {
      this.adminToDelete = admin;
    },

    async confirmDelete() {
      if (!this.adminToDelete) return;

      try {
        const token = localStorage.getItem("auth_token");
        await axios.delete(`/api/admin/users/${this.adminToDelete.id}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        alert("Admin deleted successfully");
        this.fetchAdmins();
        this.closeDeleteModal();
      } catch (err) {
        alert(err.response?.data?.message || "Delete failed");
        console.error(err);
      }
    },

    closeDeleteModal() {
      this.adminToDelete = null;
    },

    async submitForm() {
      const token = localStorage.getItem("auth_token");
      try {
        const payload = {
          name: this.form.name,
          email: this.form.email,
          password: this.isEdit ? undefined : this.form.password,
          roles: this.form.roles,
        };

        if (this.isEdit) {
          await axios.put(`/api/admin/users/${this.form.id}`, payload, {
            headers: { Authorization: `Bearer ${token}` },
          });
          alert("Admin updated successfully");
        } else {
          await axios.post("/api/admin/users", payload, {
            headers: { Authorization: `Bearer ${token}` },
          });
          alert("Admin created successfully");
        }

        this.closeModal();
        this.fetchAdmins();
      } catch (err) {
        alert(err.response?.data?.message || "Action failed");
      }
    },

    editAdmin(admin) {
      this.openModal("edit", admin);
    },
  },

  mounted() {
    this.fetchAdmins();
  },
};
</script>

<style scoped>
.page-container {
  padding: 25px;
  max-width: 1000px;
  margin: 0 auto;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.title {
  margin-bottom: 20px;
  font-size: 1.5rem;
  font-weight: 600;
}

.btn-create {
  background:  #2563eb;
  color: white;
  padding: 8px 15px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  margin-bottom: 15px;
  transition: background 0.3s;
}
.btn-create:hover { background: #1d4ed8; }

.permissions-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}
.permissions-table th, .permissions-table td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
}
.permissions-table th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}
.permissions-table tbody tr:nth-child(even) {
  background-color: #f9f9f9; }

.permissions-table tbody tr:hover {
  background-color: #f1f1f1; transition: 0.3s;
}


.actions {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.actions button {
  border: none;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s;
}

.btn-edit {
   background-color: #4caf50;
  color: #fff;
  min-width: 6px;
  height: 34px;
  font-size: 0.8rem;
  padding: 0 10px;
  text-align: center;
}
.btn-edit:hover {
  background-color: #43a047;
}

.btn-delete {
 background-color: #dc3545;
  color: #fff;
  min-width: 70px;
  height: 36px;
  font-size: 0.9rem;
  padding: 0 12px;
  text-align: center;
}
.btn-delete:hover {
  background-color: #c82333;
}

.input {
  width: 100%;
  padding: 8px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
}

.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 400px;
  max-width: 95%;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.modal-actions {
  margin-top: 15px;
  display: flex;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 8px;
}

.btn {
  background: #28a745;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
}

.btn:hover {
  background: #218838;
}

.btn-cancel {
  background: #6c757d;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
}

.btn-cancel:hover {
  background: #5a6268;
}


.modal.delete-modal .modal-content {
  width: 400px;
  height: 200px;
  max-width: 90%;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
}

.modal.delete-modal .button-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.modal.delete-modal .delete-confirm-btn {
  background-color: #f44336;
  color: #fff;
  padding: 8px 0;
  flex: 1;
}

.modal.delete-modal .cancel-btn {
  background-color: #ddd;
  color: #333;
  padding: 8px 0;
  flex: 1;
}

.modal.delete-modal .delete-confirm-btn:hover {
  background-color: #c82333;
}

.modal.delete-modal .cancel-btn:hover {
  background-color: #ccc;
}


@media (max-width: 768px) {
 .permissions-table th,
  .permissions-table td {
    font-size: 0.85rem;
    padding: 6px 8px;
  }
  .actions {
    gap: 4px;
  }
  .modal-content { width: 90%; padding: 15px; }
}

@media (max-width: 480px) {
  .actions {
    flex-direction: row;
    justify-content: space-between;
  }
  .btn-edit {
    flex: 1;
    max-width: 80px;
  }
  .btn-delete {
    flex: 2;
    max-width: 150px;
  }
}
</style>
