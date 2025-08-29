<template>
  <div>
    <div class="top-info-bar">
      {{ $t("Free Shipping over RS120 + FREE RETURNS*") }}
    </div>

    <header :class="['header', { transparent: isScrolled }]">
      <nav class="navbar">
        <!-- Left logo -->
        <div class="nav-left" v-if="!showSearchBar">
          <router-link to="/" class="logo">Fashion</router-link>
        </div>

        <!-- Mobile menu button -->
        <button class="hamburger" @click="menuOpen = !menuOpen" aria-label="Toggle menu">
          <i class="fas fa-bars"></i>
        </button>

        <!-- Desktop menu -->
        <ul class="nav-center" v-if="!showSearchBar && screenWidth > 800">
          <li><router-link to="/" exact-active-class="active">{{ $t('home') }}</router-link></li>
          <li><router-link to="/Newarrivals">{{ $t('New Arrivals') }}</router-link></li>
          <li><router-link to="/Dresses">{{ $t('dresses') }}</router-link></li>
          <li><router-link to="/Accessories">{{ $t('accessories') }}</router-link></li>
          <li><router-link to="/Shoes">{{ $t('shoes') }}</router-link></li>
          <li><router-link to="/Bags">{{ $t('bags') }}</router-link></li>
          <li><router-link to="/sale" class="sale-link">{{ $t('sale') }}</router-link></li>
        </ul>

        <!-- Mobile menu -->
        <ul class="mobile-menu" v-if="menuOpen && screenWidth <= 800 && !showSearchBar">
          <li v-for="link in mobileLinks" :key="link.to">
            <router-link :to="link.to" @click.native="menuOpen = false">{{ link.label }}</router-link>
          </li>
        </ul>

        <!-- Right side -->
        <div class="nav-right" ref="searchContainer">

          <!-- Search bar -->
          <div class="search-bar" v-if="showSearchBar">
            <input
              type="text"
              v-model="searchQuery"
              placeholder="Search for products, brands, and more"
              @keyup.enter="performSearch"/>
            <button @click="toggleSearchBar"><i class="fas fa-xmark"></i></button>

            <ul v-if="filteredCategories.length" class="search-suggestions">
              <li v-for="item in filteredCategories" :key="item.id" @click="selectItem(item)">
                <img :src="item.image" alt="Product" />
                <span>{{ item.name }}</span>
              </li>
            </ul>
          </div>

          <!-- Normal nav actions -->
          <template v-else>
            <!-- Search toggle -->
            <button @click="toggleSearchBar" aria-label="Show Search" class="search-toggle">
              <i class="fas fa-magnifying-glass"></i>
            </button>

            <!-- Language switcher -->
            <div class="language-switcher">
              <select @change="changeLanguage($event.target.value)" :value="$i18n.locale">
                <option value="en">English</option>
                <option value="de">Deutsch</option>
              </select>
            </div>

            <!-- Cart -->
            <router-link to="/cart" class="icon-link cart-icon" aria-label="Cart">
              <i class="fas fa-shopping-cart"></i>
              <span v-if="cartCount > 0" class="cart-count">{{ cartCount }}</span>
            </router-link>

            <!-- Profile -->
            <div class="nav-right">
              <div v-if="user" class="profile-menu" @click="toggleProfileMenu">
                <img :src="profilePicUrl" alt="Profile" class="profile-pic" />
                <div v-if="showProfileMenu" class="dropdown">
                  <router-link to="/profile" class="dropdown-item">Profile</router-link>
                  <button @click.stop="logout" class="dropdown-item">Logout</button>
                </div>
              </div>

              <template v-else>
                <router-link to="/login" class="icon-link login-link" aria-label="Login">
                  {{ $t('Login') }}
                </router-link>
              </template>
            </div>
          </template>
        </div>
      </nav>
    </header>
  </div>
</template>

<script>
import axios from "axios";
import top2Image from "@/assets/top2.png";
import shoeImage from "@/assets/shoe.png";
import bracImage from "@/assets/brac.png";
import clutImage from "@/assets/clut.png";
import plazaImage from "@/assets/plaza.png";
import denimImage from "@/assets/denim.png";
import shoe1Image from "@/assets/shoe1.png";
import trouseImage from "@/assets/trouse.png";
import brac1Image from "@/assets/brac1.png";
import profileImage from "@/assets/profile.png";

