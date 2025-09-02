<template>
  <aside :class="['sidebar', { open: sidebarOpen }]">
    <div class="sidebar-header">
      <h2 class="logo">Fashion</h2>
      <button class="close-btn" @click="sidebarOpen = false">×</button>
    </div>

    <ul class="menu">
  <li>
    <router-link to="/admin" exact>
      <span class="icon"></span>
      <span class="text">Dashboard</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/dresses">
      <span class="icon"></span>
      <span class="text">Dresses</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/accessories">
      <span class="icon"></span>
      <span class="text">Accessories</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/bags">
      <span class="icon"></span>
      <span class="text">Bags</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/shoes">
      <span class="icon"></span>
      <span class="text">Shoes</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/orders">
      <span class="icon"></span>
      <span class="text">Orders</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/userprofile">
      <span class="icon"></span>
      <span class="text">User Profile</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/customers">
      <span class="icon"></span>
      <span class="text">Customers</span>
    </router-link>
  </li>
  <li>
    <router-link to="/admin/review">
      <span class="icon"></span>
      <span class="text">Review</span>
    </router-link>
  </li>

  <li class="dropdown" :class="{ open: rolesDropdown }">
    <div class="dropdown-toggle" @click="rolesDropdown = !rolesDropdown">
      <span class="icon"></span>
      <span class="text">Roles & Permissions</span>
      <span class="arrow">{{ rolesDropdown }}</span>
    </div>
    <ul v-if="rolesDropdown" class="submenu">
      <li>
        <router-link to="/admin/roles">Roles</router-link>
      </li>
      <li>
        <router-link to="/admin/permissions">Permissions</router-link>
      </li>
    </ul>
  </li>
</ul>

  </aside>
</template>

<script setup>
import { ref } from 'vue'

const sidebarOpen = ref(false)
const rolesDropdown = ref(false)
</script>


<style scoped>
.sidebar {
  width: 240px;
  background: #111827;
  color: #fff;
  height: 100vh;
  padding: 20px;
  position: fixed;
  top: 0;
  left: 0;
  overflow-y: auto;
  transition: transform 0.3s ease;
}

.sidebar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.logo {
  font-size: 22px;
  font-weight: bold;
}

.close-btn {
  display: none;
  background: none;
  border: none;
  font-size: 24px;
  color: white;
  cursor: pointer;
}


.menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.menu li {
  margin-bottom: 18px;
}

.menu li a {
  display: flex;
  align-items: center;
  color: #fff;
  text-decoration: none;
  padding: 10px 12px;
  border-radius: 6px;
  transition: background 0.2s ease;
}

.menu li a .icon {
  margin-right: 10px;
  font-size: 18px;
}

.menu li a.router-link-active {
  background: #374151;
  font-weight: bold;
}

.dropdown-toggle {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 12px;
  color: white;
  cursor: pointer;
  border-radius: 6px;
  transition: background 0.2s;
}

.dropdown-toggle:hover {
  background: #374151;
}

.submenu {
  list-style: none;
  padding-left: 20px;
  margin: 5px 0;
}

.submenu li {
  margin: 5px 0;
}

.submenu li a {
  display: block;
  padding: 6px 10px;
  color: #ddd;
  text-decoration: none;
  border-radius: 6px;
}

.submenu li a.router-link-active {
  background: #374151;
  font-weight: bold;
}



@media (max-width: 1024px) {
  .sidebar {
    transform: translateX(-100%);
    z-index: 1000;
  }

  .sidebar.open {
    transform: translateX(0);
  }

  .close-btn {
    display: inline-block;
  }
}

@media (max-width: 768px) {
  .menu li a .text {
    display: none;
  }
  .sidebar {
    width: 60px;
    padding: 10px;
  }
}
</style>
