<template>
  <aside :class="['sidebar', { open: sidebarOpen }]">
  <div class="sidebar-header">
        <h2 class="logo">Fashion</h2>
        <button class="close-btn" @click="sidebarOpen = false">×</button>
      </div>


    <ul class="menu">
      <li>
        <router-link to="/admin" exact>
          <i class="bi bi-speedometer2 icon"></i>
          <span class="text">Dashboard</span>
        </router-link>
      </li>

      <li class="submenu">
        <a href="#" @click.prevent="toggleProductsMenu">
          <i class="bi bi-bag icon"></i>
          <span class="text">Products</span>
          <i class="bi" :class="productsMenuOpen ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
        </a>
        <ul v-if="productsMenuOpen" class="submenu-list">
          <li><router-link to="/admin/dresses">Dresses</router-link></li>
          <li><router-link to="/admin/accessories">Accessories</router-link></li>
          <li><router-link to="/admin/bags">Bags</router-link></li>
          <li><router-link to="/admin/shoes">Shoes</router-link></li>
        </ul>
      </li>

      <li>
        <router-link to="/admin/orders">
          <i class="bi bi-cart-check icon"></i>
          <span class="text">Orders</span>
        </router-link>
      </li>

      <li>
        <router-link to="/admin/userprofile">
          <i class="bi bi-person icon"></i>
          <span class="text">User Profile</span>
        </router-link>
      </li>

      <li>
        <router-link to="/admin/customers">
          <i class="bi bi-people icon"></i>
          <span class="text">Customers</span>
        </router-link>
      </li>

       <li>
        <router-link to="/admin/users">
          <i class="bi bi-people icon"></i>
          <span class="text">Users</span>
        </router-link>
      </li>


      <li>
        <router-link to="/admin/review">
          <i class="bi bi-chat-left-text icon"></i>
          <span class="text">Review</span>
        </router-link>
      </li>


      <li class="submenu">
        <a href="#" @click.prevent="toggleRolesMenu">
          <i class="bi bi-shield-lock icon"></i>
          <span class="text">Roles & Permissions</span>
          <i class="bi" :class="rolesMenuOpen ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
        </a>
        <ul v-if="rolesMenuOpen" class="submenu-list">
          <li><router-link to="/admin/roles">Roles</router-link></li>
          <li><router-link to="/admin/permissions">Permissions</router-link></li>
        </ul>
      </li>
    </ul>
  </aside>
</template>

<script setup>
import { ref } from 'vue';

const sidebarOpen = ref(false);
const productsMenuOpen = ref(false);
const rolesMenuOpen = ref(false);

const toggleProductsMenu = () => (productsMenuOpen.value = !productsMenuOpen.value);
const toggleRolesMenu = () => (rolesMenuOpen.value = !rolesMenuOpen.value);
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

.menu li a.router-link-active {
  background: #374151;
  font-weight: bold;
}

.menu li .icon {
  font-size: 18px;
  margin-right: 10px;
}

.submenu-list {
  list-style: none;
  padding-left: 20px;
  margin: 5px 0;
}

.submenu-list li {
  margin: 5px 0;
}

.submenu-list li a {
  color: #d1d5db;
}

.submenu-list li a.router-link-active {
  color: white;
  font-weight: bold;
}

.submenu a {
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
}

.submenu a:hover {
  background: #374151;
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
