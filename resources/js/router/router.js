import { createRouter, createWebHistory } from "vue-router";

const routes = [
  { path: "/", name: "Home", component: () => import("../Pages/Home.vue") },
  { path: "/login", name: "Login", component: () => import("../Pages/Login.vue") },
  { path: "/register", name: "Register", component: () => import("../Pages/Register.vue") },
  { path: "/dresses", name: "Dresses", component: () => import("../Pages/Dresses.vue") },
  { path: "/accessories", name: "Accessories", component: () => import("../Pages/Accessories.vue") },
  { path: "/bags", name: "Bags", component: () => import("../Pages/Bags.vue") },
  { path: "/cart", name: "Cart", component: () => import("../Pages/Cart.vue") },
  { path: "/newarrivals", name: "Newarrivals", component: () => import("../Pages/Newarrivals.vue") },
  { path: "/sale", name: "Sale", component: () => import("../Pages/Sale.vue") },
  { path: "/shoes", name: "Shoes", component: () => import("../Pages/Shoes.vue") },
  { path: "/bestsellers", name: "Bestsellers", component: () => import("../components/Bestsellers.vue") },
  { path: "/checkout", name: "Checkout", component: () => import("../components/Checkout.vue") },
  { path: "/pants", name: "Pants", component: () => import("../components/Pants.vue") },
  { path: "/offers", name: "Offers", component: () => import("../components/Offers.vue") },
  { path: "/summersale", name: "Summersale", component: () => import("../components/Summersale.vue") },
  { path: "/sweaters", name: "Sweaters", component: () => import("../components/Sweaters.vue") },
  { path: "/topsPage", name: "TopsPage", component: () => import("../components/TopsPage.vue") },
  { path: "/profile", name: "Profile", component: () => import("../Pages/Profile.vue") },
  { path: "/admin", component: () => import("../Layouts/AdminLayout.vue"),
    path: "/admin",
    component: () => import("../Layouts/AdminLayout.vue"),
    meta: { requiresAuth: true, requiredRoles: ['admin', 'super admin'] },
    children: [
      { path: "dresses", name: "DressList", component: () => import("../Pages/Admin/DressList.vue") },
      { path: "accessories", name: "AccessoriesList", component: () => import("../Pages/Admin/AccessoriesList.vue") },
      { path: "bags", name: "BagList", component: () => import("../Pages/Admin/BagList.vue") },
      { path: "shoes", name: "ShoeList", component: () => import("../Pages/Admin/ShoeList.vue") },
      { path: "orders", name: "Orders", component: () => import("../Pages/Admin/Orders.vue") },
      { path: "userprofile", name: "Userprofile", component: () => import("../Pages/Admin/Userprofile.vue") },
      { path: "customers", name: "Customers", component: () => import("../Pages/Admin/Customers.vue") },
      { path: "users", name: "Users", component: () => import("../Pages/Admin/Users.vue") },
      { path: "reviews", name: "Reviews", component: () => import("../Pages/Admin/Review.vue") },
      { path: "roles", name: "Roles", component: () => import("../Pages/Admin/Roles.vue") },
      { path: "permissions", name: "Permissions", component: () => import("../Pages/Admin/Permissions.vue") },
      { path: "newsletter", name: "newsletter", component: () => import("../Pages/Admin/NewsletterSubscribers.vue") },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const user = JSON.parse(localStorage.getItem('user')) || null;
  const roles = JSON.parse(localStorage.getItem('roles') || '[]');

  if (to.meta.requiresAuth && !user) {
    return next('/login');
  }

  if (to.meta.requiredRoles && to.meta.requiredRoles.length > 0) {
    const hasRole = roles.some(role => to.meta.requiredRoles.includes(role.toLowerCase()));
    if (!hasRole) {
      alert('Access Denied');
      return next(false);
    }
  }

  next();
});



export default router;
