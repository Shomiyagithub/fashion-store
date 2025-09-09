import './bootstrap';
import { createApp } from 'vue'
import App from './App.vue'
import router from './router/router'
import i18n from './i18n'

import { BButton, BModal, BDropdown } from 'bootstrap-vue-next'
import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css'
import 'bootstrap-icons/font/bootstrap-icons.css';

import '@fortawesome/fontawesome-free/css/all.css'
import '@fortawesome/fontawesome-free/js/all.js'
import '@fortawesome/fontawesome-free/css/all.min.css'

// Import Toastification
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

const app = createApp(App)

// Register components globally
app.component('BButton', BButton)
app.component('BModal', BModal)
app.component('BDropdown', BDropdown)

// Use plugins
app.use(router)
app.use(i18n)

// Register Toastification globally**
app.use(Toast, {
  position: "top-right",
  timeout: 3000,
  closeOnClick: true,
  pauseOnHover: true,
  draggable: true
});

app.mount('#app')
