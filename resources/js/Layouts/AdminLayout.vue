<template>
  <div class="admin-layout">
    <aside ref="sidebarRef" :class="['sidebar', { open: sidebarOpen }]">
      <div class="sidebar-header">
        <h2 class="logo">Fashion</h2>
        <button class="close-btn" @click="sidebarOpen = false">
          <i class="bi bi-x"></i>
        </button>
      </div>

      <ul class="menu">

  <li>
    <router-link
      to="/admin"
      exact-active-class="active-link"
    >
      <i class="bi bi-speedometer2 icon"></i>
      <span class="text">Dashboard</span>
    </router-link>
  </li>

  <li class="submenu">
    <a href="javascript:void(0)" @click="toggleProductsMenu">
      <i class="bi bi-grid"></i>
      <span class="text">Products</span>
      <i class="bi bi-chevron-right arrow" :class="{ rotate: productsMenuOpen }"></i>
    </a>
    <ul v-if="productsMenuOpen" class="submenu-list">
      <li>
        <router-link to="/admin/dresses" exact-active-class="active-link">Dresses</router-link>
      </li>
      <li>
        <router-link to="/admin/accessories" exact-active-class="active-link">Accessories</router-link>
      </li>
      <li>
        <router-link to="/admin/bags" exact-active-class="active-link">Bags</router-link>
      </li>
      <li>
        <router-link to="/admin/shoes" exact-active-class="active-link">Shoes</router-link>
      </li>
    </ul>
  </li>

  <li>
    <router-link to="/admin/orders" exact-active-class="active-link">
      <i class="bi bi-table"></i>
      <span class="text">Orders</span>
    </router-link>
  </li>

  <li>
    <router-link to="/admin/customers" exact-active-class="active-link">
      <i class="bi bi-people-fill"></i>
      <span class="text">Customers</span>
    </router-link>
  </li>

  <li>
    <router-link to="/admin/users" exact-active-class="active-link">
      <i class="bi bi-people-fill"></i>
      <span class="text">Users</span>
    </router-link>
  </li>

  <li>
    <router-link to="/admin/reviews" exact-active-class="active-link">
      <i class="bi bi-file-text"></i>
      <span class="text">Review</span>
    </router-link>
  </li>

  <li>
    <router-link to="/admin/newsletter" exact-active-class="active-link">
      <i class="bi bi-envelope"></i>
      <span class="text">Newsletter Subscribers</span>
    </router-link>
  </li>

  <li class="submenu">
    <a href="javascript:void(0)" @click="toggleRolesMenu">
      <i class="bi bi-person-lock"></i>
      <span class="text">Roles & Permissions</span>
      <i class="bi bi-chevron-right arrow" :class="{ rotate: rolesMenuOpen }"></i>
    </a>
    <ul v-if="rolesMenuOpen" class="submenu-list">
      <li>
        <router-link to="/admin/roles" exact-active-class="active-link">Roles</router-link>
      </li>
      <li>
        <router-link to="/admin/permissions" exact-active-class="active-link">Permissions</router-link>
      </li>
    </ul>
  </li>

  <li>
    <router-link to="/admin/userprofile" exact-active-class="active-link">
      <i class="bi bi-person-circle"></i>
      <span class="text">User Profile</span>
    </router-link>
  </li>

</ul>

    </aside>

    <div
      v-if="sidebarOpen"
      class="sidebar-overlay"
      @click="sidebarOpen = false">
    </div>

    <div class="content">
      <header class="navbar">
        <button class="hamburger" @click="sidebarOpen = true">
          <i class="bi bi-list"></i>
        </button>
        <h3>Admin Dashboard</h3>

        <div class="navbar-right">
          <select v-model="$i18n.locale" class="language-select">
            <option value="en">English</option>
            <option value="nl">Dutch</option>
          </select>

          <div class="notification-dropdown" ref="notifRef">
            <div class="bell" @click="toggleNotifications">
              <i class="bi bi-bell"></i>
              <span v-if="unreadCount > 0" class="badge">{{
                unreadCount
              }}</span>
            </div>

