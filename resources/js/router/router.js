import { createRouter, createWebHistory } from "vue-router";

const routes = [
  { path: "/", name: "Home", component: () => import("../Pages/Home.vue") },
  { path: "/login", name: "Login", component: () => import("../Pages/Login.vue") },
  { path: "/register", name: "Register", component: () => import("../Pages/Register.vue") },
  { path: "/profile", name: "Profile", component: () => import("../Pages/Profile.vue") },

  {
    path: "/admin",
    component: () => import("../Layouts/AdminLayout.vue"),
    meta: { requiresAuth: true, requiredRoles: ['admin'] },
    children: [
      { path: "dresses", name: "DressList", component: () => import("../Pages/Admin/DressList.vue") },
      { path: "orders", name: "Orders", component: () => import("../Pages/Admin/Orders.vue") },
      { path: "userprofile", name: "Userprofile", component: () => import("../Pages/Admin/Userprofile.vue") },
      { path: "customers", name: "Customers", component: () => import("../Pages/Admin/Customers.vue") },
      { path: "review", name: "Review", component: () => import("../Pages/Admin/Review.vue") },
      { path: "roles", name: "Roles", component: () => import("../Pages/Admin/Roles.vue") },
      { path: "permissions", name: "Permissions", component: () => import("../Pages/Admin/Permissions.vue") },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation Guard
router.beforeEach((to, from, next) => {
  const requiresAuth = to.matched.some(record => record.meta.requiresAuth);
  const requiredRoles = to.meta.requiredRoles;
  const userRoles = JSON.parse(localStorage.getItem('roles')) || [];
  const token = localStorage.getItem('auth_token');

  // Not logged in
  if (requiresAuth && !token) {
    return next({ name: 'Login' });
  }

  // Role check
  if (requiredRoles) {
    const lowerCaseUserRoles = userRoles.map(role => role.toLowerCase());
    const lowerCaseRequiredRoles = requiredRoles.map(role => role.toLowerCase());

    if (!lowerCaseUserRoles.some(role => lowerCaseRequiredRoles.includes(role))) {
      return next({ path: '/', query: { message: 'denied' } });
    }
  }

  next();
});

export default router;
