<template>
  <div class="home">
   <div v-if="denyMessage" class="deny-message">
      <p>Access Denied: You do not have permission to view that page.</p>
    </div>
    <section class="hero">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <div class="hero-text">
          <h1>{{ $t("Discover the Latest Women's Fashion") }}</h1>
          <button class="shop-btn" @click="goToNewArrivals">
            {{ $t("Shop Now") }}
          </button>
        </div>
      </div>
    </section>

    <section class="category-banners">
      <div
        class="banner dresses-banner"
        @click="goToDress"
        tabindex="0"
        role="button"
        aria-label="Go to Dresses"
      >
        <img src="@/assets/bac3.png" alt="Dresses" />
        <div class="banner-text">{{ $t("Dresses") }}</div>
      </div>
      <div
        class="banner tops-banner"
        @click="goToTops"
        tabindex="0"
        role="button"
        aria-label="Go to Tops"
      >
        <img src="@/assets/top5.png" alt="Tops" />
        <div class="banner-text">Tops</div>
      </div>
    </section>

    <section class="new-arrivals">
      <h2 class="section-title">{{ $t("New Arrivals") }}</h2>
      <div class="arrivals-grid">
        <div class="arrival-card" v-for="item in newArrivals" :key="item.id">
          <img :src="item.image" :alt="$t(item.name)" />
          <h3>{{ $t(item.name) }}</h3>
          <p class="price">Rs {{ item.price }}</p>
          <button @click="addToCart(item)">{{ $t("Add to Cart") }}</button>
        </div>
      </div>
    </section>

    <section class="promo-banner flash-sale">
      <div class="banner-overlay">
        <div class="banner-content">
          <h1>{{ $t("Flash Sale Today Only") }}</h1>
          <p>
            {{ $t("Use code") }} <strong>{{ $t("FLASH50") }}</strong>
            {{ $t("at checkout") }}
          </p>
          <button @click="goToSummersale">{{ $t("Shop Now") }}</button>
        </div>
      </div>
    </section>

    <div
      class="popup-overlay"
      v-if="showCartModal"
      @click.self="closeCartModal"
    >
      <div class="popup-card">
        <img v-if="modalItem.image_url" :src="modalItem.image_url" :alt="modalItem.name" class="item-image"/>


        <h2 class="item-name">{{ modalItem.name }}</h2>
        <p class="item-price">
          {{ $t("Rs") }} {{ modalItem.price.toFixed(2) }}
        </p>

        <div class="form-group">
          <label>{{ $t("Select Size") }}"</label>
          <select v-model="selectedSize">
            <option disabled value="">{{ $t("Choose size") }}</option>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
          </select>
        </div>

        <div class="form-group">
          <label>{{ $t("Quantity:") }}</label>
          <div class="quantity-control">
            <button @click="decreaseQuantity">−</button>
            <span>{{ quantity }}</span>
            <button @click="increaseQuantity">+</button>
          </div>
        </div>

        <button
          class="confirm-btn"
          @click="confirmAddToCart"
          :disabled="!selectedSize"
        >
          {{ $t("Confirm Add to Cart") }}
        </button>
        <button class="cancel-btn" @click="closeCartModal">
          {{ $t("Cancel") }}
        </button>
      </div>
    </div>

    <section class="three-banners">
      <div
        class="banner"
        @click="goToPage('pants')"
        tabindex="0"
        role="button"
        aria-label="Go to Pants"
      >
        <img src="@/assets/p.png" alt="Pants" />
        <div class="banner-text">{{ $t("Pants") }}</div>
      </div>
      <div
        class="banner"
        @click="goToPage('sweaters')"
        tabindex="0"
        role="button"
        aria-label="Go to Sweaters"
      >
        <img src="@/assets/sw1.png" alt="Sweaters" />
        <div class="banner-text">{{ $t("Sweaters") }}</div>
      </div>
      <div
        class="banner"
        @click="goToPage('bestsellers')"
        tabindex="0"
        role="button"
        aria-label="Go to Best Sellers"
      >
        <img src="@/assets/w.png" alt="Best Sellers" />
        <div class="banner-text">{{ $t("Best Sellers") }}</div>
      </div>
    </section>

    <section class="promotions">
      <h2 class="promotion-title">{{ $t("Promotions") }}</h2>
      <div class="promotion-grid">
        <div class="promo-card" v-for="(promo, index) in promos" :key="index">
          <img :src="promo.image" :alt="$t(promo.offer)" />
          <div class="promo-overlay">
            <p>{{ $t(promo.offer) }}</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import top3Image from "@/assets/top3.png";
