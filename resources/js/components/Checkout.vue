<template>
  <div class="checkout-container">
    <h2>Checkout</h2>

    <div class="steps">
      <span :class="{ active: step === 1 }">Cart</span>
      <span :class="{ active: step === 2 }">Shipping</span>
      <span :class="{ active: step === 3 }">Payment</span>
      <span :class="{ active: step === 4 }">Confirm</span>
    </div>

    <div v-if="orderPlaced" class="success-message">
      Thank you! Your order has been placed successfully.
    </div>

    <!-- Order Summary -->
    <section v-if="step === 1 && !orderPlaced" class="step-section">
      <h3>Order Summary</h3>
      <div v-if="cartItems.length">
        <div v-for="item in cartItems" :key="item.id" class="cart-item">
          <img :src="item.image_url" alt="Item Image" />
          <div class="details">
            <p><strong>{{ item.name }}</strong></p>
            <p>Size: {{ item.size }} | Qty: {{ item.quantity }}</p>
            <p>Price: Rs {{ item.price * item.quantity }}</p>
          </div>
        </div>
        <p class="total">Total: Rs {{ totalPrice }}</p>
        <div class="button-group">
          <button @click="step++" :disabled="!cartItems.length">Next</button>
        </div>
      </div>
      <div v-else>
        <p>Your cart is empty.</p>
      </div>
    </section>

    <!-- Shipping -->
    <section v-if="step === 2 && !orderPlaced" class="step-section">
      <h3>Shipping</h3>
      <div class="form-group">
        <label>Shipping Method</label>
        <div class="shipping-method-group">
          <label>
            <input type="radio" value="takeaway" v-model="shipping.method" />
            Takeaway
          </label>
          <label>
            <input type="radio" value="delivery" v-model="shipping.method" />
            Delivery
          </label>
        </div>
        <div v-if="v$.shipping.method.$error" class="error-msg">
          Shipping method is required
        </div>
      </div>

      <div class="form-group">
        <label>Name</label>
        <input v-model="shipping.name" type="text" />
        <div v-if="v$.shipping.name.$error" class="error-msg">
          Name is required
        </div>
      </div>

      <div class="form-group" v-if="shipping.method === 'takeaway'">
        <label>Email</label>
        <input v-model="shipping.email" type="text" />
        <div v-if="v$.shipping.email.$error" class="error-msg">
          Email is required for takeaway
        </div>
      </div>

      <div class="form-group" v-if="shipping.method === 'delivery'">
        <label>Address</label>
        <input v-model="shipping.address" type="text" />
        <div v-if="v$.shipping.address.$error" class="error-msg">
          Address is required for delivery
        </div>
      </div>

      <div class="form-group">
        <label>Phone</label>
        <input v-model="shipping.phone" type="text" />
        <div v-if="v$.shipping.phone.$error" class="error-msg">
          Phone is required and must be numeric
        </div>
      </div>

      <div class="button-group">
        <button @click="step--">Back</button>
        <button @click="goToPayment">Next</button>
      </div>
    </section>

    <!-- Payment -->
    <section v-if="step === 3 && !orderPlaced" class="step-section">
      <h3>Payment</h3>
      <div class="form-group">
        <label>Payment Method</label>
        <select v-model="paymentMethod" @change="paymentTouched = false">
          <option disabled value="">Select</option>
          <option value="Card">Card</option>
          <option value="Cash on Delivery">Cash on Delivery</option>
        </select>
        <div v-if="paymentTouched && !paymentMethod" class="error-msg">
          Payment method is required
        </div>
      </div>

      <div v-if="paymentMethod === 'Card'">
        <div class="form-group">
          <label>Name on Card</label>
          <input v-model="card.name" type="text" />
          <div v-if="v$.card.name.$error" class="error-msg">
            Name on card is required
          </div>
        </div>

        <div class="form-group">
          <label>Card Number</label>
          <input v-model="card.number" type="text" maxlength="16" />
          <div v-if="v$.card.number.$error" class="error-msg">
            Card number is required, numeric, and 16 digits
          </div>
        </div>

        <div class="form-group">
          <label>Expiry (MM/YY)</label>
          <input v-model="card.expiry" type="text" maxlength="5" />
          <div v-if="v$.card.expiry.$error" class="error-msg">
            Expiry is required and must be MM/YY
          </div>
        </div>

        <div class="form-group">
          <label>CVV</label>
          <input v-model="card.cvv" type="password" maxlength="3" />
          <div v-if="v$.card.cvv.$error" class="error-msg">
            CVV is required and 3 digits
          </div>
        </div>
      </div>

      <div class="button-group">
        <button @click="step--">Back</button>
        <button @click="confirmPayment">Confirm</button>
      </div>
    </section>

    <!-- Confirm -->
    <section v-if="step === 4 && !orderPlaced" class="step-section">
      <h3>Confirm Your Order</h3>
      <p><strong>Name:</strong> {{ shipping.name }}</p>
      <p><strong>Method:</strong> {{ shipping.method }}</p>
      <p>
        <strong>Address:</strong>
        {{ shipping.method === 'delivery' ? shipping.address : 'N/A' }}
      </p>
      <p><strong>Phone:</strong> {{ shipping.phone }}</p>
      <p><strong>Email:</strong> {{ shipping.method === 'takeaway' ? shipping.email : 'N/A' }}</p>
      <p><strong>Payment:</strong> {{ paymentMethod }}</p>
      <p class="total">Total: Rs {{ totalPrice }}</p>

      <div class="button-group">
        <button @click="step--">Back</button>
        <button @click="placeOrder">Place Order</button>
      </div>
    </section>
  </div>
