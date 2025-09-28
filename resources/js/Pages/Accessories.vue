<template>
  <div class="accessories-page">
  <section class="accessories">
   <h2 class="section-title">{{ $t("Accessories") }}</h2>
  <div class="Accessories-grid">
    <div class="Accessory-card" v-for="accessory in paginatedAccessories" :key="accessory.id">
      <img v-if="accessory.image_url" :src="accessory.image_url" :alt="accessory.name" />
      <h3>{{ accessory.name }}</h3>
      <p class="price">Rs {{ accessory.price }}</p>
     <div class="button-group">
            <button @click="addToCart(accessory)">{{ $t("Add to Cart") }}</button>
            <button @click="openReviewModal(accessory)">Reviews</button>
          </div>
    </div>
  </div>

      <div class="d-flex justify-content-center mt-4">
        <b-pagination
          v-model="currentPage"
          :total-rows="filteredAccessories.length"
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
  name: "AccessoriesPage",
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
      accessories: [],

      showReviewModal: false,
      reviewAccessory: null,
      reviews: [],
      newReview: { rating: null, comment: "" }

   };
  },
  computed: {
    filteredAccessories() {
      if (!this.selectedCategory) return this.accessories;
      return this.accessories.filter(
        (item) => item.name === this.selectedCategory
      );
    },

  paginatedAccessories() {
  const start = (this.currentPage - 1) * this.perPage;
  return this.filteredAccessories.slice(start, start + this.perPage);
},
canSubmitReview() {
      return this.newReview.rating && this.newReview.comment.trim().length > 0;
    },

  },
  methods: {
     async fetchAccessories() {
    try {
      const res = await axios.get("/api/accessories");
      this.accessories = res.data;
    } catch (err) {
      console.error("Failed to fetch accessories", err);
    }
  },
 addToCart(item) {
  this.modalItem = {
    ...item,
    price: Number(item.price),
    image: item.image_url,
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
async openReviewModal(accessory) {
      this.reviewAccessory = { ...accessory, type: 'accessory' };
      this.showReviewModal = true;
      this.newReview = { rating: null, comment: "" };

      try {
        const res = await axios.get(`/api/reviews/accessory/${accessory.id}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` },
        });
        this.reviews = res.data;
      } catch (err) {
        console.error("Failed to fetch reviews:", err);
        this.reviews = [];
      }
    },

    closeReviewModal() {
      this.showReviewModal = false;
      this.newReview = { rating: null, comment: "" };
    },

    async submitReview() {
      if (!this.canSubmitReview) return;

      try {
        const res = await axios.post(
          `/api/reviews/${this.reviewAccessory.type}/${this.reviewAccessory.id}`,
          { rating: this.newReview.rating, comment: this.newReview.comment },
          { headers: { Authorization: `Bearer ${localStorage.getItem("auth_token")}` } }
        );

        alert("Review submitted successfully!");
        this.newReview = { rating: null, comment: "" };
        this.closeReviewModal();

        if (res.data.status === 'Approved') {
          this.reviews.unshift(res.data);
        }

        window.dispatchEvent(new CustomEvent("review-submitted", { detail: res.data }));

      } catch (err) {
        console.error("Submit review failed:", err);
        alert("Failed to submit review. Please try again.");
      }
    }
  },
  mounted() {
  this.fetchAccessories();
},
};
</script>

<style scoped>
.accessories {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}
.Accessories-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}
.Accessory-card {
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
.Accessory-card img {
  width: 100%;
  height: 280px;
  object-fit: cover;
  border-radius: 6px;
  max-width: 100%;
}

.Accessory-card h3 {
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

.Accessory-card .price {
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

.review-card {
  max-width: 400px;
  width: 100%;
  padding: 20px;
  border-radius: 12px;
  background: #fff;
  display: flex;
  flex-direction: column;
  gap: 12px;
  box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.review-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e5e7eb;
  padding-bottom: 8px;
}
.review-header h2 {
  font-size: 1.15rem;
  font-weight: 600;
}
.close-icon {
  background: none;
  border: none;
  font-size: 1.4rem;
  color: #6b7280;
  cursor: pointer;
}

.reviews-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
  max-height: 200px;
  overflow-y: auto;

}
.review-item {
  padding: 8px 10px;
  background: #f9fafb;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  font-size: 0.9rem;
}
.stars {
  color: #fbbf24;
  margin-top: 2px;
}
.review-text {
  margin-top: 4px;
  color: #374151;
}

.submit-review {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.submit-review select,
.submit-review textarea {
  padding: 6px 8px;
  border-radius: 6px;
  border: 1px solid #d1d5db;
  font-size: 0.9rem;
  resize: none;
}

.submit-actions {
  display: flex;
  gap: 10px;
}
.submit-actions .confirm-btn,
.submit-actions .cancel-btn {
  flex: 1;
  padding: 6px 0;
  font-size: 0.95rem;
}

</style>
