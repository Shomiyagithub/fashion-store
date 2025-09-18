<template>
  <div class="cart-page">
    <h1 class="title">Your Shopping Cart</h1>

    <div v-if="cartItems.length === 0" class="empty-cart">
      <p>Your cart is empty.</p>
    </div>

    <div v-else class="cart-list">
      <div v-for="(item, index) in cartItems" :key="index" class="cart-item">
        <img :src="item.image_url" :alt="item.name" class="item-image" />

        <div class="item-details">
          <h3>{{ item.name }}</h3>
          <p>Price (per unit): Rs {{ item.price.toFixed(2) }}</p>
          <p v-if="item.selectedSize">Size: {{ item.selectedSize }}</p>

          <div class="quantity-control">
            <button @click="decreaseQuantity(index)">−</button>
            <span>{{ item.quantity }}</span>
            <button @click="increaseQuantity(index)">+</button>
          </div>

          <p><strong>Subtotal:</strong> Rs {{ (item.price * item.quantity).toFixed(2) }}</p>

          <div class="buttons">
            <button class="remove" @click="removeFromCart(index)">Remove</button>

          </div>
        </div>
      </div>

      <div class="cart-summary">
        <h2>Total: Rs {{ totalPrice.toFixed(2) }}</h2>
        <button class="checkout" @click="goToCheckout">Checkout</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "Cart",
  data() {
    return {
      cartItems: JSON.parse(localStorage.getItem("cart"))?.map(item => ({
        ...item,
        quantity: item.quantity || 0,
      })) || [],
    };
  },
  computed: {
    totalPrice() {
      return this.cartItems.reduce(
        (total, item) => total + item.price * item.quantity,
        0
      );
    },


  },
  methods: {
  saveCart() {
    localStorage.setItem("cart", JSON.stringify(this.cartItems));
    window.dispatchEvent(new Event("cart-updated"));
  },
  removeFromCart(index) {
    this.cartItems.splice(index, 1);
    this.saveCart();
  },
  goToCheckout() {
    const userToken = localStorage.getItem("auth_token");
    if (!userToken) {
      alert("Please login to proceed to checkout.");
      this.$router.push("/login");
      return;
    }
    this.$router.push("/checkout");
  },
  goToViewCart() {
    this.$router.push("/viewcart");
  },
  increaseQuantity(index) {
    this.cartItems[index].quantity++;
    this.saveCart();
  },
  decreaseQuantity(index) {
    if (this.cartItems[index].quantity > 1) {
      this.cartItems[index].quantity--;
      this.saveCart();
    }
  },
},



};
</script>


<style scoped>
.cart-page {
  max-width: 900px;
  margin: 80px auto;
  padding: 20px;
  background-color: #fff;
  color: #000;
  font-family: 'Segoe UI', Tahoma, sans-serif;
}

.title {
  text-align: center;
  font-size: 28px;
  margin-bottom: 30px;
}

.cart-item {
  display: flex;
  align-items: center;
  border: 1px solid #000;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 10px;
  gap: 20px;
}

.item-image {
  width: 100px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
}

.item-details {
  flex-grow: 1;
}

.item-details h3 {
  margin: 0 0 5px;
  font-size: 18px;
  font-weight: 500;
}

.item-details p {
  margin: 5px 0;
  font-size: 14px;
}

.quantity-control {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 10px 0;
}

.quantity-control button {
  width: 30px;
  height: 30px;
  border: 1px solid #000;
  background-color: #fff;
  font-size: 18px;
  cursor: pointer;
}

.buttons {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.buttons button {
  padding: 6px 12px;
  border: 1px solid #000;
  background: #000;
  color: #fff;
  font-size: 13px;
  cursor: pointer;
  transition: 0.3s;
}

.buttons button:hover {
  background-color: #333;
}

.cart-summary {
  text-align: right;
  margin-top: 30px;
  font-size: 10px;
}

.cart-summary h2 {
  font-size: 20px;
  font-weight: 600;
  margin: 0;
  color: black;
}


.checkout {
  padding: 10px 20px;
  background: #000;
  color: #fff;
  border: none;
  cursor: pointer;
  margin-top: 10px;
  font-size: 16px;
}

.checkout:hover {
  background: #222;
}

</style>