</template>

<script>
import { ref, reactive, computed, onMounted } from "vue";
import useVuelidate from "@vuelidate/core";
import { required, numeric, helpers, minLength } from "@vuelidate/validators";
import axios from "axios";

export default {
  setup() {
    const step = ref(1);
    const orderPlaced = ref(false);
    const paymentTouched = ref(false);

    const cartItems = ref([]);
    onMounted(() => {
      const stored = localStorage.getItem("cart");
      if (stored) cartItems.value = JSON.parse(stored);
    });

    const shipping = reactive({
      method: "",
      name: "",
      email: "",
      address: "",
      phone: "",
    });

    const paymentMethod = ref("");
    const card = reactive({ name: "", number: "", expiry: "", cvv: "" });

    const addressRequiredIfDelivery = helpers.withMessage(
      "Address is required for delivery",
      (value) => (shipping.method === "delivery" ? !!value.trim() : true)
    );

    const emailRequiredIfTakeaway = helpers.withMessage(
      "Email is required for takeaway",
      (value) => (shipping.method === "takeaway" ? !!value.trim() : true)
    );

    const numericLength = (length) =>
      helpers.withMessage(`Must be numeric and exactly ${length} digits`, (value) =>
        /^\d+$/.test(value) && value.length === length
      );

    const expiryFormat = helpers.withMessage(
      "Expiry must be in MM/YY format",
      (value) => /^\d{2}\/\d{2}$/.test(value)
    );

    const rules = {
      shipping: {
        method: { required },
        name: { required },
        email: { required: emailRequiredIfTakeaway },
        address: { required: addressRequiredIfDelivery },
        phone: { required, numeric },
      },
      card: {
        name: { required },
        number: { required, numeric, minLength: minLength(16) },
        expiry: { required, expiryFormat },
        cvv: { required, numeric, minLength: minLength(3) },
      },
    };

    const state = reactive({ shipping, card });
    const v$ = useVuelidate(rules, state);

    const totalPrice = computed(() =>
      cartItems.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
    );

    const goToPayment = async () => {
      await v$.value.shipping.$touch();
      if (await v$.value.shipping.$validate()) step.value++;
    };

    const confirmPayment = async () => {
      paymentTouched.value = true;
      if (!paymentMethod.value) return;

      if (paymentMethod.value === "Card") {
        v$.value.card.$touch();
        if (await v$.value.card.$validate()) step.value++;
      } else step.value++;
    };

    const placeOrder = async () => {
      const orderData = {
        items: cartItems.value.map((item) => ({
          id: item.id,
          name: item.name,
          quantity: item.quantity,
          size: item.size,
          price: item.price,
        })),
        name: shipping.name,
        email: shipping.method === "takeaway" ? shipping.email : "",
        address: shipping.method === "delivery" ? shipping.address : "",
        phone: shipping.phone,
        method: shipping.method,
        payment_method: paymentMethod.value,
        total: totalPrice.value,
      };

      try {
        const token = localStorage.getItem("auth_token");
        await axios.post("/api/checkout", orderData, {
          headers: { Authorization: `Bearer ${token}` },
        });
        orderPlaced.value = true;
        cartItems.value = [];
        localStorage.removeItem("cart");
      } catch (err) {
        console.error(err);
        alert("Failed to place order.");
      }
    };

    return {
      step,
      orderPlaced,
      cartItems,
      shipping,
      paymentMethod,
      card,
      v$,
      totalPrice,
      paymentTouched,
      goToPayment,
      confirmPayment,
      placeOrder,
    };
  },
};
</script>


