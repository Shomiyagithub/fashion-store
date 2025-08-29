<template>
  <div id="app">
    <!-- Show NavBar only for non-admin routes -->
    <NavBar v-if="showNavBar" />

    <router-view />

    <!-- Show Footer only for non-admin routes -->
    <Footer v-if="showNavBar" />
  </div>
</template>

<script>
import { computed } from "vue";
import { useRoute } from "vue-router";
import NavBar from "./components/NavBar.vue";
import Footer from "./components/Footer.vue";

export default {
  components: { NavBar, Footer },
  setup() {
    const route = useRoute();

    const showNavBar = computed(() => {
      // Hide navbar/footer on admin pages, login, and register
      return (
        !route.path.startsWith("/admin") &&
        route.name !== "Login" &&
        route.name !== "Register"
      );
    });

    return { showNavBar };
  },
};
</script>
