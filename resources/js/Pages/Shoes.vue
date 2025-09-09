<template>
  <div class="shoes-page">
    <section class="shoes">
      <h2 class="section-title">{{ $t("Shoes") }}</h2>
      <div class="Shoes-grid">
        <div class="Shoe-card" v-for="shoe in paginatedShoes" :key="shoe.id">
          <img
            v-if="shoe.image_url"
            :src="shoe.image_url"
            :alt="shoe.name"
            class="shoe-image"
          />
          <h3>{{ shoe.name }}</h3>
          <p class="price">Rs {{ shoe.price }}</p>

          <button @click="addToCart(shoe)">{{ $t("Add to Cart") }}</button>
          <button @click="openReviewModal(shoe)">View Reviews</button>
        </div>
      </div>


      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="filteredShoes.length"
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


    <div class="popup-overlay" v-if="showReviewModal" @click.self="closeReviewModal">
      <div class="popup-card review-card">
        <h2>Reviews for {{ reviewShoe.name }}</h2>

        <p v-if="reviews.length > 0">
          ⭐ Average Rating: {{ avgRating.toFixed(1) }}/5
        </p>
        <p v-else>No reviews yet.</p>


        <div v-for="(rev, index) in reviews" :key="index" class="review-item">
          <strong>{{ rev.user }}</strong> - ⭐ {{ rev.rating }}/5
          <p>{{ rev.comment }}</p>
        </div>



        <div class="submit-review">
          <h3>Write a Review</h3>
          <label>Rating:</label>
          <select v-model="newReview.rating">
            <option disabled value="">Select</option>
            <option v-for="n in 5" :key="n" :value="n">{{ n }}</option>
          </select>

          <textarea v-model="newReview.comment" placeholder="Write your review"></textarea>

          <button
            class="confirm-btn"
            @click="submitReview"
            :disabled="!newReview.rating || !newReview.comment">Submit</button>
        </div>

        <button class="cancel-btn" @click="closeReviewModal">Close</button>
      </div>
    </div>
  </div>
</template>

<script>
import { BPagination } from "bootstrap-vue-next";
import axios from "axios";

export default {
  name: "ShoesPage",
  components: { BPagination },
  data() {
    return {
      shoes: [],
      currentPage: 1,
      perPage: 6,
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,


      showReviewModal: false,
      reviewShoe: null,
      reviews: [],
      newReview: { rating: "", comment: "" },
    };
  },
  computed: {
    filteredShoes() {
      return this.shoes;
    },
    paginatedShoes() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredShoes.slice(start, start + this.perPage);
    },
    avgRating() {
      if (this.reviews.length === 0) return 0;
      return this.reviews.reduce((a, r) => a + r.rating, 0) / this.reviews.length;
    },
  },
  methods: {
    async fetchShoes() {
      try {
        const res = await axios.get("/api/shoes");
        this.shoes = res.data;
      } catch (err) {
        console.error("Failed to fetch shoes", err);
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
        (cartItem) =>
          cartItem.id === this.modalItem.id &&
          cartItem.selectedSize === this.selectedSize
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


    async openReviewModal(shoe) {
      this.reviewShoe = shoe;
      this.showReviewModal = true;

      try {
        const res = await axios.get(`/api/shoes/${shoe.id}/reviews`);
        this.reviews = res.data;
      } catch (err) {
        console.error("Failed to fetch reviews", err);
        this.reviews = [];
      }
    },
    closeReviewModal() {
      this.showReviewModal = false;
      this.reviews = [];
      this.newReview = { rating: "", comment: "" };
    },
    async submitReview() {
      try {
        const res = await axios.post(`/api/shoes/${this.reviewShoe.id}/reviews`, this.newReview);
        this.reviews.push({
          user: res.data.user || "You",
          rating: this.newReview.rating,
          comment: this.newReview.comment,
        });
        this.newReview = { rating: "", comment: "" };
      } catch (err) {
        console.error("Failed to submit review", err);
      }
    },
  },
  mounted() {
    this.fetchShoes();
  },
};
</script>

<style scoped>

.shoes {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}
.section-title {
  font-size: 1.7rem;
  font-weight: 600;
  color: black;
  font-family: 'Poppins', sans-serif;
  margin: 50px 0 10px;
  text-align: left;
}


.Shoes-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 25px;
}
.Shoe-card {
  text-align: center;
  background: #fff;
  padding: 12px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.Shoe-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 6px;
}
.Shoe-card h3 {
  font-size: 1rem;
  margin: 10px 0 5px;
  font-weight: 500;
}
.Shoe-card .price {
  font-size: 1rem;
  font-weight: 600;
  color: #444;
  margin: 5px 0 10px;
}
.Shoe-card button {
  display: block;
  margin: 6px auto;
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  background: #000;
  color: #fff;
  cursor: pointer;
  font-size: 0.9rem;
}
.Shoe-card button:hover {
  background: #444;
}

.popup-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.55);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
.popup-card {
  border-radius: 10px;
  background-color: #fff;
  box-shadow: 0 3px 10px rgba(0,0,0,0.15);
  padding: 20px;
  width: 350px;
  max-height: 80vh;
  overflow-y: auto;
}
.item-image {
  width: 150px;
  height: 150px;
  object-fit: contain;
  margin: 0 auto;
}
.item-name {
  font-size: 1.2rem;
  font-weight: 600;
  margin: 10px 0;
}
.item-price {
  font-weight: 500;
  color: #333;
}


.form-group label {
  font-weight: 600;
  font-size: 0.9rem;
  margin-bottom: 6px;
  display: block;
  text-align: left;
}
select, textarea {
  width: 100%;
  padding: 6px 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-bottom: 12px;
  font-size: 0.9rem;
}
.quantity-control {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
}
.quantity-control button {
  width: 28px;
  height: 28px;
  font-size: 1.2rem;
  border: none;
  background: #eee;
  border-radius: 6px;
  cursor: pointer;
}
.confirm-btn, .cancel-btn {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  margin-top: 8px;
}
.confirm-btn {
  background: #000;
  color: #fff;
}
.confirm-btn:disabled {
  background: #888;
  cursor: not-allowed;
}
.cancel-btn {
  background: #eee;
  color: #333;
}
.cancel-btn:hover {
  background: #ddd;
}


.review-card h2 {
  margin-bottom: 12px;
}
.review-item {
  text-align: left;
  border-bottom: 1px solid #ddd;
  margin: 8px 0;
  padding-bottom: 6px;
}
.submit-review textarea {
  min-height: 70px;
  resize: none;
}
</style>
