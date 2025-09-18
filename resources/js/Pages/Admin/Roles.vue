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

          <td>
            <button class="btn-edit" @click="editRole(role)">Edit</button>
            <button class="btn-delete" @click="deleteRole(role.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
    <p v-else>No roles found.</p>

    <div v-if="showModal" class="modal">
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

  async deleteRole(id) {
  if (!confirm("Are you sure you want to delete this role?")) return;

  try {
    const res = await axios.delete(`/api/roles/${id}`, {
      headers: { Authorization: `Bearer ${this.getAuthToken()}` },
    });
    this.roles = this.roles.filter(role => role.id !== id);
    alert(res.data.message || "Role deleted successfully!");
  } catch (err) {

    if (err.response) {
      console.error("Server response error:", err.response.data);
      alert(err.response.data.error || err.response.data.message || "Failed to delete role");
    }

    else if (err.request) {
      console.error("No response received:", err.request);
      alert("No response from server. Please try again.");
    }

    else {
      console.error("Error setting up request:", err.message);
      alert(err.message);
    }
  }
}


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
  background: #2e5c48;
  color: white;
  padding: 8px 15px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  margin-bottom: 15px;
  transition: background 0.3s;
}
.btn-create:hover {
  background: #244137;
}

.roles-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 0.95rem;
}

.roles-table th, .roles-table td {
  padding: 10px 15px;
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

.btn-edit {
  background: #ffc107;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  margin-right: 6px;
}
.btn-edit:hover {
  background: #e0a800;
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
  top:0; left:0;
  right:0; bottom:0;
  background: rgba(0,0,0,0.5);
  display:flex;
  justify-content:center;
  align-items:center;
  z-index: 1000;
}

.modal-content {
  background:#fff;
  padding:25px;
  border-radius:12px;
  width:400px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.actions {
  margin-top:20px;
  display:flex;
  justify-content:flex-end;
}

.btn {
  background:#28a745;
  color:white;
  padding:6px 12px;
  margin-right:8px;
  border-radius:8px;
  border:none;
  cursor:pointer;
  transition: background 0.3s;
}
.btn:hover {
  background:#218838;
}

.btn-cancel {
  background:#6c757d;
  color:white;
  padding:6px 12px;
  border-radius:8px;
  border:none;
  cursor:pointer;
}
.btn-cancel:hover {
  background:#5a6268;
}

.permissions-list {
  margin-top: 15px;
}
.checkbox {
  margin:5px 0;
  display: flex;
  align-items: center;
}
.checkbox label {
  margin-left: 8px;
}

.field-error {
  color:#dc2626;
  font-size:0.85rem;
  margin-top: 4px;
}

.text-muted {
  color:#6c757d;
  font-style:italic;
}

</style>
