<template>
  <div class="profile-page">
    <div class="profile-container">
      <div class="profile-left">
        <img :src="previewPic || admin?.profile_pic_url || profileImage" alt="Profile Picture" class="profile-pic" />
        <h2>{{ admin?.name }}</h2>
        <p>{{ admin?.email }}</p>
      </div>

      <div class="profile-right">
        <h3>Edit Admin Profile</h3>
        <form @submit.prevent="updateProfile">
          <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" v-model="form.name" required />
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" v-model="form.email" required />
          </div>

          <div class="form-group">
            <label for="profile_pic">Profile Picture</label>
            <input type="file" id="profile_pic" @change="previewImage" accept="image/*" />
          </div>

          <div v-if="errors.length" class="error-messages">
            <p v-for="(err, index) in errors" :key="index" class="field-error">{{ err }}</p>
          </div>

          <button type="submit" class="btn save-btn">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import profileImage from "@/assets/profile.png";
import axios from "axios";
import { useToast } from "vue-toastification"; 
export default {
  data() {
    return {
      admin: null,
      form: { name: "", email: "", profile_pic: null },
      previewPic: null,
      errors: [],
      profileImage,
    };
  },
  methods: {
    previewImage(event) {
      const file = event.target.files[0];
      if (file) {
        this.form.profile_pic = file;
        this.previewPic = URL.createObjectURL(file);
      }
    },

    async fetchProfile() {
      try {
        const token = localStorage.getItem("auth_token");
        const res = await axios.get("/api/admin/profile", {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.admin = res.data.admin;
        this.form.name = this.admin.name;
        this.form.email = this.admin.email;
      } catch (error) {
        console.error(error);
        alert("Failed to load admin profile");
      }
    },

    async updateProfile() {
      this.errors = [];
      const toast = useToast();
      try {
        const formData = new FormData();
        formData.append("_method", "PUT");
        formData.append("name", this.form.name);
        formData.append("email", this.form.email);
        if (this.form.profile_pic) {
          formData.append("profile_pic", this.form.profile_pic);
        }

        const token = localStorage.getItem("auth_token");
        const res = await axios.post("/api/admin/profile", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
            Authorization: `Bearer ${token}`,
          },
        });

        this.admin = res.data.admin;
        this.previewPic = null;

        toast.success(res.data.message || "Admin Profile Updated Successfully!");
      } catch (error) {
        if (error.response && error.response.status === 422) {
          this.errors = Object.values(error.response.data.errors).flat();
        } else {
          console.error(error);
          toast.error("Failed to update admin profile");
        }
      }
    },
  },
  created() {
    this.fetchProfile();
  },
};
</script>


<style scoped>
.profile-page {
  width: 100%;
  padding: 40px 50px;
  background: #f4f6f8;
  min-height: 100vh;
  box-sizing: border-box;
  font-family: 'Inter', sans-serif;
}

.profile-container {
  display: flex;
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  gap: 40px;
  flex-wrap: wrap;
}

.profile-left {
  flex: 1 1 300px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.profile-left .profile-pic {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  border: 3px solid #4f46e5;
  object-fit: cover;
  margin-bottom: 16px;
  transition: transform 0.3s;
}

.profile-left .profile-pic:hover {
  transform: scale(1.05);
}

.profile-left h2 {
  font-size: 28px;
  color: #1f2937;
  margin: 6px 0;
}

.profile-left p {
  font-size: 16px;
  color: #6b7280;
  margin-bottom: 20px;
}

.profile-right {
  flex: 2 1 500px;
}

.profile-right h3 {
  font-size: 24px;
  margin-bottom: 20px;
  color: #1f2937;
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 18px;
}

.form-group label {
  margin-bottom: 6px;
  font-weight: 500;
  font-size: 14px;
  color: #374151;
}

input[type="text"],
input[type="email"],
input[type="file"] {
  width: 100%;
  padding: 10px 12px;
  border-radius: 6px;
  border: 1px solid #d1d5db;
  font-size: 14px;
  outline: none;
  transition: all 0.2s ease;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="file"]:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
}

.btn.save-btn {
  padding: 12px 20px;
  border-radius: 8px;
  background-color: #4f46e5;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  border: none;
  width: 100%;
  transition: all 0.3s ease;
}

.btn.save-btn:hover {
  background-color: #4338ca;
  box-shadow: 0 4px 12px rgba(79,70,229,0.25);
}

.field-error {
  color: #dc2626;
  font-size: 0.85rem;
  margin-top: 4px;
}

@media (max-width: 480px) {
  .profile-page {
    padding: 20px 15px;
  }

  .profile-left .profile-pic {
    width: 100px;
    height: 100px;
  }

  .profile-left h2 {
    font-size: 20px;
  }

  .profile-left p {
    font-size: 14px;
  }

  .profile-right h3 {
    font-size: 18px;
    margin-bottom: 15px;
  }

  input[type="text"],
  input[type="email"],
  input[type="file"] {
    font-size: 13px;
    padding: 8px 10px;
  }

  .btn.save-btn {
    padding: 10px 16px;
  }
}

</style>
