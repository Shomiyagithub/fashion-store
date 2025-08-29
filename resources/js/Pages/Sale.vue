<template>
  <div class="sale-page">
  <section class="sale">
    <h2 class="section-title">{{ $t("Sale") }}</h2>
    <div class="Sale-grid">
      <div class="Sale-card" v-for="sale in paginatedSale" :key="sale.id">
        <img :src="sale.image" :alt="sale.name" />
        <h3>{{ sale.name }}</h3>
        <p class="price">Rs {{ sale.price }}</p>
        <button @click="addToCart(sale)">{{ $t("Add to Cart") }}</button>
      </div>
    </div>


      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="filteredSale.length"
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

import sho3Image from "@/assets/sho3.png";
import sho4Image from "@/assets/sho4.png";
import sho5Image from "@/assets/sho5.png";
import sho7Image from "@/assets/sho7.png";
import a3Image from "@/assets/a3.png";
import a4Image from "@/assets/a4.png";
import s4Image from "@/assets/s4.png";
import p3Image from "@/assets/p3.png";
import bImage from "@/assets/b.png";
import b1Image from "@/assets/b1.png";
import b5Image from "@/assets/b5.png";
import b6Image from "@/assets/b6.png";
import b7Image from "@/assets/b7.png";
import as3Image from "@/assets/as3.png";
import as5Image from "@/assets/as5.png";
import asImage from "@/assets/as.png";
import as1Image from "@/assets/as1.png";

export default {
  name: "SalePage",
  components: {
    BPagination,
  },
  data() {
    return {
       selectedCategory: "",
      currentPage: 1,
      perPage: 15,
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,
      sale: [
  { id: 201, name: "Cute and breezy ", price: 2400.0, image: a4Image },
  { id: 202, name: "Summer Sandel", price: 2400.0, image: b5Image },
  { id: 203, name: "Black Heels", price: 2200.0, image: sho7Image },
  { id: 204, name: "Stone Flats", price: 3200.0, image: as3Image },
  { id: 205, name: "White Sandal", price: 1500.0, image: b6Image },
  { id: 206, name: "Leather Flats", price: 1900.0, image: sho4Image },
  { id: 207, name: "Best fit ", price: 1300.0, image: a3Image },
  { id: 208, name: "Stone Heels", price: 3300.0, image: asImage  },
  { id: 209, name: "Comfy Sandel", price: 2500.0, image: b1Image },
  { id: 210, name: "White Flats", price: 2100.0, image: sho3Image },
  { id: 211, name: "Summer Sandel", price: 2400.0, image: as1Image },
  { id: 212, name: "Simple and breezy", price: 2900.0, image: p3Image },
  { id: 213, name: "High Heels", price: 3400.0, image: bImage },
  { id: 214, name: "Summer Sandel", price: 2400.0, image: as5Image },
  { id: 215, name: "Comfy Sandel", price: 2500.0, image: b7Image },
  { id: 216, name: "White Flats", price: 2100.0, image: sho5Image },
  { id: 217, name: "Sleek fit ", price: 4200.0, image: s4Image },
  { id: 218, name: "High Heels", price: 3400.0, image: bImage },
  { id: 219, name: "Summer Sandel", price: 2400.0, image: as5Image },
  { id: 216, name: "White Flats", price: 2100.0, image: sho5Image },
  { id:220, name: "High Heels", price: 3400.0, image: bImage },
  { id: 207, name: "Best fit ", price: 1300.0, image: a3Image },
  { id: 208, name: "Stone Heels", price: 3300.0, image: asImage  },
  { id: 210, name: "White Flats", price: 2100.0, image: sho3Image },

],
   };
  },
  computed: {
    filteredSale() {
      if (!this.selectedCategory) return this.sale;
      return this.sale.filter(
        (item) => item.name === this.selectedCategory
      );
    },

  paginatedSale() {
  const start = (this.currentPage - 1) * this.perPage;
  return this.filteredSale.slice(start, start + this.perPage);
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

.sale {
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

.Sale-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}

.Sale-card {
  text-align: center;
  margin-top: 40px;
}

.Sale-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 6px;
}


.Sale-card h3 {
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

.Sale-card .price {
  font-size: 1rem;
  font-weight: 380;
  color: black;
  margin-bottom: 10px;
  margin-top: -22px;
}

.Sale-card button {
  background: none;
  border: none;
  color: #100f0f;
  font-size: 1rem;
  cursor: pointer;
  text-decoration: underline;
  padding: 0;
  margin-top: -10px;
}

.Sale-card button:hover {
  color: #7e7b7b;
  text-decoration: none;
}

.Sale-card h3 {
  font-size: 0.9rem;
  -webkit-line-clamp: 2;
  line-height: 1.2rem;
  height: 2.5rem;
}

@media (max-width: 480px) {
  .sale {
    padding: 20px 10px;
  }

  .Sale-card img {
    height: auto;
  }

  .Sale-card button {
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


::v-deep(.b-pagination .page-link) {
  color: black !important;
  border-color: black !important;
}

::v-deep(.b-pagination .page-item.active .page-link) {
  background-color: black !important;
  border-color: black !important;
  color: white !important;
}

::v-deep(.b-pagination .page-link:hover),
::v-deep(.b-pagination .page-link:focus) {
  background-color: #222 !important;
  border-color: #222 !important;
  color: white !important;
}
</style>