<div v-if="showNotifications" class="notif-menu">
  <div class="notif-header">
    <h4>Notifications</h4>
    <button @click="clearAllNotifications">Clear All</button>
  </div>

  <p v-if="notifications.length === 0" class="empty-msg">No notifications</p>
  <ul v-else>
    <li
      v-for="notif in notifications"
      :key="notif.id"
      @click="markAndRedirect(notif)"
      :class="{ unread: !notif.read_at }"
    >
      <span>A new order has been placed by {{ notif.data.name }}</span>
      <small>Total: {{ notif.data.total }} - #{{ notif.data.order_id }}</small>
    </li>
  </ul>
</div>
</div>

          <div class="profile-dropdown" ref="profileRef">
            <img
              :src="admin.avatar || profileImage"
              alt="avatar"
              class="avatar"
              @click="toggleProfileMenu"
            />
            <div v-if="showProfileMenu" class="dropdown-menu show">
              <p>{{ admin.name }}</p>
              <router-link to="/admin/userprofile" @click="closeProfileMenu"
                >Profile</router-link
              >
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
          <div class="card accessories-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Accessories</h3>
            </div>
            <p class="count">{{ totalAccessories }}</p>
          </div>
          <div class="card shoes-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Shoes</h3>
            </div>
            <p class="count">{{ totalShoes }}</p>
          </div>
          <div class="card bags-card">
            <div class="card-header">
              <span class="icon"></span>
              <h3>Total Bags</h3>
            </div>
            <p class="count">{{ totalBags }}</p>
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
import { ref, onMounted, onBeforeUnmount, watch } from "vue";
import axios from "axios";
import profileImage from "@/assets/profile.png";
import { useRouter } from "vue-router";
import echo from "@/echo";

const routerInstance = useRouter();

const totalDresses = ref(0);
const totalAccessories = ref(0);
const totalShoes = ref(0);
const totalBags = ref(0);
const totalOrders = ref(0);
const totalCustomers = ref(0);

// Notifications
const notifications = ref([]);
const unreadCount = ref(0);
const showNotifications = ref(false);

const admin = ref({ name: "", avatar: "", id: null });
const showProfileMenu = ref(false);

const profileRef = ref(null);
const notifRef = ref(null);
const sidebarOpen = ref(false);
const rolesMenuOpen = ref(false);
const productsMenuOpen = ref(false);

const toggleProductsMenu = () => (productsMenuOpen.value = !productsMenuOpen.value);
const toggleRolesMenu = () => (rolesMenuOpen.value = !rolesMenuOpen.value);
const toggleProfileMenu = () => (showProfileMenu.value = !showProfileMenu.value);
const closeProfileMenu = () => (showProfileMenu.value = false);
const toggleNotifications = () => (showNotifications.value = !showNotifications.value);

const clearAllNotifications = async () => {
  try {
    await axios.delete("http://127.0.0.1:8000/api/admin/notifications/clear", {
      headers: { Authorization: `Bearer ${token}` },
    });
    notifications.value = [];
    unreadCount.value = 0;
  } catch (err) {
    console.error("Error clearing notifications:", err);
  }
};

const handleClickOutside = (event) => {
  if (profileRef.value && !profileRef.value.contains(event.target)) closeProfileMenu();
  if (notifRef.value && !notifRef.value.contains(event.target)) showNotifications.value = false;
};
document.addEventListener("click", handleClickOutside);

const token = localStorage.getItem("auth_token");

const fetchNotifications = async () => {
  try {
    const res = await axios.get("http://127.0.0.1:8000/api/admin/notifications", {
      headers: { Authorization: `Bearer ${token}` },
    });
    notifications.value = res.data.notifications || [];
    unreadCount.value = notifications.value.filter((n) => !n.read_at).length;
  } catch (err) {
    console.error("Error fetching notifications:", err);
  }
};

const markAsRead = async (id) => {
  try {
    await axios.put(
      `http://127.0.0.1:8000/api/admin/notifications/${id}/read`,
      {},
      { headers: { Authorization: `Bearer ${token}` } }
    );
    fetchNotifications();
  } catch (err) {
    console.error("Error marking as read:", err);
  }
};

