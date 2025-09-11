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
      <div class="popup-card review-card" role="dialog" aria-modal="true" aria-labelledby="review-title">
        <div class="review-header">
          <h2 id="review-title">Reviews for {{ reviewBag?.name }}</h2>
          <button class="close-icon" @click="closeReviewModal" aria-label="Close">×</button>
        </div>

        <div v-if="reviews.length" class="reviews-list">
          <div class="review-item" v-for="review in reviews" :key="review.id">
            <div class="review-meta">
              <strong class="review-user">{{ review.user_name }}</strong>
              <small class="review-date">{{ new Date(review.created_at).toLocaleDateString() }}</small>
            </div>
            <div class="stars">
              <i v-for="n in 5" :key="n" class="bi" :class="n <= review.rating ? 'bi-star-fill' : 'bi-star'"></i>
            </div>
            <p class="review-text">{{ review.comment }}</p>
          </div>
        </div>
        <div v-else class="reviews-list empty">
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

          <div class="submit-actions">
            <button class="confirm-btn" @click="submitReview" :disabled="!canSubmitReview">
              Submit
            </button>
            <button class="cancel-btn" @click="closeReviewModal">Close</button>
          </div>
        </div>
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

.section-title {
  font-size: 1.8rem;
  font-weight: 600;
  color: black;
  margin: 24px 0 18px;
  text-align: center;
  margin-bottom: -20px;
  margin-right: 1075px;
  margin-top: 75px;

}
.Dress-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 6px;
  max-width: 100%;
}

.Dress-card h3 {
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

.Dress-card .price {
  font-size: 1rem;
  font-weight: 600;
  color: #111;
  margin: 4px 0 8px;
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



.review-card {
  width: 90%;
  max-width: 500px;
  background: #fff;
  border-radius: 12px;
  padding: 0;
  box-shadow: 0 8px 28px rgba(15, 23, 42, 0.2);
  max-height: 80vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.review-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 20px;
  border-bottom: 1px solid #eef2ff;
}
.review-header h2 {
  margin: 0;
  font-size: 1.15rem;
  color: #0f172a;
}
.close-icon {
  background: transparent;
  border: none;
  font-size: 1.6rem;
  line-height: 1;
  cursor: pointer;
  color: #475569;
}

.reviews-list {
  padding: 14px 20px;
  overflow-y: auto;
  flex: 1 1 auto;
}

.review-item {
  padding: 12px;
  border-radius: 8px;
  background: #fbfbff;
  margin-bottom: 12px;
  border: 1px solid #eef2ff;
}
.review-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 6px;
}
.review-user {
  color: #0f172a;
  font-weight: 600;
}
.review-date {
  color: #64748b;
  font-size: 0.85rem;
}
.stars {
  color: #f59e0b;
  margin: 6px 0;
}
.review-text {
  margin: 6px 0 0;
  color: #334155;
  font-size: 0.95rem;
  line-height: 1.35;
}

.submit-review {
  padding: 14px 20px;
  border-top: 1px solid #eef2ff;
  background: #fff;
  flex: 0 0 auto;
}
.submit-review label {
  font-weight: 600;
  display: block;
  margin-bottom: 6px;
}
.submit-review select,
.submit-review textarea {
  width: 100%;
  padding: 8px 10px;
  border: 1px solid #e6e9f2;
  border-radius: 8px;
  margin-bottom: 10px;
  font-size: 0.95rem;
}
.submit-review textarea {
  min-height: 78px;
  resize: vertical;
}
.submit-actions {
  display: flex;
  gap: 10px;
  margin-top: 8px;
}
.submit-actions .confirm-btn {
  flex: 1 1 auto;
  background-color: #1a1f71;
  color: #fff;
  border-radius: 8px;
  padding: 10px 12px;
  border: none;
  cursor: pointer;
}
.submit-actions .cancel-btn {
  flex: 0 0 auto;
  background: #f3f4f6;
  color: #111827;
  border-radius: 8px;
  padding: 10px 12px;
  border: none;
  cursor: pointer;
}

.reviews-list::-webkit-scrollbar {
  width: 8px;
}
.reviews-list::-webkit-scrollbar-thumb {
  background: rgba(15, 23, 42, 0.12);
  border-radius: 999px;
}

@media (max-width: 600px) {
  .review-card {
   max-width: 96%;
   max-height: 92vh;
}
  .review-header {
   padding: 12px;
}
  .reviews-list {
    padding: 12px;
}
  .submit-review {
    padding: 12px;
}
}

.item-image {
   width: 80%;
   height: 170px;
   object-fit: contain;
   margin: 0 auto;
 }
.confirm-btn {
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

</style>