<style scoped>
.checkout-container {
  max-width: 600px;
  margin: 110px auto 40px auto;
  padding: 30px 40px;
  background: #fff;
  color: #000;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  border: 1px solid #000;
  font-weight: 200;
}

.step-section h3 {
  font-weight: 400;
  font-size: 20px;
  margin-top: -8px;
}

.step-section price {
  font-weight: 400;
  font-size: 20px;
  margin-top: -8px;
}
.step-section-label {
  font-weight: 200;
  font-size: 10px;
}

.steps {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}
.steps span {
  flex: 1;
  text-align: center;
  font-weight: 600;
  color: #484545;
  padding: 8px;
  border-bottom: 2px solid #3d3535;
}
.steps span.active {
  color: #b70707;
  border-color: #6b0707;
}

.step-section {
  animation: fadeIn 0.4s ease-in-out;
}
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.cart-item {
  display: flex;
  margin-bottom: 15px;
  background: #fff;
  border-radius: 8px;
  padding: 10px;
  box-shadow: 0 1px 4px rgba(31, 22, 51, 0.68);
}
.cart-item img {
  width: 80px;
  height: 80px;
  border-radius: 10px;
  object-fit: cover;
  margin-right: 15px;
}
.details p {
  margin: 5px 0;
  font-weight: 300;
}

.form-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}

.form-group label {
  width: auto;
  margin-bottom: 5px;
  font-weight: 600;
}
.shipping-method-group {
  margin-top: 10px;
  display: flex;
  gap: 30px; /* space between options */
}

.shipping-method-group label {
  display: flex;
  align-items: center;
  cursor: pointer;
  font-weight: 500;
  font-size: 16px;
  user-select: none;
}

.shipping-method-group input[type="radio"] {
  margin-right: 8px;
  width: 18px;
  height: 18px;
  accent-color: #007bff; /* nice blue for checked radio */
}
/* nice blue color for checked state */

.error-msg {
  color: #d93025; /* red color */
  font-size: 14px;
  margin-top: 5px;
}

input,
select {
  width: 100%;
  padding: 6px 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-sizing: border-box;
}

.button-group {
  display: flex;
  justify-content: space-between;
  margin-top: 1.5rem;
}

.button-group button {
  min-width: 120px;
  padding: 10px 15px;
  font-size: 1rem;
}

button {
  background: #504e4e;
  color: #fff;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

button:hover {
  background: #838282;
}

.total {
  font-weight: bold;
  font-size: 18px;
  margin-top: 10px;
}

.success-message {
  background: #e0f9e5;
  color: #1b7f2c;
  padding: 15px;
  border: 1px solid #a2d5a6;
  border-radius: 6px;
  font-weight: bold;
  margin: 20px 0;
  text-align: center;
}

.error {
  color: red;
  font-size: 14px;
  margin-top: 3px;
  display: block;
}

.confirmation-section {
  background: #fafafa;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.confirmation-details {
  margin-bottom: 15px;
  padding: 10px 15px;
  background: white;
  border-radius: 6px;
  border: 1px solid #ddd;
}

.confirmation-details h4 {
  margin-bottom: 8px;
  color: #300202;
  font-weight: 700;
}

.confirmation-details p {
  margin: 4px 0;
  font-size: 16px;
}

.total {
  font-size: 18px;
  font-weight: 500;
  margin: 20px 0 15px;
  color: black;
}
</style>