const markAndRedirect = async (notif) => {
  await markAsRead(notif.id);
  showNotifications.value = false;

  if (routerInstance.currentRoute.value.path !== "/admin/orders") {
    await routerInstance.push("/admin/orders");
  }

  setTimeout(() => {
    window.dispatchEvent(
      new CustomEvent("show-order-details", { detail: { orderId: notif.data.order_id } })
    );
  }, 100);
};

const fetchTotals = async () => {
  try {
    const headers = { Authorization: `Bearer ${token}` };
    const [dressesRes, accessoriesRes, bagsRes, shoesRes, customersRes, ordersRes] = await Promise.all([
      axios.get("http://127.0.0.1:8000/api/admin/dresses", { headers }),
      axios.get("http://127.0.0.1:8000/api/admin/accessories", { headers }),
      axios.get("http://127.0.0.1:8000/api/admin/bags", { headers }),
      axios.get("http://127.0.0.1:8000/api/admin/shoes", { headers }),
      axios.get("http://127.0.0.1:8000/api/admin/customers", { headers }),
      axios.get("http://127.0.0.1:8000/api/admin/orders", { headers }),
    ]);

    totalDresses.value = dressesRes.data.length;
    totalAccessories.value = accessoriesRes.data.length;
    totalBags.value = bagsRes.data.length;
    totalShoes.value = shoesRes.data.length;
    totalCustomers.value = customersRes.data.length;
    totalOrders.value = ordersRes.data.length;
  } catch (err) {
    console.error(err);
  }
};

const updateDressesCount = () => fetchTotals();
const updateCustomersCount = () => fetchTotals();

const fetchAdminProfile = async () => {
  if (!token) return routerInstance.push("/login");
  try {
    const res = await axios.get("http://127.0.0.1:8000/api/admin/profile", {
      headers: { Authorization: `Bearer ${token}` },
    });
    admin.value = res.data.admin || res.data;
  } catch (err) {
    console.error(err);
    routerInstance.push("/admin");
  }
};

const logout = () => {
  localStorage.removeItem("auth_token");
  localStorage.removeItem("user");
  localStorage.removeItem("roles");
  routerInstance.push("/login");
};

watch(
  () => admin.value.id,
  (id) => {
    if (!id) return;

    echo.private(`App.Models.User.${id}`)
      .notification((notification) => {
        fetchNotifications();
      });
  }
);


onMounted(() => {
  fetchAdminProfile();
  fetchNotifications();
  fetchTotals();
});

onBeforeUnmount(() => {
  if (admin.value.id) echo.leave(`App.Models.User.${admin.value.id}`);
  document.removeEventListener("click", handleClickOutside);
});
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
  z-index: 2000;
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
  font-size: 28px;
  background: none;
  border: none;
  color: white;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.menu {
  list-style: none;
  padding: 0;
  margin: 0;
}
.menu li {
  margin-bottom: 12px;
}

.menu li a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  color: #d1d5db;
  text-decoration: none;
  border-radius: 6px;
  transition: all 0.2s ease;
}
.menu li a.active-link {
  background-color: #1f2937;
  color: #ffffff;
  font-weight: bold;
}

.menu li a:hover {
  background-color: #374151;
  color: white;
}
.submenu-list li a.active-link {
  color: white;
  font-weight: bold;
}

.submenu a .arrow.rotate {
  transform: rotate(90deg);
  transition: transform 0.3s;
}

.content {
  margin-left: 220px;
  flex: 1;
  display: flex;
  flex-direction: column;
  margin-bottom: 20px;
  padding-top: 70px;
}