import top2Image from "@/assets/top2.png";
import shoeImage from "@/assets/shoe.png";
import bracImage from "@/assets/brac.png";
import clutImage from "@/assets/clut.png";
import plazaImage from "@/assets/plaza.png";
import top1Image from "@/assets/top1.png";
import sandelImage from "@/assets/sandel.png";
import meddressImage from "@/assets/meddress.png";
import denimImage from "@/assets/denim.png";
import shoe1Image from "@/assets/shoe1.png";
import trouseImage from "@/assets/trouse.png";
import brac1Image from "@/assets/brac1.png";
import top5Image from "@/assets/top5.png";
import aImage from "@/assets/a.png";
import a2Image from "@/assets/a2.png";
import a3Image from "@/assets/a3.png";
import a4Image from "@/assets/a4.png";
import p1Image from "@/assets/p1.png";
import p2Image from "@/assets/p2.png";
import p3Image from "@/assets/p3.png";
import p4Image from "@/assets/p4.png";
import p5Image from "@/assets/p5.png";
import s3Image from "@/assets/s3.png";
import s4Image from "@/assets/s4.png";

export default {
  name: "Home",
  data() {
    return {
    denyMessage: false,
      selectedCategory: "",
      categories: [
        { id: 1, name: "Summer Frock", description: "Stunning frock with floral design.", price: 1200.0,  image: top3Image,},
        { id: 2, name: "Floral Top", description: "Casual black top with flower design.", price: 2900.0, image: top2Image,},
        { id: 3, name: "Sandal", description: "Comfortable black strip sandal.", price: 2200.0, image: shoeImage,},
        { id: 4, name: "Butterfly Bracelet", description: "Rose gold bracelet with butterflies.", price: 1500.0, image: bracImage,},
        { id: 5, name: "Clutch Bag", description: "Clutch black fashion bag for daily use.", price: 4000.0, image: clutImage,},
        { id: 6, name: "Baggy Plaza", description: "Baggy long plaza pant with pockets.", price: 1300.0, image: plazaImage, },
        { id: 7, name: "Denim Jacket", description: "Suitable for hot and cold weather.", price: 2600.0, image: denimImage,},
        { id: 8, name: "High Heels", description: "Party wear heels with stones and pearl.", price: 3400.0, image: shoe1Image, },
        { id: 9, name: "Denim Trouser", description: "Straight cut modern denim jeans.", price: 3700.0, image: trouseImage,},
        { id: 10, name: "Pearl Bracelet", description: "Daily use pearl and stone bracelet.", price: 1800.0, image: brac1Image,},
      ],
      newArrivals: [
        {id: 101, name: "Stylish and comfy for any outing", price: 3500.0, image: aImage,},
        { id: 102, name: "Cute and breezy with a checkered", price: 2400.0, image: a4Image,},
        { id: 103, name: "Sleek fit for a bold, elegant look", price: 4200.0, image: s4Image,},
        { id: 104, name: "Simple, classic, and easy to wear", price: 1300.0,  image: a3Image,},
      ],
      deals: [
        { id: 1, name: "Summer Sale", description: "Up to 50% off on Dresses!", image: meddressImage,},
        { id: 2, name: "Buy 1 Get 1 Free", description: "Tops - Limited Time Offer!", image: top1Image,},
      ],
      recommendedItems: [
        { id: 2, name: "Boho Dress", price: 2200,  image: top2Image,},
        { id: 3, name: "Chunky Sandal", price: 6500, image: sandelImage,},
        { id: 2, name: "Boho Dress", price: 2200, image: top2Image,},
        { id: 3, name: "Chunky Sandal", price: 6500, image: sandelImage},
        { id: 2, name: "Boho Dress", price: 2200, image: top2Image,},
        { id: 3, name: "Chunky Sandal", price: 6500, image: sandelImage,},
      ],
      promos: [
        { image: top2Image, offer: "Buy 1 Get 1 Free" },
        { image: p1Image, offer: "40% Off Today Only" },
        { image: p3Image, offer: "Weekend Sale 30% Off" },
        { image: p2Image, offer: "Flash Deal: 25% Off" },
        { image: p5Image, offer: "Limited Stock: 50% Off" },
        { image: p4Image, offer: "Hot Drop: 10% Off All" },
      ],

      name: "PromoBanner",

      reviewName: "",
      reviewRating: 0,
      reviewText: "",
      reviews: [],

      // Modal popup
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,

      // Newsletter
      subscriberName: "",
      subscriberEmail: "",
      newsletterMessage: "",
    };
  },

    mounted() {
    if (this.$route.query.message === 'denied') {
      this.denyMessage = true;
    }
  },

  computed: {
    filteredCategories() {
      if (!this.selectedCategory) return this.categories;
      return this.categories.filter(
        (cat) => cat.name === this.selectedCategory
      );
    },
    filteredPants() {
      return this.pants;
    },
  },

  methods: {
    addToCart(item) {
  this.modalItem = {
    ...item,
    price: Number(item.price), 
  };
  this.quantity = 1;
  this.selectedSize = "";
  this.showCartModal = true;
},

    closeCartModal() {
      this.showCartModal = false;
    },
    increaseQuantity() {
      this.quantity++;
    },
    decreaseQuantity() {
      if (this.quantity > 1) this.quantity--;
    },
    confirmAddToCart() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      const existingIndex = cart.findIndex(
        (categoryid) =>
          categoryid.id === this.modalItem.id &&
          categoryid.selectedSize === this.selectedSize
      );

      if (existingIndex !== -1) {
        cart[existingIndex].quantity += this.quantity;
      } else {
        cart.push({
          ...this.modalItem,
          selectedSize: this.selectedSize,
          quantity: this.quantity,
        });
      }

      localStorage.setItem("cart", JSON.stringify(cart));

      window.dispatchEvent(new Event("cart-updated"));

      this.showCartModal = false;
    },

    subscribeNewsletter() {
      if (!this.subscriberName || !this.subscriberEmail) {
        this.newsletterMessage = "Please fill in all fields.";
        return;
      }

      this.newsletterMessage = `Thank you for subscribing, ${this.subscriberName}!`;
      this.subscriberName = "";
      this.subscriberEmail = "";
    },
    goToDress() {
      this.$router.push("/dresses");
    },
    goToTops() {
      this.$router.push("/tops");
    },
    goToNewArrivals() {
      this.$router.push("/newarrivals");
    },
    goToSummersale() {
      this.$router.push("/summersale");
    },
    goToPage(page) {
      this.$router.push(`/${page}`);
    },

    goToDealPage(dealName) {
      if (dealName === "Summer Sale") {
        this.$router.push("/Summersale");
      } else if (dealName === "Buy 1 Get 1 Free") {
        this.$router.push("/Offers");
      }
    },

    changeLanguage(lang) {
      this.$i18n.locale = lang;
      localStorage.setItem("selectedLanguage", lang);
    },
  },
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");
@import url("https://fonts.googleapis.com/css2?family=Inter:wght@400&display=swap");

