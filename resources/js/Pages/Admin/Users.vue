<template>
  <div>
    <button @click="openModal" class="btn-add">Add Admin</button>

    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <h2>Add New Admin</h2>
        <form @submit.prevent="submitForm">
          <div>
            <label>Name</label>
            <input v-model="form.name" required />
          </div>
          <div>
            <label>Email</label>
            <input type="email" v-model="form.email" required />
          </div>
          <div>
            <label>Password</label>
            <input type="password" v-model="form.password" required />
          </div>
          <div>
            <label>Role</label>
            <select v-model="form.role" required>
              <option value="admin">Admin</option>
              <option value="super admin">Super Admin</option>
            </select>
          </div>
          <button type="submit">Create Admin</button>
          <button type="button" @click="closeModal">Cancel</button>
        </form>
      </div>
    </div>

    <!-- Admin List -->
    <div class="admin-list">
      <h2>Admin Users</h2>
      <ul>
        <li v-for="admin in admins" :key="admin.id">
          {{ admin.name }} - {{ admin.email }}
          <span class="role">{{ admin.roles?.[0]?.name || 'No role' }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      showModal: false,
      admins: [],
      form: {
        name: "",
        email: "",
        password: "",
        role: "admin",
      },
    };
  },
  methods: {
    openModal() {
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },

    async fetchAdmins() {
      const token = localStorage.getItem("auth_token");
      if (!token) {
        alert("You are not logged in!");
        window.location.href = "/login";
        return;
      }
      try {
        const res = await axios.get("/api/admin/users", {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.admins = res.data;
      } catch (err) {
        if (err.response?.status === 401) {
          alert("Session expired. Please login again.");
          localStorage.removeItem("auth_token");
          window.location.href = "/login";
        } else {
          console.error(err);
        }
      }
    },

    async submitForm() {
      const token = localStorage.getItem("auth_token");
      if (!token) {
        alert("You are not logged in!");
        window.location.href = "/login";
        return;
      }

      try {
        const res = await axios.post("/api/admin/users", this.form, {
          headers: { Authorization: `Bearer ${token}` },
        });
        alert(res.data.message);
        this.closeModal();
        this.fetchAdmins();
        this.form = { name: "", email: "", password: "", role: "admin" };
      } catch (err) {
        if (err.response?.status === 401) {
          alert("Session expired. Please login again.");
          localStorage.removeItem("auth_token");
          window.location.href = "/login";
        } else {
          alert(err.response?.data?.message || "Failed to create admin");
        }
      }
    },
  },
  mounted() {
    this.fetchAdmins();
  },
};
</script>


<style scoped>
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

.modal-content {
  background: white;
  padding: 2rem;
  border-radius: 12px;
  width: 400px;
  max-width: 90%;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.btn-add {
  padding: 0.6rem 1.2rem;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  margin-bottom: 1rem;
  transition: background 0.3s;
}
.btn-add:hover {
  background: #0056b3;
}

.modal-content input,
.modal-content select {
  width: 100%;
  padding: 0.5rem;
  margin-top: 0.2rem;
  margin-bottom: 1rem;
  border: 1px solid #ccc;
  border-radius: 6px;
}

.modal-content label {
  font-weight: 500;
}
.modal-content button[type="submit"] {
  padding: 0.5rem 1rem;
  background: #28a745;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-right: 0.5rem;
  transition: background 0.3s;
}
.modal-content button[type="submit"]:hover {
  background: #218838;
}

.modal-content button[type="button"] {
  padding: 0.5rem 1rem;
  background: #dc3545;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}
.modal-content button[type="button"]:hover {
  background: #c82333;
}


ul {
  list-style: none;
  padding: 0;
  margin-top: 1rem;
}

li {
  background: #f8f9fa;
  padding: 0.8rem 1rem;
  margin-bottom: 0.5rem;
  border-radius: 8px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
   font-size: 0.9rem;
}

li span.role {
  font-weight: 600;
  background: #007bff;
  color: white;
  padding: 0.2rem 0.5rem;
  border-radius: 4px;
  font-size: 0.85rem;
}
</style>
