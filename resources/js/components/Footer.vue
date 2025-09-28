<template>
  <footer class="footer">
    <div class="footer-container">

<div class="footer-section">
  <h4>{{ $t("Shop Categories") }}</h4>
  <ul>
    <li><router-link to="/" exact-active-class="active">{{ $t('Home') }}</router-link></li>
    <li><router-link to="/newarrivals">{{ $t('New Arrivals') }}</router-link></li>
    <li><router-link to="/dresses">{{ $t('Dresses') }}</router-link></li>
    <li><router-link to="/accessories">{{ $t('Accessories') }}</router-link></li>
    <li><router-link to="/shoes">{{ $t('Shoes') }}</router-link></li>
    <li><router-link to="/bags">{{ $t('Bags') }}</router-link></li>
    <li><router-link to="/sale">{{ $t('Sale') }}</router-link></li>
    <li><router-link to="/review">{{ $t('Review') }}</router-link></li>
  </ul>
</div>

      <div class="footer-section">
        <h4>Shopping Tools</h4>
        <ul>
          <li>My Wish List</li>
          <li>My Account</li>
          <li>Size Chart</li>
          <li>Gift Cards</li>
        </ul>
      </div>

      <!-- Customer Service -->
      <div class="footer-section">
        <h4>Customer Service</h4>
        <ul>
          <li>Contact Us</li>
          <li>Return Policy</li>
          <li>Payment Options</li>
          <li>Shipping Policy</li>
          <li>Gift Card FAQs</li>

        </ul>
      </div>

      <div class="footer-section">
        <h4>About Fashion</h4>
        <ul>
          <li>Our Story</li>
          <li>Store Locator</li>
          <li>Model With Us</li>
        </ul>
      </div>

      <div class="footer-newsletter">
        <h4>Want 10% off your first order?</h4>
        <p>JOIN OUR NEWSLETTER<br />See exclusive offers and new trends.</p>
        <form @submit.prevent="subscribeNewsletter" class="newsletter-form">
          <input v-model="subscriberEmail" type="email" placeholder="Your Email Address" required/>
          <button type="submit">Subscribe</button>
        </form>
        <p v-if="newsletterMessage" class="newsletter-message">
          {{ newsletterMessage }}
        </p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>abc@gmail.com</p>
      <p>Copyright © 2025 Eclipse. All Rights Reserved. Ships within Canada only.</p>
      <div class="social-links">
        <a href="#" aria-label="Facebook" target="_blank" rel="noopener">FB</a>
        <a href="#" aria-label="Twitter" target="_blank" rel="noopener">TW</a>
        <a href="#" aria-label="Instagram" target="_blank" rel="noopener">IG</a>
        <a href="#" aria-label="Pinterest" target="_blank" rel="noopener">PT</a>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: "Footer",
  data() {
    return {
      subscriberEmail: "",
      newsletterMessage: "",
    };
  },
  methods: {
   subscribeNewsletter() {
  if (!this.subscriberEmail) {
    this.newsletterMessage = "Please enter your email.";
    return;
  }

  axios.post('/api/newsletter', { email: this.subscriberEmail })
    .then(() => {
      this.newsletterMessage = `Thank you for subscribing, ${this.subscriberEmail}!`;
      this.subscriberEmail = '';
    })
    .catch(err => {
      if (err.response && err.response.status === 422) {
        this.newsletterMessage = 'This email is already subscribed.';
      } else {
        this.newsletterMessage = 'Something went wrong, please try again.';
      }
    });
}
  },
};
</script>

<style scoped>
.footer {
  background-color: #000;
  color: #fff;
  padding: 40px 20px 20px;
  font-family: 'Poppins', sans-serif;
  font-weight: 300;
  font-size: 14px;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto 40px;
  justify-content: space-between;
}

.footer-section {
  flex: 1 1 180px;
  min-width: 150px;
}

.footer-section h4 {
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 1.2px;
}

.footer-section ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-section ul li {
  margin-bottom: 8px;
  cursor: pointer;
  transition: color 0.25s;
    color: white;
  text-decoration: none;
  font-weight: 300;
}

.footer-section ul li:hover {
  color: #ccc;
}
.footer-section  :deep(.link a){
  color: white;
  text-decoration: none;
  font-weight: 300;
  transition: color 0.25s;
}

.footer-section :deep(.link a):hover {
  color: #ccc;
}


.footer-newsletter {
  flex: 1 1 300px;
  min-width: 280px;
}

.footer-newsletter h4 {
  font-weight: 600;
  margin-bottom: 8px;
  text-transform: uppercase;
}

.footer-newsletter p {
  margin: 0 0 16px 0;
  line-height: 1.4;
  font-weight: 400;
}

.newsletter-form {
  display: flex;
  gap: 10px;
}

.newsletter-form input[type="email"] {
  flex: 1;
  padding: 10px 14px;
  border-radius: 4px;
  border: none;
  font-size: 14px;
  color: #000;
  outline: none;
}

.newsletter-form button {
  background: #fff;
  color: #000;
  font-weight: 600;
  border: none;
  padding: 10px 16px;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.25s ease;
}

.newsletter-form button:hover {
  background-color: #ddd;
}

.newsletter-message {
  margin-top: 10px;
  color: #ccc;
  font-style: italic;
}

.footer-bottom {
  border-top: 1px solid #222;
  padding-top: 18px;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
  font-size: 13px;
  color: #aaa;
}

.footer-bottom p {
  margin: 4px 0;
}

.social-links {
  margin-top: 8px;
}

.social-links a {
  display: inline-block;
  margin: 0 10px;
  color: #fff;
  font-weight: 700;
  text-decoration: none;
  font-size: 14px;
  border: 1.5px solid #fff;
  border-radius: 4px;
  padding: 4px 8px;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.social-links a:hover {
  background-color: #fff;
  color: #000;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    gap: 30px;
  }

  .footer-section,
  .footer-newsletter {
    min-width: 100%;
  }
}
</style>