.home {
  text-align: center;
  font-family: "Brush Script MT, Brush Script Std, cursive";
  padding-top: 60px;
}

.hero {
  position: relative;
  background: url("@/assets/h2.png") center -220px / cover no-repeat;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  color: white;
  overflow: hidden;
  max-width: 1300px;
  margin: 0 auto 60px;
  padding: 0 30px;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.55);
  z-index: 1;
  border-radius: 12px;
}

.hero-content {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  max-width: 1100px;
  z-index: 2;
  gap: 40px;
  flex-wrap: wrap;
}

.hero-text {
  flex: 1 1 500px;
  max-width: 600px;
  animation: fadeInUp 1s ease forwards;
  text-align: center;
  margin: 0 auto;
  font-size: 1.2rem;
}

.hero-text h1 {
  font-size: 3.1rem;
  font-weight: 300;
  margin-bottom: 20px;
  background: rgb(191, 189, 189);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 1.2px;
}

.shop-btn {
  background-color: rgb(209, 22, 22);
  color: white;
  border: none;
  padding: 12px 20px;
  font-size: 1.1rem;
  border-radius: 25px;
  cursor: pointer;
  box-shadow: none;
  transition: background-color 0.3s ease;
  font-weight: 400;
}

.shop-btn:hover {
  background-color: #583333;
}
.deny-message {
  padding: 1rem;
  background-color: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
  border-radius: 4px;
  margin: 1rem auto;
  font-weight: bold;
  max-width: 800px;
  text-align: center;
}
.hero-image {
  flex: 1 1 600px;
  max-width: 600px;
  text-align: center;
  animation: fadeIn 1.5s ease forwards;
  margin-top: -10px;
  height: 800px;
}

.hero-image img {
  width: 100%;
  border-radius: 80px;
  transition: transform 0.3s ease;
  margin-top: -40px;
  object-fit: cover;
  object-position: top center;
  height: 190%;
  max-width: 100%;
  height: auto;
}

