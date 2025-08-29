<template>
  <div class="page-wrapper">
    <div class="auth-page">
      <h1 class="title">Create Account</h1>
      <p class="subtitle">Join our community</p>

      <form @submit.prevent="handleRegister" class="auth-form">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" v-model="form.name" placeholder="Your name" />
          <span class="field-error" v-if="v$.name.$error">
            <span v-for="error in v$.name.$errors" :key="error.$uid">{{ error.$message }}</span>
          </span>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" v-model="form.email" placeholder="you@example.com" />
          <span class="field-error" v-if="v$.email.$error">
            <span v-for="error in v$.email.$errors" :key="error.$uid">{{ error.$message }}</span>
          </span>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" v-model="form.password" placeholder="••••••" />
          <span class="field-error" v-if="v$.password.$error">
            <span v-for="error in v$.password.$errors" :key="error.$uid">{{ error.$message }}</span>
          </span>
        </div>

        <div class="form-group">
          <label for="password_confirmation">Confirm Password</label>
          <input type="password" id="password_confirmation" v-model="form.password_confirmation" placeholder="••••••" />
          <span class="field-error" v-if="v$.password_confirmation.$error">
            <span v-for="error in v$.password_confirmation.$errors" :key="error.$uid">{{ error.$message }}</span>
          </span>
        </div>

        <button type="submit" class="btn-primary">Register</button>
      </form>

      <p class="toggle-text">
        Already have an account?
        <router-link to="/login" class="link">Login here</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed } from 'vue'
import { useRouter } from 'vue-router'
import useVuelidate from '@vuelidate/core'
import { required, email, minLength, sameAs } from '@vuelidate/validators'
import axios from 'axios'

const router = useRouter()

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const rules = computed(() => ({
  name: { required },
  email: { required, email },
  password: { required, minLength: minLength(6) },
  password_confirmation: { required, sameAsPassword: sameAs(form.password) }
}))

const v$ = useVuelidate(rules, form)

const handleRegister = async () => {
  const isValid = await v$.value.$validate()
  if (!isValid) return

  try {
    const { data } = await axios.post('/api/register', { ...form })

    // Save token, user, and roles from backend
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
    localStorage.setItem('roles', JSON.stringify(data.user.roles || []))

    // Set default authorization header
    axios.defaults.headers.common['Authorization'] = `Bearer ${data.token}`

    // Redirect based on role
    const roles = data.user.roles || []
    if (roles.includes('admin')) {
      router.push('/admin')
    } else {
      router.push('/home')
    }

  } catch (err) {
    alert(err.response?.data?.message || 'Registration failed, please try again')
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
  border-color: 2px solid #0e0c0c;
  box-shadow: 0 12px 24px rgba(18, 17, 18, 0.3);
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
.success {
  color: #388e3c;
  font-weight: 600;
  margin-top: 14px;
  font-size: 1rem;
  text-align: center;
}
.field-error {
  color: #b71c1c;
  font-size: 0.9rem;
  margin-top: 5px;
  font-weight: 500;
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
