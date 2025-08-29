<template>
  <div class="viewcart-page">
    <h1>🛒 My Cart</h1>

    <section class="cart-summary" v-if="cartItems.length > 0">
      <ul>
        <li v-for="(item, index) in cartItems" :key="index" class="cart-item">
          <img :src="item.image" :alt="item.name" class="item-image" />
          <div class="item-info">
            <p class="item-name">{{ item.name }}</p>
            <p>Size: {{ item.size || item.selectedSize || 'N/A' }}</p>
            <p>Quantity: {{ item.quantity }}</p>
            <p>Price per unit: Rs {{ item.price.toFixed(2) }}</p>
            <p><strong>Subtotal: Rs {{ (item.price * item.quantity).toFixed(2) }}</strong></p>
          </div>
        </li>
      </ul>

      <p class="total">Total: Rs {{ total.toFixed(2) }}</p>
    </section>

    <section v-else>
      <p class="empty">Your cart is empty.</p>
    </section>
  </div>
</template>

<script>
export default {
  name: "ViewCart",
  data() {
    return {
      cartItems: JSON.parse(localStorage.getItem("cart")) || [],
    };
  },
  computed: {
    total() {
      return this.cartItems.reduce(
        (sum, item) => sum + item.price * (item.quantity || 1),
        0
      );
    },
  },
};
</script>

<style scoped>
.viewcart-page {
  max-width: 800px;
  margin: 80px auto;
  padding: 20px;
  background-color: #ffffff;
  border-radius: 12px;
  font-family: 'Segoe UI', sans-serif;
  color: #000000;
}

h1 {
  text-align: left;
  margin-bottom: 25px;
  font-size: 28px;
  color: #000;
}

.cart-summary {
  padding: 20px;
  background-color: #f9f9f9;
  border-radius: 10px;
}

ul {
  padding: 0;
  margin: 0;
  list-style-type: none;
}

.cart-item {
  display: flex;
  align-items: flex-start;
  border-bottom: 1px solid #ccc;
  padding: 20px 0;
}

.item-image {
  width: 110px;
  height: 110px;
  object-fit: cover;
  border-radius: 8px;
  margin-right: 20px;
  border: 1px solid #ddd;
}

.item-info {
  flex: 1;
}

.item-info p {
  margin: 4px 0;
  font-size: 15px;
  color: #222;
}

.item-name {
  font-weight: bold;
  font-size: 17px;
  color: #000;
}

.total {
  text-align: right;
  font-size: 20px;
  font-weight: bold;
  color: #000;
  margin-top: 20px;
}

.empty {
  font-size: 18px;
  color: #666;
  text-align: center;
  padding: 30px 0;
}
</style>