.hero-image img:hover {
  transform: scale(1.05);
}
@media (max-width: 480px) {
  .hero {
    height: auto;
    padding: 40px 15px;
    flex-direction: column;
  }

  .hero-text h1 {
    font-size: 1.8rem;
    line-height: 1.3;
  }

  .shop-btn {
    font-size: 1rem;
    padding: 10px 20px;
  }

  .hero-content {
    gap: 20px;
  }
}

.category-banners {
  display: flex;
  max-width: 100%;
  margin: 60px auto;
  gap: 20px;
  padding: 0 20px;
  overflow-x: auto;
  scrollbar-width: thin;
}
.category-banners::-webkit-scrollbar {
  height: 6px;
}
.category-banners::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 3px;
}

.banner {
  position: relative;
  flex: 1 1 50%;
  cursor: pointer;
  overflow: hidden;
  margin-top: -8px;
  height: 600px;
}

.banner img {
  width: 100%;
  object-fit: cover;
  display: block;
  max-width: 100%;
  height: 100%;
}

.dresses-banner img {
  height: 710px;
}

.tops-banner img {
  height: 530px;
}

.banner-text {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(0, 0);
  color: white !important;
  font-size: 2.8rem;
  font-weight: normal;
  text-align: center;
  pointer-events: none;
  user-select: none;
  white-space: nowrap;
  text-transform: none;
}

@media (max-width: 480px) {
  .category-banners {
    gap: 12px;
    padding: 0 10px;
  }

  .banner {
    height: 250px !important;
    min-width: 80%;
  }

  .banner img {
    height: 100% !important;
  }

  .banner-text {
    font-size: 1.4rem;
  }
}

.new-arrivals {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}

.section-title {
  font-size: 1.7rem !important;
  font-weight: 200 !important;
  font-style: normal !important;
  color: black !important;
  font-family: "Poppins", sans-serif !important;
  margin-bottom: 70px;
  margin-right: 980px;
  margin-top: -40px;
}

.arrivals-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}

.arrival-card {
  text-align: center;
  margin-top: -30px;
}

.arrival-card img {
  width: 100%;
  height: 320px;
  object-fit: cover;
  border-radius: 6px;
  max-width: 100%;
  height: auto;
}

.arrival-card h3 {
  font-size: 1rem;
  font-weight: 200;
  margin: 10px 0 5px;
  color: black;
  font-family: "Poppins", sans-serif;
  font-style: normal;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  height: auto;
}

.arrival-card .price {
  font-size: 1rem;
  font-weight: 200;
  color: black;
  margin-bottom: 10px;
  margin-top: -9px;
}

.arrival-card button {
  background: none;
  border: none;
  color: #100f0f;
  font-size: 1rem;
  cursor: pointer;
  text-decoration: underline;
  padding: 0;
  margin-bottom: 40px;
  margin-top: -10px;
}

.arrival-card button:hover {
  color: #7e7b7b;
  text-decoration: none;
}

.arrival-card h3 {
  font-size: 0.9rem;
  -webkit-line-clamp: 2;
  line-height: 1.2rem;
  height: 2.5rem;
}

@media (max-width: 480px) {
  .new-arrivals {
    padding: 20px 10px;
  }

  .arrival-card img {
    height: auto;
  }

  .arrival-card button {
    font-size: 0.85rem;
  }
}

.promo-banner.flash-sale {
  position: relative;
  background-image: url("@/assets/c.png");
  background-position: center -100px;
  background-size: cover;
  background-repeat: no-repeat;
  height: 500px;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  padding-left: 60px;
  color: white;
  margin-top: -8px;
}

.banner-content {
  max-width: 500px;
}

.banner-content h1 {
  font-size: 3rem;
  margin-bottom: 10px;
}

.banner-content p {
  font-size: 1.6rem;
  margin-bottom: 20px;
}

