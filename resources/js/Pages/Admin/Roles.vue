<template>
  <div class="page-container">
    <h2 class="title">Manage Roles</h2>

    <button class="btn-create" @click="openCreateModal">+ Add Role</button>

    <table class="roles-table" v-if="roles.length">
      <thead>
        <tr>
          <th>Role Name</th>
          <th>Permissions</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="role in roles" :key="role.id">
          <td>{{ role.name }}</td>
          <td>
            <span v-if="role.permissions.length">
              {{ role.permissions.map(p => p.name).join(", ") }}
            </span>
            <span v-else class="text-muted">None</span>
          </td>

          <td class="action-buttons">
            <button class="btn-edit" @click="editRole(role)">Edit</button>
            <button class="btn-delete" @click="openDeleteModal(role)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
    <p v-else>No roles found.</p>

    <div v-if="showModal" class="modal" @click.self="closeModal">
      <div class="modal-content">
        <h3>{{ isEdit ? "Edit Role" : "Create Role" }}</h3>

        <input v-model="form.name" placeholder="Role Name" class="input" />

        <div class="permissions-list">
          <h4>Select Permissions:</h4>
          <div v-for="perm in permissions" :key="perm.id" class="checkbox">
            <input
              type="checkbox"
              :id="`perm-${perm.id}`"
              :value="perm.name"
              v-model="form.permissions"
            />
            <label :for="`perm-${perm.id}`">{{ perm.name }}</label>
          </div>
        </div>

        <div class="actions">
          <button class="btn" @click="saveRole">{{ isEdit ? "Update" : "Create" }}</button>
          <button class="btn-cancel" @click="closeModal">Cancel</button>
        </div>

        <div v-if="errors.length" class="error-messages">
          <p v-for="(err, index) in errors" :key="index" class="field-error">{{ err }}</p>
        </div>
      </div>
    </div>

   <div v-if="roleToDelete" class="modal delete-modal" @click.self="closeDeleteModal">
  <div class="modal-content">
    <h3>Delete Role</h3>
    <p>Are you sure you want to delete the role: <strong>{{ roleToDelete.name }}</strong>?</p>
    <div class="button-actions">
      <button class="delete" @click="confirmDelete">Yes, Delete</button>
      <button class="cancel" @click="closeDeleteModal">Cancel</button>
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
      roles: [],
      permissions: [],
      showModal: false,
      isEdit: false,
      form: { id: null, name: "", permissions: [] },
      errors: [],
      roleToDelete: null,
    };
  },
  async created() {
    await this.fetchRoles();
    await this.fetchPermissions();
  },
  methods: {
    getAuthToken() {
      return localStorage.getItem("auth_token");
    },

    async fetchRoles() {
      try {
        const res = await axios.get("/api/roles", {
          headers: { Authorization: `Bearer ${this.getAuthToken()}` },
        });
        this.roles = res.data;
      } catch (err) {
        console.error("Error fetching roles:", err);
        if (err.response?.status === 401) {
          alert("Session expired. Please log in again.");
          window.location.href = "/login";
        }
      }
    },

    async fetchPermissions() {
      try {
        const res = await axios.get("/api/permissions", {
          headers: { Authorization: `Bearer ${this.getAuthToken()}` },
        });
        this.permissions = res.data;
      } catch (err) {
        console.error("Error fetching permissions:", err);
        if (err.response?.status === 401) {
          alert("Session expired. Please log in again.");
          window.location.href = "/login";
        }
      }
    },

    openCreateModal() {
      this.isEdit = false;
      this.form = { id: null, name: "", permissions: [] };
      this.errors = [];
      this.showModal = true;
    },

    editRole(role) {
      this.isEdit = true;
      this.form = {
        id: role.id,
        name: role.name,
        permissions: role.permissions.map(p => p.name),
      };
      this.errors = [];
      this.showModal = true;
    },

    closeModal() {
      this.showModal = false;
    },

    async saveRole() {
      try {
        const payload = { name: this.form.name, permissions: this.form.permissions };
        if (this.isEdit) {
          await axios.put(`/api/roles/${this.form.id}`, payload, {
            headers: { Authorization: `Bearer ${this.getAuthToken()}` },
          });
          alert("Role updated successfully!");
        } else {
          await axios.post("/api/roles", payload, {
            headers: { Authorization: `Bearer ${this.getAuthToken()}` },
          });
          alert("Role created successfully!");
        }
        this.closeModal();
        await this.fetchRoles();
      } catch (err) {
        console.error("Error saving role:", err);
        this.errors = [];
        if (err.response?.status === 422) {
          this.errors = Object.values(err.response.data.errors).flat();
        } else {
          alert(err.response?.data?.message || "Failed to save role");
        }
      }
    },

    openDeleteModal(role) {
      this.roleToDelete = role;
    },

    closeDeleteModal() {
      this.roleToDelete = null;
    },

    async confirmDelete() {
    if (!this.roleToDelete) return;
    try {
      const res = await axios.delete(`/api/roles/${this.roleToDelete.id}`, {
        headers: { Authorization: `Bearer ${this.getAuthToken()}` },
      });
      this.roles = this.roles.filter(role => role.id !== this.roleToDelete.id);
      alert(res.data.message || "Role deleted successfully!");
    } catch (err) {
      console.error("Error deleting role:", err);
      alert(err.response?.data?.message || "Failed to delete role");
    } finally {
      this.closeDeleteModal();
    }
  },
}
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
  background: #2563eb;
  color: white;
  padding: 8px 15px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  margin-bottom: 15px;
  transition: background 0.3s;
}
.btn-create:hover {
  background: #1d4ed8;
}

