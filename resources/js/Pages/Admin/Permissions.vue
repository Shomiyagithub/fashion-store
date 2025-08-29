<template>
  <div class="page-container">
    <h2 class="title">Manage Permissions</h2>
    <button class="btn-create" @click="openModal">+ Add Permission</button>

    <table class="permissions-table">
      <thead>
        <tr>
          <th>Permission Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="perm in permissions" :key="perm.id">
          <td>{{ perm.name }}</td>
          <td>
            <button class="btn-edit" @click="editPermission(perm)">Edit</button>
            <button class="btn-delete" @click="deletePermission(perm.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
    
    <div v-if="showModal" class="modal">
      <div class="modal-content">
        <h3>{{ isEditing ? "Edit Permission" : "Add Permission" }}</h3>

        <input type="text" v-model="permissionName" placeholder="Permission Name" class="input" />

        <div v-if="errors.length" class="error-messages">
          <p v-for="(err, index) in errors" :key="index" class="field-error">{{ err }}</p>
        </div>

        <div class="actions">
          <button class="btn" @click="savePermission">{{ isEditing ? "Update" : "Save" }}</button>
          <button class="btn-cancel" @click="closeModal">Cancel</button>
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
      permissions: [],
      showModal: false,
      permissionName: "",
      isEditing: false,
      editingPermissionId: null,
      errors: [],
    };
  },
  async created() {
    await this.fetchPermissions();
  },
  methods: {
    getAuthToken() {
      return localStorage.getItem("auth_token");
    },

    async fetchPermissions() {
      try {
        const token = this.getAuthToken();
        const res = await axios.get("/api/permissions", {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.permissions = res.data;
      } catch (err) {
        console.error("Error fetching permissions:", err);
        if (err.response && err.response.status === 401) {
          alert("Session expired. Please log in again.");
          window.location.href = "/login";
        }
      }
    },

    openModal() {
      this.isEditing = false;
      this.permissionName = "";
      this.editingPermissionId = null;
      this.errors = [];
      this.showModal = true;
    },

    closeModal() {
      this.showModal = false;
    },

    async savePermission() {
      this.errors = [];
      if (!this.permissionName.trim()) return this.errors.push("Permission name is required");

      try {
        const token = this.getAuthToken();
        if (this.isEditing) {
          await axios.put(
            `/api/permissions/${this.editingPermissionId}`,
            { name: this.permissionName },
            { headers: { Authorization: `Bearer ${token}` } }
          );
          alert("Permission updated successfully!");
        } else {
          await axios.post(
            "/api/permissions",
            { name: this.permissionName },
            { headers: { Authorization: `Bearer ${token}` } }
          );
          alert("Permission created successfully!");
        }
        this.closeModal();
        await this.fetchPermissions();
      } catch (err) {
        console.error("Error saving permission:", err);
        if (err.response && err.response.status === 422) {
          this.errors = Object.values(err.response.data.errors).flat();
        } else if (err.response && err.response.status === 401) {
          alert("Session expired. Please log in again.");
          window.location.href = "/login";
        } else {
          alert("Failed to save permission");
        }
      }
    },

    editPermission(perm) {
      this.isEditing = true;
      this.permissionName = perm.name;
      this.editingPermissionId = perm.id;
      this.errors = [];
      this.showModal = true;
    },

    async deletePermission(id) {
      if (!confirm("Are you sure you want to delete this permission?")) return;
      try {
        const token = this.getAuthToken();
        await axios.delete(`/api/permissions/${id}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        alert("Permission deleted successfully!");
        await this.fetchPermissions();
      } catch (err) {
        console.error("Error deleting permission:", err);
        alert("Failed to delete permission.");
      }
    },
  },
};
</script>

<style scoped>
.page-container {
  padding: 20px;
}
.permissions-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
.permissions-table th,
.permissions-table td {
  padding: 10px 15px;
  border: 1px solid #ddd;
  text-align: left;
}
.btn-create {
  background: #007bff;
  color: white;
  padding: 8px 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 10px;
}
.btn-edit {
  background: #ffc107;
  color: white;
  padding: 6px 12px;
  margin-right: 8px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.btn-delete {
  background: #dc3545;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.input {
  width: 100%;
  padding: 6px;
  margin: 8px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
}
.modal {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex; justify-content: center; align-items: center;
}
.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  width: 400px;
}
.actions {
  margin-top: 15px;
  display: flex;
  justify-content: flex-end;
}
.btn {
  background: #28a745;
  color: white;
  padding: 6px 12px;
  margin-right: 8px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.btn-cancel {
  background: #6c757d;
  color: white;
  padding: 6px 12px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.field-error {
  color: #dc2626;
  font-size: 0.85rem;
  margin-top: 4px;
}
</style>
