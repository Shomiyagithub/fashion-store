<template>
  <div class="admin-layout">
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
             <li class="submenu">
  <a href="javascript:void(0)" @click="toggleProductsMenu">
    <span class="icon"></span>
    <span class="text">Products</span>
  </a>
  <ul v-if="productsMenuOpen" class="submenu-list">
    <li>
      <router-link to="/admin/dresses">Dresses</router-link>
    </li>
    <li>
      <router-link to="/admin/accessories">Accessories</router-link>
    </li>
    <li>
      <router-link to="/admin/bags">Bags</router-link>
    </li>
    <li>
      <router-link to="/admin/shoes">Shoes</router-link>
    </li>
  </ul>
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
         <li class="submenu">
  <a href="javascript:void(0)" @click="toggleRolesMenu">
    <span class="icon"></span>
    <span class="text">Roles and Permissions</span>
  </a>
  <ul v-if="rolesMenuOpen" class="submenu-list">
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

    <div class="content">
      <header class="navbar">
        <button class="hamburger" @click="sidebarOpen = true">☰</button>
        <h3>Admin Dashboard</h3>
        <div class="navbar-right">
          <select v-model="$i18n.locale" class="language-select">
            <option value="en">English</option>
            <option value="nl">Dutch</option>
          </select>

          <div class="profile-dropdown" ref="profileRef">
            <img :src="admin.avatar || profileImage" alt="avatar" class="avatar" @click="toggleProfileMenu" />
            <div v-if="showProfileMenu" class="dropdown-menu show">
              <p>{{ admin.name }}</p>
              <router-link to="/admin/userprofile" @click="closeProfileMenu">Profile</router-link>
              <button @click="logout">Logout</button>
            </div>
          </div>
        </div>
      </header>


      <main class="page-content">
        <div v-if="$route.path === '/admin'" class="dashboard-cards">
          <div class="card dresses-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Dresses</h3>
            </div>
            <p class="count">{{ totalDresses }}</p>
          </div>
          <div class="card orders-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Orders</h3>
            </div>
            <p class="count">{{ totalOrders }}</p>
          </div>
          <div class="card customers-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Customers</h3>
            </div>
            <p class="count">{{ totalCustomers }}</p>
          </div>
        </div>

        <router-view
          :totalDresses="totalDresses"
          :totalCustomers="totalCustomers"
          @dressChange="updateDressesCount"
          @customersChange="updateCustomersCount"
        />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import axios from 'axios'
import router from '@/router/router.js'
import profileImage from "@/assets/profile.png"

const totalDresses = ref(0)
const totalOrders = ref(0)
const totalCustomers = ref(0)

const admin = ref({ name: '', avatar: '' })
const showProfileMenu = ref(false)
const profileRef = ref(null)
const sidebarOpen = ref(false)
const rolesMenuOpen = ref(false)
const productsMenuOpen = ref(false)

const toggleProductsMenu = () => productsMenuOpen.value = !productsMenuOpen.value
const toggleRolesMenu = () => rolesMenuOpen.value = !rolesMenuOpen.value
const toggleProfileMenu = () => showProfileMenu.value = !showProfileMenu.value
const closeProfileMenu = () => showProfileMenu.value = false

const handleClickOutside = (event) => {
  if (profileRef.value && !profileRef.value.contains(event.target)) closeProfileMenu()
}

const token = localStorage.getItem('auth_token')

const fetchTotals = async () => {
  try {
    const dressesRes = await axios.get('/api/dresses', { headers: { Authorization: `Bearer ${token}` } })
    totalDresses.value = dressesRes.data.length

    const customersRes = await axios.get('/api/admin/customers', { headers: { Authorization: `Bearer ${token}` } })
    totalCustomers.value = customersRes.data.length
  } catch (err) { console.error(err) }
}

const updateDressesCount = () => fetchTotals()
const updateCustomersCount = () => fetchTotals()

const fetchAdminProfile = async () => {
  if (!token) return router.push('/login')
  try {
    const res = await axios.get('/api/admin/profile', { headers: { Authorization: `Bearer ${token}` } })
    admin.value = res.data.admin || res.data
  } catch (err) { console.error(err); router.push('/admin') }
}

const logout = () => {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('user')
  localStorage.removeItem('roles')
  router.push('/login')
}

