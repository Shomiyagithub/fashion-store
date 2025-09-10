<template>
  <div class="dresses-page">
    <section class="dresses">
      <h2 class="section-title">{{ $t("Dresses") }}</h2>
      <div class="Dresses-grid">
        <div class="Dress-card" v-for="dress in paginatedDresses" :key="dress.id">
          <img
            v-if="dress.image_url"
            :src="dress.image_url"
            :alt="dress.name"
            class="dress-image"
          />
          <h3>{{ dress.name }}</h3>
          <p class="price">Rs {{ dress.price }}</p>

          <div class="button-group">
            <button @click="addToCart(dress)">{{ $t("Add to Cart") }}</button>
            <button @click="openReviewModal(dress)">Reviews</button>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="filteredDresses.length"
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
        <h2>Reviews for {{ reviewDress.name }}</h2>

        <div v-if="reviews.length" class="reviews-list">
          <div class="review-item" v-for="review in reviews" :key="review.id">
            <strong>{{ review.user_name }}</strong>
            <div class="stars">
              <i v-for="n in 5" :key="n" class="bi" :class="n <= review.rating ? 'bi-star-fill' : 'bi-star'"></i>
            </div>
            <p>{{ review.comment }}</p>
            <small>{{ new Date(review.created_at).toLocaleDateString() }}</small>
          </div>
        </div>
        <div v-else>
          <p>No reviews yet.</p>
        </div>

        <div class="submit-review">
          <label for="rating">Rating:</label>
          <select id="rating" v-model.number="newReview.rating">
            <option disabled value="">Select rating</option>
            <option v-for="n in 5" :key="n" :value="n">{{ n }}</option>
          </select>

          <label for="comment">Comment:</label>
          <textarea
            id="comment"
            v-model.trim="newReview.comment"
            placeholder="Write your review"
          ></textarea>

          <button
            class="confirm-btn"
            @click="submitReview"
            :disabled="!canSubmitReview"
          >
            Submit
          </button>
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
  name: "DressesPage",
  components: { BPagination },
  data() {
    return {
      dresses: [],
      currentPage: 1,
      perPage: 6,
      selectedSize: "",
      quantity: 1,
      showCartModal: false,
      modalItem: null,

      showReviewModal: false,
      reviewDress: null,
      reviews: [],
      newReview: { rating: null, comment: "" },
    };
  },
  computed: {
    filteredDresses() {
      return this.dresses;
    },
    paginatedDresses() {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredDresses.slice(start, start + this.perPage);
    },
    canSubmitReview() {
      return this.newReview.rating && this.newReview.comment.trim().length > 0;
    },
  },
  methods: {
    async fetchDresses() {
      try {
        const res = await axios.get("/api/dresses");
        this.dresses = res.data;
      } catch (err) {
        console.error("Failed to fetch dresses:", err);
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

    async openReviewModal(dress) {
      this.reviewDress = { ...dress, type: "dress" };
      this.showReviewModal = true;
      this.newReview = { rating: null, comment: "" };

      try {
        const res = await axios.get(`/api/reviews/dress/${dress.id}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.reviews = res.data;
      } catch (err) {
        console.error("Failed to fetch reviews:", err);
        this.reviews = [];
      }
    },
    async submitReview() {
      if (!this.canSubmitReview) return;

      try {
        const res = await axios.post(
          `/api/reviews/${this.reviewDress.type}/${this.reviewDress.id}`,
          {
            rating: this.newReview.rating,
            comment: this.newReview.comment,
          },
          {
            headers: {
              Authorization: `Bearer ${localStorage.getItem("auth_token")}`,
            },
          }
        );

        alert("Review submitted successfully!");
        this.newReview = { rating: null, comment: "" };
        this.closeReviewModal();

        if (res.data.status === "Approved") {
          this.reviews.unshift(res.data);
        }
      } catch (err) {
        console.error("Submit review failed:", err);
        alert("Failed to submit review. Please try again.");
      }
    },
    closeReviewModal() {
      this.showReviewModal = false;
      this.newReview = { rating: null, comment: "" };
    },
  },
  mounted() {
    this.fetchDresses();
  },
};
</script>



<style scoped>

.dresses {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}
.Dresses-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}
.Dress-card {
  text-align: center;
  margin-top: 40px;
}
.Dress-card img {
  width: 100%;
  height: 380px;
  object-fit: cover;
  border-radius: 6px;
}
.Dress-card h3 {
  font-size: 0.9rem;
  font-weight: 400;
  margin: 10px 0 5px;
  color: black;
}
.Dress-card .price {
  font-size: 1rem;
  color: black;
  margin-top: -18px;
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
  color: #100f0f;
  font-size: 0.95rem;
  cursor: pointer;
  text-decoration: underline;
}
.button-group button:hover {
  color: #7e7b7b;
  text-decoration: none;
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
  background: #fff;
  padding: 20px;
  max-width: 320px;
  width: 100%;
  text-align: center;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.item-image {
  width: 80%;
  height: 170px;
  object-fit: contain;
  margin: 0 auto;
}
.confirm-btn, .cancel-btn {
  padding: 8px 14px;
  border-radius: 22px;
  width: 100%;
  font-weight: 500;
  cursor: pointer;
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
  color: #444;
 }

.review-card {
  text-align: left;
  max-width: 600px;
  width: 90%;
  max-height: 80vh;
  overflow-y: auto;
  padding: 20px;
  border-radius: 10px;
  background: #fff;
  margin-bottom: -70px;
}

.review-card::-webkit-scrollbar {
  width: 6px;
}
.review-card::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 6px;
}

.review-card h2 {
  color: #1a1f71;
  margin-bottom: 15px;
}

.reviews-list {
  margin-bottom: 20px;
}

.review-item {
  padding: 12px 0;
  border-bottom: 1px solid #eee;
}

.review-item strong {
  color: #1a1f71;
  font-weight: 600;
}

.review-item .stars {
  color: #f39c12;
  margin: 5px 0;
}

.review-item p {
  margin: 5px 0;
  color: #444;
}

.review-item small {
  color: #888;
}

.submit-review label {
  font-weight: 500;
  margin-top: 10px;
  display: block;
}

.submit-review select,
.submit-review textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-top: 5px;
}

.submit-review textarea {
  min-height: 70px;
}

.submit-review .confirm-btn {
  width: 100%;
  background-color: #1a1f71;
  color: #fff;
  margin-top: 15px;
}

.submit-review .confirm-btn:hover {
  background-color: #162063;
}
@media (max-width: 768px) {
  .Dress-card {
    padding: 12px;
  }

  .dress-image {
    height: 150px;
  }

  .popup-card {
    padding: 15px;
  }

  .button-group {
    flex-direction: column;
    gap: 8px;
  }
}

</style>