.roles-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}
.roles-table th, .roles-table td {
  padding: 2px 15px;
  border: 1px solid #ddd;
  text-align: left;
}
.roles-table th {
  background-color: #4c5254;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
}
.roles-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}
.roles-table tbody tr:hover {
  background-color: #f1f1f1;
  transition: 0.3s;
}

.action-buttons {
  white-space: nowrap;
}
.btn-edit {
  background: #4caf50;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-right: 6px;
}
.btn-edit:hover {
  background: #43a047;
}
.btn-delete {
  background: #dc3545;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}
.btn-delete:hover {
  background: #c82333;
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
  width: 350px;
  max-width: 90%;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  font-size: 0.9rem;
}

.actions {
  margin-top: 20px;
  display: flex;
  justify-content: flex-end;
}
.btn {
  background: #28a745;
  color: white;
  padding: 6px 12px;
  margin-right: 8px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  transition: background 0.3s;
}
.btn:hover {
  background: #218838;
}
.btn-cancel {
  background: #6c757d;
  color: white;
  padding: 6px 12px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
}
.btn-cancel:hover {
  background: #5a6268;
}

.field-error {
  color: #dc2626;
  font-size: 0.85rem;
  margin-top: 4px;
}
.text-muted {
  color: #6c757d;
  font-style: italic;
}

.modal.delete-modal .modal-content {
  width: 400px;
  max-width: 90%;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
  text-align: center;
  animation: fadeIn 0.3s ease-out forwards;
}

.modal.delete-modal h3 {
  margin-bottom: 15px;
  font-size: 1.2rem;
  color: #222;
}

.modal.delete-modal p {
  margin-bottom: 20px;
  font-size: 0.95rem;
  color: #555;
}

.modal.delete-modal .button-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.modal.delete-modal .button-actions button {
  flex: 1;
  padding: 8px 0;
  font-size: 0.9rem;
  border-radius: 6px;
  font-weight: 500;
  transition: 0.3s ease;
}

.modal.delete-modal .button-actions button.delete {
  background-color: #f44336;
  color: #fff;
}

.modal.delete-modal .button-actions button.cancel {
  background-color: #ddd;
  color: #333;
}

.modal.delete-modal .button-actions button:hover {
  opacity: 0.9;
}


</style>