.navbar {
  position: fixed;
  top: 0;
  left: 220px;
  right: 0;
  height: 60px;
  background: #fff;
  z-index: 1500;
  display: flex;
  align-items: center;
  padding: 0 20px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.navbar-right {
  margin-left: auto;
  display: flex;
  align-items: center;
  gap: 15px;
}

.hamburger {
  display: none;
  font-size: 28px;
  background: none;
  border: none;
  cursor: pointer;
  color: #1f2937;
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
  right: 0;
  top: 52px;
  background: #fff;
  border-radius: 12px;
  min-width: 180px;
  padding: 12px 10px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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

.dropdown-menu a,
.dropdown-menu button {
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
  padding: 30px 30px;
  flex: 1;
  overflow-y: auto;
}

.dashboard-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-bottom: 20px;
}

.card {
  background: #ffffff;
  padding: 20px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-height: 160px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.card-header {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  margin-bottom: 10px;
}

.card-header h3 {
  font-size: 16px;
  font-weight: 600;
  margin: 0;
}

.count {
  font-size: 32px;
  font-weight: bold;
  margin: 10px 0 0;
}

.dresses-card {
  border-top: 4px solid #ef4444;
}
.accessories-card {
  border-top: 4px solid #f59e0b;
}
.shoes-card {
  border-top: 4px solid #3b82f6;
}
.bags-card {
  border-top: 4px solid #10b981;
}
.orders-card {
  border-top: 4px solid #8b5cf6;
}
.customers-card {
  border-top: 4px solid #ec4899;
}

@media (max-width: 1024px) {
  .dashboard-cards {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  }
}

@media (max-width: 768px) {
  .sidebar {
    transform: translateX(-100%);
    width: 100%;  
    max-width: 320px;
  }
  .sidebar.open {
    transform: translateX(0);
  }
  .sidebar .close-btn {
    display: inline-flex;
  }
  .content {
    margin-left: 0;
  }
  .navbar {
    left: 0;
  }
  .hamburger {
    display: inline-flex;
  }
}

@media (max-width: 480px) {
  .dashboard-cards {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .card {
    min-height: 120px;
    padding: 12px;
  }

  .count {
    font-size: 22px;
  }
}


.submenu a,
.dropdown-toggle {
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

.submenu a .text,
.dropdown-toggle .text {
  flex: 1;
  min-width: 120px;
}

.submenu a .arrow,
.dropdown-toggle .arrow {
  position: absolute;
  right: 12px;
  font-size: 12px;
  transition: transform 0.3s;
}

.submenu a .arrow.rotate {
  transform: rotate(90deg);
}

.notification-dropdown {
  position: relative;
}

.bell {
  position: relative;
  cursor: pointer;
  font-size: 20px;
  color: #1f2937;
}

.badge {
  position: absolute;
  top: -5px;
  right: -5px;
  background: red;
  color: white;
  font-size: 12px;
  font-weight: bold;
  border-radius: 50%;
  padding: 2px 6px;
}

.notif-menu {
  position: absolute;
  right: 0;
  top: 40px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  min-width: 240px;
  max-height: 300px;
  overflow-y: auto;
  z-index: 2000;
}

.notif-menu ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.notif-menu li {
  padding: 10px;
  border-bottom: 1px solid #eee;
  cursor: pointer;
  background: #fff;
  color: #1f2937;
  transition: background 0.2s;
  list-style: none;
  align-items: center;
}

.notif-menu li.unread {
  background: #f0f9ff;
  font-weight: bold;
  color: green;
}

.notif-menu li:hover {
  background: #e5e7eb;
}

.notif-menu small {
  display: block;
  color: #666666;
  font-size: 12px;
  margin-top: 2px;
}

.notif-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  border-bottom: 1px solid #eee;
  background: #f9fafb;
  border-radius: 10px 10px 0 0;
}

.notif-header h4 {
  margin: 0;
  font-size: 14px;
  font-weight: bold;
  color: #1f2937;
}

.notif-header button {
  background: #ef4444;
  color: white;
  border: none;
  padding: 4px 10px;
  font-size: 12px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.2s;
}

.notif-header button:hover {
  background: #dc2626;
}

.empty-msg {
  text-align: center;
  padding: 12px;
  font-size: 13px;
  color: #666;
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
  z-index: 2000;
}
.sidebar .close-btn {
  display: none;
}
.content {
  margin-left: 220px;
  flex: 1;
  padding-top: 70px;
}

.sidebar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  z-index: 1500;
}

.hamburger {
  display: none;
}

@media (max-width: 768px) {
  .sidebar {
    transform: translateX(-100%);
    width: 200px;
  }
  .sidebar.open {
    transform: translateX(0);
  }
  .sidebar .close-btn {
    display: inline-flex;
  }
  .content {
    margin-left: 0;
  }
  .navbar {
    left: 0;
  }
  .hamburger {
    display: inline-flex;
  }
}


</style>
