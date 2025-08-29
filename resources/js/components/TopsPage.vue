<template>
  <div class="topsPage-page">
  <section class="topsPage">
    <h2 class="section-title">{{ $t("TopsPage") }}</h2>
    <div class="TopsPage-grid">
      <div class="TopsPage-card" v-for="topsPage in paginatedTopsPage" :key="topsPage.id">
        <img :src="topsPage.image" :alt="topsPage.name" />
        <h3>{{ topsPage.name }}</h3>
        <p class="price">Rs {{ topsPage.price }}</p>
        <button @click="addToCart(topsPage)">{{ $t("Add to Cart") }}</button>
      </div>
    </div>


      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="filteredTopsPage.length"
          :per-page="perPage"
          first-text="«"
          prev-text="‹"
          next-text="›"
          last-text="»"
          align="center"
        />
      </div>
    </section>

    <div
      class="popup-overlay"
      v-if="showCartModal"
      @click.self="closeCartModal">
      <div class="popup-card">
        <img
          :src="modalItem.image"
          :alt="modalItem.name"
          class="item-image"/>
        <h2 class="item-name">{{ modalItem.name }}</h2>
        <p class="item-price">Rs {{ modalItem.price.toFixed(2) }}</p>

        <div class="form-group">
          <label>Select Size</label>
          <select v-model="selectedSize">
            <option disabled value="">Choose size</option>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
          </select>
        </div>

        <div class="form-group">
          <label>Quantity:</label>
          <div class="quantity-control">
            <button @click="decreaseQuantity">-</button>
            <span>{{ quantity }}</span>
            <button @click="increaseQuantity">+</button>
          </div>
        </div>

        <button
          class="confirm-btn"
          @click="confirmAddToCart"
          :disabled="!selectedSize">
          Confirm Add to Cart
        </button>
        <button class="cancel-btn" @click="closeCartModal">Cancel</button>
      </div>
    </div>
  </div>
</template>

<script>
import { BPagination } from "bootstrap-vue-next";

import aImage from "@/assets/a.png";
import a2Image from "@/assets/a2.png";
import a3Image from "@/assets/a3.png";
import a4Image from "@/assets/a4.png";
import s4Image from "@/assets/s4.png";
import p3Image from "@/assets/p3.png";

export default {
  name: "TopsPagePage",
  components: {
    BPagination,
  },
  data() {
    return {
       selectedCategory: "",
      currentPage: 1,
      perPage: 7,
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,
      topsPage: [
  { id: 101, name: "Stylish and comfy", price: 3500.0, image: aImage },
  { id: 102, name: "Cute and breezy", price: 2400.0, image: a4Image },
  { id: 103, name: "Sleek fit ", price: 4200.0, image: s4Image },
  { id: 104, name: "Simple and classic", price: 1300.0, image: a3Image },
  { id: 105, name: "Modern and minimal ", price: 3100.0, image: a2Image },
  { id: 106, name: "Cool comfy ", price: 3800.0, image: a3Image },
  { id: 107, name: "Simple and breezy", price: 2900.0, image: p3Image },
  { id: 108, name: "Best fit ", price: 1300.0, image: a3Image },
  { id: 109, name: "Normal and classic", price: 4300.0, image: a2Image },
  { id: 110, name: "Short and minimal ", price: 3700.0, image: p3Image },
  { id: 111, name: "Stylish and simple ", price: 2500.0, image: aImage },
  { id: 112, name: "Cute and freezy", price: 2900.0, image: a4Image },
  { id: 113, name: "Fit for a bold", price: 3000.0, image: s4Image },
  { id: 114, name: "Good fit ", price: 1300.0, image: p3Image },
]

   };
  },
  computed: {
    filteredTopsPage() {
      if (!this.selectedCategory) return this.topsPage;
      return this.topsPage.filter(
        (item) => item.name === this.selectedCategory
      );
    },

  paginatedTopsPage() {
  const start = (this.currentPage - 1) * this.perPage;
  return this.filteredTopsPage.slice(start, start + this.perPage);
}

  },
  methods: {
    addToCart(item) {
      this.modalItem = item;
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


  },
};
</script>

<style scoped>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');

.topsPage {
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
  font-family: 'Poppins', sans-serif !important;
  margin-bottom: -20px;
  margin-right: 1089px;
  margin-top: 75px;
}

.TopsPage-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}

.TopsPage-card {
  text-align: center;
  margin-top: 40px;
}

.TopsPage-card img {
  width: 100%;
  height: 400px;
  object-fit: cover;
  border-radius: 6px;
  max-width: 100%;
  height: auto;
}

.TopsPage-card h3 {
  font-size: 1rem;
  font-weight: 200;
  margin: 10px 0 5px;
  color: black;
  font-family: 'Poppins', sans-serif;
  font-style: normal;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  height: auto;
}

.TopsPage-card .price {
  font-size: 1rem;
  font-weight: 380;
  color: black;
  margin-bottom: 10px;
  margin-top: -22px;
}

.TopsPage-card button {
  background: none;
  border: none;
  color: #100f0f;
  font-size: 1rem;
  cursor: pointer;
  text-decoration: underline;
  padding: 0;
  margin-top: -10px;
}

.TopsPage-card button:hover {
  color: #7e7b7b;
  text-decoration: none;
}

.TopsPage-card h3 {
  font-size: 0.9rem;
  -webkit-line-clamp: 2;
  line-height: 1.2rem;
  height: 2.5rem;
}

@media (max-width: 480px) {
  .topsPage {
    padding: 20px 10px;
  }

  .TopsPage-card img {
    height: auto;
  }

  .TopsPage-card button {
    font-size: 0.85rem;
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




</style>