export default {
  data() {
    return {
      searchQuery: "",
      cartCount: JSON.parse(localStorage.getItem("cart"))?.length || 0,
      user: JSON.parse(localStorage.getItem("user")) || null,
      showProfileMenu: false,
      showSearchBar: false,
      isScrolled: false,
      screenWidth: window.innerWidth,
      menuOpen: false,
      categories: [
        { id: 1, name: "Summer Frock", image: top2Image },
        { id: 2, name: "Floral Top", image: top2Image },
        { id: 3, name: "Sandal", image: shoeImage },
        { id: 4, name: "Butterfly Bracelet", image: bracImage },
        { id: 5, name: "Clutch Bag", image: clutImage },
        { id: 6, name: "Baggy Plaza", image: plazaImage },
        { id: 7, name: "Denim Jacket", image: denimImage },
        { id: 8, name: "High Heels", image: shoe1Image },
        { id: 9, name: "Denim Trouser", image: trouseImage },
        { id: 10, name: "Pearl Bracelet", image: brac1Image },
        { id: 11, name: "Another Bag", image: top2Image },
      ],
      mobileLinks: [
        { to: "/", label: "Home" },
        { to: "/Newarrivals", label: "New Arrivals" },
        { to: "/Dresses", label: "Dresses" },
        { to: "/Accessories", label: "Accessories" },
        { to: "/Shoes", label: "Shoes" },
        { to: "/Bags", label: "Bags" },
        { to: "/sale", label: "Sale" },
      ],
    };
  },

  computed: {
    filteredCategories() {
      if (!this.searchQuery.trim()) return [];
      return this.categories.filter((cat) =>
        cat.name.toLowerCase().includes(this.searchQuery.toLowerCase())
      );
    },
    profilePicUrl() {
      return this.user?.profile_pic
        ? `/storage/${this.user.profile_pic}` 
        : profileImage;
    },
  },

  methods: {
    logout() {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      localStorage.removeItem('roles')
      delete axios.defaults.headers.common['Authorization']
      this.user = null
      this.$router.push('/login')
    },
    syncUser() {
      this.user = JSON.parse(localStorage.getItem('user')) || null;
    },
    toggleSearchBar() {
      this.showSearchBar = !this.showSearchBar;
      this.searchQuery = "";
      if (this.showSearchBar) {
        this.$nextTick(() => {
          const input = this.$el.querySelector(".search-bar input");
          if (input) input.focus();
        });
      }
    },
    performSearch() {
      if (this.searchQuery.trim()) {
        alert(`Searching for: ${this.searchQuery}`);
      }
    },
    selectItem(item) {
      alert(`You selected: ${item.name}`);
      this.searchQuery = "";
      this.showSearchBar = false;
    },
    changeLanguage(lang) {
      this.$i18n.locale = lang;
      localStorage.setItem("selectedLanguage", lang);
    },
    handleScroll() {
      this.isScrolled = window.scrollY > 50;
    },
    handleResize() {
      this.screenWidth = window.innerWidth;
      if (this.screenWidth > 800) {
        this.menuOpen = false;
      }
    },
    updateCartCount() {
      const cart = JSON.parse(localStorage.getItem("cart")) || [];
      this.cartCount = cart.length;
    },
    toggleProfileMenu() {
      this.showProfileMenu = !this.showProfileMenu;
    },
    closeProfileMenu() {
      this.showProfileMenu = false;
    },
  },

  mounted() {
    window.addEventListener("scroll", this.handleScroll);
    window.addEventListener("resize", this.handleResize);
    window.addEventListener('storage', this.syncUser);
    window.addEventListener("cart-updated", this.updateCartCount);

    document.addEventListener('click', (event) => {
      if (!this.$el.contains(event.target)) {
        this.closeProfileMenu();
      }
    });
  },

  beforeUnmount() {
    window.removeEventListener("scroll", this.handleScroll);
    window.removeEventListener("resize", this.handleResize);
    window.removeEventListener("cart-updated", this.updateCartCount);
    window.removeEventListener('storage', this.syncUser);
  },
};
</script>



<style>
body {
  background-color: #f9f9f9;
  margin: 0;
  font-family: 'Poppins', sans-serif;
}

.top-info-bar {
  position: fixed;
  top: 0;
  width: 100%;
  background: #000;
  color: #fff;
  text-align: center;
  font-size: 12px;
  padding: 6px 0;
  z-index: 1100;

}

.header {
  position: fixed;
  top: 24px;
  width: 100%;
  background: rgba(255, 255, 255, 0.96);
  backdrop-filter: blur(6px);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  z-index: 1050;
  transition: 0.3s ease;
}

.header.transparent {
  background: rgba(121, 118, 118, 0.6);
  box-shadow: none;
}

.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 60px;
}

.nav-left .logo {
  font-size: 24px;
  font-weight: 600;
  color: #111;
  text-decoration: none;
  margin-left: 20px;
}

.nav-center {
  display: flex;
  list-style: none;
  gap: 24px;
  margin: 0;
  padding: 0;
}

