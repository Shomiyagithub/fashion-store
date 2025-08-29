<template>
  <div class="profile-page">
    <div class="profile-header">
      <img :src="previewPic || user?.profile_pic_url || profileImage" alt="Profile Picture" class="profile-pic" />
      <h2>{{ user?.name }}</h2>
      <p>{{ user?.email }}</p>
    </div>

    <div class="profile-edit">
      <h3>Edit Profile</h3>
      <form @submit.prevent="updateProfile" enctype="multipart/form-data">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" v-model="form.name" required />
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" v-model="form.email" required />
        </div>

        <div class="form-group">
          <label for="contact_no">Contact</label>
          <input type="text" id="contact_no" v-model="form.contact_no" />
        </div>

        <div class="form-group">
          <label for="address">Address</label>
          <input type="text" id="address" v-model="form.address" />
        </div>

        <div class="form-group">
          <label for="profile_pic">Profile Picture</label>
          <input type="file" id="profile_pic" @change="previewImage" accept="image/*" />
        </div>

        <div class="form-group">
          <label for="language">Language</label>
          <select id="language" v-model="form.language">
            <option value="en">English</option>
            <option value="de">Deutsch</option>
          </select>
        </div>

        <div v-if="errors.length" class="error-messages">
          <p v-for="(err, index) in errors" :key="index" class="field-error">{{ err }}</p>
        </div>

        <button type="submit" class="btn save-btn">Save Changes</button>
      </form>
    </div>
  </div>
</template>

<script>
import profileImage from "@/assets/profile.png";
import axios from "axios";

export default {
  data() {
    return {
      user: null,
      form: {
        name: "",
        email: "",
        contact_no: "",
        address: "",
        profile_pic: null,
        language: "en",
      },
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
        const res = await axios.get("/api/profile", {
          headers: { Authorization: `Bearer ${token}` },
        });

        this.user = res.data.user;


        this.form.name = this.user.name;
        this.form.email = this.user.email;
        this.form.contact_no = this.user.customer?.contact_no || "";
        this.form.address = this.user.customer?.address || "";
        this.form.language = this.user.customer?.language || "en";
      } catch (error) {
        console.error("Error fetching profile:", error);
      }
    },

    async updateProfile() {
      this.errors = [];
      try {
        const formData = new FormData();
        formData.append("_method", "PUT");
        formData.append("name", this.form.name);
        formData.append("email", this.form.email);
        formData.append("contact_no", this.form.contact_no);
        formData.append("address", this.form.address);
        formData.append("language", this.form.language);
        if (this.form.profile_pic) {
          formData.append("profile_pic", this.form.profile_pic);
        }

        const token = localStorage.getItem("auth_token");
        const res = await axios.post("/api/profile", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
            Authorization: `Bearer ${token}`,
          },
        });

        this.user = res.data.user;
        this.previewPic = null;
        alert(res.data.message || "Profile updated successfully!");
      } catch (error) {
        if (error.response?.status === 422) {
          this.errors = Object.values(error.response.data.errors).flat();
        } else {
          console.error("Update error:", error);
          alert("Failed to update profile");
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
  max-width: 1000px;
  margin: 120px auto 40px;
  padding: 20px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(48, 0, 0, 0.08);
}
.profile-header {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 24px;
}
.profile-header .profile-pic {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 12px;
}
.profile-edit h3 {
  font-size: 24px;
  margin-bottom: 12px;
  text-align: center;
}
.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 16px;
}
.form-group label {
  margin-bottom: 6px;
  font-weight: 400;
  font-size: 16px;
}
input,
select {
  padding: 8px 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
}
.btn {
  padding: 8px 16px;
  border-radius: 6px;
  background-color: #111;
  color: #fff;
  font-weight: 500;
  cursor: pointer;
  border: none;
}
.btn:hover {
  background-color: #575454;
}
.save-btn {
  width: 100%;
}
.field-error {
  color: #b71c1c;
  font-size: 0.9rem;
  margin-top: 5px;
}
</style>
