<template>
  <div class="newarrivals-page">
    <section class="newarrivals">
      <h2 class="section-title">New Arrivals</h2>
      <div class="product-grid">
        <div class="product-card" v-for="item in paginatedArrivals" :key="item.id">
          <img :src="item.image_url" :alt="item.name" class="product-image" />
          <h3>{{ item.name }}</h3>
          <p class="price">Rs {{ item.price }}</p>

          <div class="button-group">
            <button @click="addToCart(item)">Add to Cart</button>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="newArrivals.length"
          :per-page="perPage"
          first-text="«"
          prev-text="‹"
          next-text="›"
          last-text="»"
          align="center"
        />
      </div>
    </section>

    <div class="popup-overlay" v-if="showCartModal" @click.self="closeCartModal">
      <div class="popup-card">
        <img :src="modalItem.image_url" :alt="modalItem.name" class="item-image" />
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

        <button class="confirm-btn" @click="confirmAddToCart" :disabled="!selectedSize">
          Confirm Add to Cart
        </button>
        <button class="cancel-btn" @click="closeCartModal">Cancel</button>
      </div>
    </div>

  </div>
</template>

<script>
import { BPagination } from "bootstrap-vue-next";
import axios from "axios";

export default {
  name: "NewArrivalsPage",
  components: { BPagination },
  data() {
    return {
      newArrivals: [],
      currentPage: 1,
      perPage: 6,
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,
    };
  },
  computed: {
    paginatedArrivals() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.newArrivals.slice(start, start + this.perPage);
    },
  },
  methods: {
    async fetchNewArrivals() {
      try {
        const res = await axios.get("/api/newarrivals");
        this.newArrivals = res.data;
      } catch (err) {
        console.error("Failed to fetch new arrivals:", err);
      }
    },

    addToCart(item) {
      this.modalItem = { ...item, price: Number(item.price) };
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
        (c) => c.id === this.modalItem.id && c.selectedSize === this.selectedSize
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
  mounted() {
    this.fetchNewArrivals();
  },
};
</script>

<style scoped>
.newarrivals {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}

.product-card {
  text-align: center;
  margin-top: 40px;
}
.section-title {
  font-size: 1.8rem;
  font-weight: 600;
  color: black;
  margin: 24px 0 18px;
  text-align: center;
  margin-bottom: -20px;
  margin-right: 990px;
  margin-top: 75px;

}
.product-card img {
  width: 100%;
  height: 280px;
  object-fit: cover;
  border-radius: 6px;
}

.product-card h3 {
  font-size: 1rem;
  font-weight: 500;
  margin: 10px 0 6px;
  color: #111;
  font-family: 'Poppins', sans-serif;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.product-card .price {
  font-size: 1rem;
  font-weight: 600;
  color: #111;
  margin: 4px 0 8px;
}

.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.55);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 15px;
  z-index: 9999;
}

.popup-card {
  background: #fff;
  border-radius: 10px;
  padding: 15px 20px;
  max-width: 320px;
  width: 100%;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.item-image {
  width: 120px;
  height: 120px;
  object-fit: contain;
  margin: 0 auto;
  border-radius: 6px;
}

.item-name {
  font-size: 1.1rem;
  font-weight: 600;
  color: #111827;
  margin: 3px 0;
}

.item-price {
  font-size: 0.95rem;
  font-weight: 500;
  color: #374151;
  margin-bottom: 5px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
  text-align: left;
}

.form-group label {
  font-weight: 500;
  font-size: 0.9rem;
  color: #374151;
}

.form-group select {
  padding: 6px 8px;
  border-radius: 5px;
  border: 1px solid #d1d5db;
  font-size: 0.9rem;
}

.quantity-control {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 90px;
  margin-top: 3px;
}

.quantity-control button {
  background: #1c1a19;
  color: white;
  border: none;
  padding: 3px 8px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 600;
  font-size: 0.9rem;
}
.quantity-control button:hover {
  background: #636161;
}

.quantity-control span {
  font-weight: 500;
  font-size: 0.95rem;
}

.confirm-btn {
  background: #000;
  color: #fff;
  padding: 8px 0;
  font-weight: 500;
  border-radius: 6px;
  width: 100%;
  cursor: pointer;
  font-size: 0.95rem;
}
.confirm-btn:disabled {
  background: #888;
  cursor: not-allowed;
}
.cancel-btn {
  background: #f3f4f6;
  color: #111827;
  padding: 8px 0;
  border-radius: 6px;
  width: 100%;
  cursor: pointer;
  font-size: 0.95rem;
}
.cancel-btn:hover {
  background: #e5e7eb;
}

.button-group {
  display: flex;
  flex-direction: column;
  gap: 10px;
  align-items: center;
}
.button-group button {
  background: none;
  border: none;
  color: #0f172a;
  font-size: 0.95rem;
  cursor: pointer;
  text-decoration: underline;
}
.button-group button:hover {
  color: #4b5563;
  text-decoration: none;
}
</style>