.nav-center li a {
  text-decoration: none;
  color: #111;
  font-size: 14px;
  font-weight: 500;
  position: relative;
}

.nav-center li a::after {
  content: "";
  position: absolute;
  bottom: -3px;
  left: 0;
  height: 2px;
  width: 0;
  background-color: #111;
  transition: width 0.2s ease;
}

.nav-center li a:hover::after {
  width: 100%;
}

.sale-link {
  color: black !important;
  font-weight: 600;
}

.sale-link:hover {
  color: black !important;
}

.nav-right {
  display: flex;
  align-items: center;
  gap: 24px;
  position: relative;
  margin-right: 20px;
}

.nav-right button {
  background: none;
  border: none;
  padding: 0;
  margin: 0;
  font-size: 18px;
  color: black;
  cursor: pointer;
  outline: none;
}

.search-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  background-color: #f8f8f8;
  padding: 8px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  width: 400px;
  position: relative;
}

.search-bar input[type="text"] {
  flex: 1;
  border: none;
  outline: none;
  background: transparent;
  font-size: 14px;
  color: #000;
}

.search-bar button {
  all: unset;
  cursor: pointer;
  font-size: 18px;
  color: #000;
  margin-left: 6px;
}

.search-suggestions {
  position: absolute;
  top: 100%;
  left: 0;
  width: 100%;
  background: #fff;
  border: 1px solid #ccc;
  border-top: none;
  list-style: none;
  padding: 8px 0;
  margin: 0;
  z-index: 99;
  max-height: 200px;
  overflow-y: auto;
}

.search-suggestions li {
  display: flex;
  align-items: center;
  padding: 6px 12px;
  cursor: pointer;
  transition: background 0.2s;
}

.search-suggestions li:hover {
  background-color: #f0f0f0;
}

.search-suggestions img {
  width: 40px;
  height: 40px;
  object-fit: cover;
  margin-right: 10px;
  border-radius: 4px;
}

.language-switcher select {
  padding: 6px 10px;
  border-radius: 4px;
  border: 1px solid #000;
  background: #fff;
  font-size: 13px;
}

.icon-link {
  color: #111;
  text-decoration: none;
  position: relative;
  display: inline-flex;
  align-items: center;
  font-weight: 600;
}

.icon-link:hover {
  color: #000;
}

.cart-icon {
  font-size: 18px;
  position: relative;
}

.cart-icon i {
  font-size: 20px;
}

.cart-count {
  position: absolute;
  top: -6px;
  right: -10px;
  background: #000;
  color: #fff;
  font-size: 8px;
  padding: 2px 6px;
  border-radius: 50%;
  font-weight: 600;
  pointer-events: none;
  user-select: none;
}

.login-link {
  font-size: 14px;
  padding-left: 8px;
}

.search-toggle i {
  font-size: 18px;
}

.hamburger {
  display: none;
  font-size: 28px;
  background: none;
  border: none;
  cursor: pointer;
}

@media (max-width: 800px) {
  .nav-center {
    display: none;
  }

  .hamburger {
    display: block;
  }

  .mobile-menu {
    display: flex;
    flex-direction: column;
    background-color: #fff;
    position: absolute;
    top: 60px;
    left: 0;
    width: 100%;
    padding: 10px 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    z-index: 999;
    list-style: none;
  }

  .mobile-menu li {
    padding: 12px 0;
    border-bottom: 1px solid #eee;
  }

  .mobile-menu li:last-child {
    border-bottom: none;
  }

  .mobile-menu a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: background-color 0.2s, color 0.2s;
    display: block;
    width: 100%;
  }

  .mobile-menu a:hover {
    background-color: #f0f0f0;
    color: #000;

  }

}

.profile-menu {
  position: relative;
  display: flex;
  align-items: center;
  cursor: pointer;
}

.profile-pic {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #ddd;
  transition: border-color 0.2s ease, transform 0.2s ease;
}

.profile-pic:hover {
  border-color: #000;
  transform: scale(1.05);
}

.profile-menu .dropdown {
  position: absolute;
  top: 50px;
  right: 0;
  background: #fff;
  min-width: 90px;
  z-index: 1000;

}

.profile-menu .dropdown-item, .profile-menu .dropdown-item:link, .profile-menu .dropdown-item:visited,
.profile-menu .dropdown-item button {
  all: unset;
  display: block;
  width: 100%;
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 500;
  font-family: 'Poppins', sans-serif;
  color: #333;
  cursor: pointer;
  line-height: 1.4;
  box-sizing: border-box;
  text-align: left;
}

.profile-menu .dropdown-item:hover {
  background: #f5f5f5;
  color: #000;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>