onMounted(() => {
  fetchTotals()
  fetchAdminProfile()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => document.removeEventListener('click', handleClickOutside))
</script>


<style scoped>

.admin-layout {
display: flex;
min-height: 100vh;
flex-direction: row;
}

.admin-layout.dark {
background: #1f2937;
color: white;
}

.sidebar {
width: 220px;
background: #1f2937;
color: white;
padding: 20px;
position: fixed;
top: 0;
left: 0;
height: 100vh;
overflow-y: auto;
transition: transform 0.3s ease;
z-index: 1000;
}

.sidebar-header {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 30px;
}

.logo {
font-size: 24px;
font-weight: bold;
}
.close-btn {
display: none;
font-size: 26px;
background: none;
border: none;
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
gap: 10px;
padding: 10px 12px;
color: white;
text-decoration: none;
border-radius: 6px;
transition: background 0.2s;
}

.menu li a.router-link-active {
background: #374151;
font-weight: bold;
}

.content {
margin-left: 220px;
flex: 1;
display: flex;
flex-direction: column;
}

.navbar {
height: 80px;
background: #fff;
padding: 0 20px;
display: flex;
align-items: center;
box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.navbar-right {
margin-left: auto;
display: flex;
align-items: center;
gap: 15px;
}

.hamburger {
display: none;
font-size: 24px;
background: none;
border: none;
cursor: pointer;
margin-right: 10px;
}
.language-select {
padding: 5px 8px;
border-radius: 6px;
border: 1px solid #ccc;
background: #fff;
cursor: pointer;
}

.profile-dropdown {
position: relative;
}
.avatar {
width: 42px;
height: 42px;
border-radius: 50%;
cursor: pointer;
border: 2px solid #1f2937;
object-fit: cover;
transition: 0.2s;
}

.avatar:hover {
transform: scale(1.05);
}

.dropdown-menu {
position: absolute;
right: 0; top: 52px;
background: #fff;
border-radius: 12px;
min-width: 180px;
padding: 12px 10px;
box-shadow: 0 8px 20px rgba(0,0,0,0.2);
display: flex;
flex-direction: column;
gap: 8px;
z-index: 2000;
}

.dropdown-menu p {
margin: 0;
font-weight: 600;
color: #1f2937;
font-size: 14px;
text-align: center;
}

.dropdown-menu a, .dropdown-menu button {
padding: 6px 10px;
border-radius: 6px;

}
.dropdown-menu a:hover {
background: #f0f0f0;
}
.dropdown-menu button {
background: #ef4444;
color: white;
border: none;
}
.dropdown-menu button:hover {
background: #dc2626;
}
.submenu-list {
  list-style: none;
  padding-left: 20px; 
  margin: 5px 0;
}
.submenu-list li {
  margin: 6px 0;
}
.submenu-list li a {
  color: #d1d5db;
  font-size: 14px;
  text-decoration: none;
}
.submenu-list li a.router-link-active {
  color: white;
  font-weight: bold;
}


.page-content {
padding: 30px 20px;
flex: 1;
overflow-y: auto;
}
.dashboard-cards {
  display: flex;
  gap: 20px;
  margin-bottom: 20px;
}
.card {
  background: #f4f6f8;
  padding: 20px;
  border-radius: 10px;
  flex: 1;
  text-align: center;
}
.count {
  font-size: 28px;
  font-weight: bold;
  margin-top: 10px;
}
.card:hover {
transform: translateY(-5px);
box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.card-header {
display: flex;
justify-content: center;
align-items: center;
gap: 10px;
margin-bottom: 10px;
}
.card .icon {
font-size: 28px;
 }


.submenu  a, .dropdown-toggle {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 10px;
  cursor: pointer;
  padding: 10px 12px;
  color: white;
  border-radius: 6px;
  position: relative;
}

.submenu  a .text, .dropdown-toggle .text {
  flex: 1;
  min-width: 120px;
}

.submenu  a .arrow, .dropdown-toggle .arrow {
  position: absolute;
  right: 12px;
  font-size: 12px;
  transition: transform 0.3s;
}

@media (max-width: 1024px) {
  .sidebar {
transform: translateX(-100%);
}
  .sidebar.open {
transform: translateX(0);
}
  .content {
margin-left: 0;
}
  .hamburger {
display: inline-block;
}
  .close-btn {
display: inline-block;
}
}
@media (max-width: 768px) {
  .dashboard-cards {
flex-direction: column;
}
  .navbar {
justify-content: space-between;
}
}
</style>
