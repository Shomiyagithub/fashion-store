<template>
  <div class="page-wrapper">
    <div class="auth-page">
      <h1 class="title">Welcome Back</h1>
      <p class="subtitle">Login to your account</p>

      <form @submit.prevent="handleLogin" class="auth-form">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" v-model="form.email" placeholder="you@example.com" />
          <span class="field-error" v-if="errors.email">{{ errors.email }}</span>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" v-model="form.password" placeholder="••••••" />
          <span class="field-error" v-if="errors.password">{{ errors.password }}</span>
        </div>

        <button type="submit" class="btn-primary">Login</button>
      </form>

      <p class="toggle-text">
        Don't have an account?
        <router-link to="/register" class="link">Sign up here</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

const form = reactive({
  email: '',
  password: ''
})

const errors = reactive({
  email: '',
  password: ''
})

const handleLogin = async () => {
  // Reset errors
  errors.email = ''
  errors.password = ''

  let valid = true
  if (!form.email) {
    errors.email = 'Email is required'
    valid = false
  } else if (!/\S+@\S+\.\S+/.test(form.email)) {
    errors.email = 'Invalid email format'
    valid = false
  }

  if (!form.password) {
    errors.password = 'Password is required'
    valid = false
  }

  if (!valid) return

  try {
    const { data } = await axios.post('/api/login', form)

    // Save token, user, and roles
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
    localStorage.setItem('roles', JSON.stringify(data.user.roles || []))

    // Set default authorization header
    axios.defaults.headers.common['Authorization'] = `Bearer ${data.token}`

    // Redirect using API's redirect path
    router.push(data.redirect)

  } catch (err) {
    if (err.response?.status === 401) {
      alert('Invalid email or password')
    } else {
      alert(err.response?.data?.message || 'Login failed, please try again')
    }
  }
}


</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

.page-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  background: white;
  padding: 20px;
  font-family: 'Roboto', sans-serif;
}

.auth-page {
  background: white;
  max-width: 400px;
  width: 100%;
  padding: 35px 30px;
  border-radius: 20px;
  box-shadow: 0 12px 24px rgba(18, 17, 18, 0.3);
  text-align: center;
  margin-top: 80px;
}

.title {
  font-size: 2.8rem;
  color: black;
  margin-bottom: 8px;
  font-weight: 700;
  letter-spacing: 1.5px;
}

.subtitle {
  font-size: 1.1rem;
  color: #1f1b1c;
  margin-bottom: 25px;
  font-weight: 500;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
  text-align: left;
}

.form-group {
  display: flex;
  flex-direction: column;
}

label {
  font-weight: 600;
  margin-bottom: 6px;
  color: #0b0a0b;
  font-size: 1rem;
}

input {
  padding: 12px 15px;
  font-size: 1rem;
  border: 1px solid #0e0c0c;
  border-radius: 14px;
  background-color: white;
  color: #0b0909;
  font-weight: 500;
}

input::placeholder {
  color: #a09d9d;
}

input:focus {
  outline: none;
  border-color: #0e0c0c;
  box-shadow: 0 12px 24px rgba(18, 17, 18, 0.3);
}

.field-error {
  color: #b71c1c;
  font-size: 0.9rem;
  margin-top: 5px;
  font-weight: 500;
}

.btn-primary {
  background-color: rgb(48, 47, 46);
  color: white;
  font-weight: 700;
  padding: 14px 0;
  border: none;
  border-radius: 40px;
  font-size: 1.2rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
  box-shadow: 0 12px 24px rgba(18, 17, 18, 0.3);
}

.btn-primary:hover {
  background-color: #555253;
  box-shadow: 0 6px 15px #555253;
}

.toggle-text {
  margin-top: 30px;
  font-size: 1rem;
  color: #1f1e1e;
  text-align: center;
}

.link {
  color: #e00b27;
  font-weight: 700;
  text-decoration: none;
  margin-left: 5px;
}

.link:hover {
  text-decoration: underline;
}
</style>