.banner-content button {
  background-color: #ff4d4d;
  color: white;
  padding: 12px 24px;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.banner-content button:hover {
  background-color: #e60000;
}

@media (max-width: 768px) {
  .promo-banner.flash-sale {
    height: 280px;
    padding-left: 20px;
  }

  .banner-content h1 {
    font-size: 2rem;
  }

  .banner-content p {
    font-size: 1rem;
  }

  .banner-content button {
    font-size: 0.9rem;
  }
}

.three-banners {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  margin-top: 30px;
}

.banner {
  position: relative;
  cursor: pointer;
  border-radius: 6px;
  overflow: hidden;
  height: 450px;
}

.banner img {
  width: 100%;
  height: 560px;
  object-fit: cover;
  display: block;
  object-position: top center;
  display: block;
}

.banner-text {
  position: absolute;
  bottom: 15px;
  left: 15px;
  right: 15px;
  font-family: "Poppins", sans-serif;
  font-weight: 700;
  font-size: 1.8rem;
  color: black;
  padding: 8px 12px;
  user-select: none;
  text-align: left;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-right: 0;
}

@media (max-width: 480px) {
  .three-banners {
    grid-template-columns: 1fr;
    gap: 12px;
    padding: 20px 10px;
  }

  .banner img {
    height: 250px !important;
    object-position: top center;
  }

  .banner-text {
    font-size: 1.2rem;
    bottom: 10px;
    left: 10px;
    right: 10px;
  }
}

.shop-btn {
  background-color: rgb(101, 102, 102);
  color: rgb(13, 8, 8);
  border: none;
  padding: 8px 12px;
  font-size: 1.2rem;
  cursor: pointer;
  box-shadow: none;
  font-weight: 500;
  margin-left: 0;
  border-radius: 0;
}

.shop-btn:hover {
  background-color: #696666;
}

.promotions {
  padding: 60px 20px;
  background-color: #fff;
  text-align: center;
}

.promotion-title {
  font-size: 1.7rem !important;
  font-weight: 200 !important;
  font-style: normal !important;
  color: black !important;
  font-family: "Poppins", sans-serif !important;
  margin-bottom: 25px;
  margin-right: 1060px;
  margin-top: -40px;
}

.promotion-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 20px;
}

.promo-card {
  position: relative;
  overflow: hidden;
  margin-bottom: -60px;
  margin-top: -8px;
  margin-top: 22px;
}

.promo-card img {
  width: 100%;
  height: 260px;
  object-fit: cover;
  display: block;
  transition: transform 0.3s ease;
}

.promo-card:hover img {
  transform: scale(1.05);
}
@media (max-width: 480px) {
  .promotion-grid {
    grid-template-columns: 1fr;
  }

  .promo-card img {
    height: 180px;
  }

  .promotion-title {
    font-size: 1.5rem;
    margin-bottom: 15px;
  }
}

.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.55);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
.popup-card {
  border-radius: 10px;
  background-color: #fff;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
  text-align: center;
  position: relative;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-top: 80px;
  height: 490px;
  width: 300px;
}

.item-image {
  width: 180%;
  max-width: 180px;
  height: 170px;
  object-fit: contain;
  border-radius: 8px;
  margin: 0 auto 4px auto;
}

.item-name {
  font-size: 1rem;
  font-weight: 600;
  color: #222;
  margin-bottom: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-top: -10px;
}

.item-price {
  font-weight: 400;
  color: black;
  margin-top: -10px;
}
.form-group label {
  font-weight: 600;
  font-size: 0.8rem;
  margin-bottom: 4px;
  color: #333;
  display: block;
  text-align: center;
  letter-spacing: 0.02em;
  margin-top: 2px;
}

select {
  width: 100%;
  padding: 4px 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 0.85rem;
}

.quantity-control {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  margin: 0 auto 6px auto;
  width: fit-content;
  margin-bottom: 10px;
}
.quantity-control button {
  width: 22px;
  height: 22px;
  font-size: 1.2rem;
  border: none;
  background: #eee;
  border-radius: 6px;
  cursor: pointer;
  line-height: 1;
  padding: 0;
  transition: background-color 0.2s ease;
}

.quantity-control button:hover {
  background-color: #ccc;
}

.quantity-control span {
  min-width: 20px;
  font-weight: 600;
  font-size: 1rem;
  text-align: center;
}

.confirm-btn,
.cancel-btn {
  padding: 8px 14px;
  font-size: 0.9rem;
  border-radius: 22px;
  margin-top: 4px;
}

.confirm-btn {
  background-color: #000;
  color: #fff;
  margin-bottom: 5px;
  margin-top: 2px;
}

.confirm-btn:disabled {
  background-color: #888;
  cursor: not-allowed;
}

.cancel-btn {
  background-color: #eee;
  color: #555;
}

.cancel-btn:hover {
  background-color: #ddd;
}

@media (max-width: 480px) {
  .popup-card {
    width: 90%;
    padding: 12px;
  }

  .form-group label,
  .quantity-control span {
    font-size: 0.8rem;
  }

  .quantity-control button {
    width: 28px;
    height: 28px;
  }

  .confirm-btn,
  .cancel-btn {
    font-size: 0.8rem;
    padding: 6px 10px;
  }
}
</style>
