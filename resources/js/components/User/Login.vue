<script lang="ts" setup>
import { useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { computed,ref } from 'vue';
const page = usePage();
const status = computed(() => page.props.flash?.status);
const resetStatus = ref(null);

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const resetForm = useForm({
    email: '',    
});

const submit= async ()  => {
    loginForm.processing = true;
    loginForm.clearErrors();
    try {
        // Отправляем обычный AJAX запрос
        const response = await axios.post('/login-api', loginForm.data());
        console.log("Ответ от сервера:", response);
        window.location.reload();
    } catch (error) {
        console.log("Error:", error);
        // Axios поймает 422 ошибку здесь
        if (error.response?.status === 422) {
            loginForm.setError(error.response.data.errors);
        }
    } finally {
        loginForm.processing = false;
    }

};
const resetPassword=async ()=>{
    resetForm.processing = true;
    resetForm.clearErrors();    

    try {
        // Отправляем обычный AJAX запрос
        const response = await axios.post('/reset-password-api', resetForm.data());
        console.log("Ответ от сервера:", response);
        if(response.status===200){
            // Показываем сообщение об успехе
            resetStatus.value = response.data.message || 'Email sent';
            loginForm.reset(); // Очищаем форму
        }
       // window.location.reload();
    } catch (error) {
        console.log("Error:", error);
        // Axios поймает 422 ошибку здесь
        if (error.response?.status === 422) {
            resetForm.setError(error.response.data.errors);
        }
    } finally {
        resetForm.processing = false;
    }
    
};

// Initialize the Inertia form helper

// Submit handler

</script>
<script lang="ts">

export default {
    props:['role', 'auth'],
    data(){
       
        return {
            showForm:"login"
        };
    },
    

     

        
 

    components: {
   
    },

    mounted() {
       
    }
}
</script>
<template>    
    <div class="login-card" v-if="showForm=='reset'">
        <div class="header" >
            <h3>Reset Password</h3>          
        </div>
        <div v-if="resetStatus" style="color: green; margin-bottom: 1rem;">
            {{ resetStatus }} <!-- Тут будет текст "Ссылка отправлена на почту" -->
        </div>
        <form @submit.prevent="resetPassword" v-if="!resetStatus">
            <!-- Email Field -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    id="email"
                    v-model="resetForm.email" 
                    type="email" 
                    placeholder=""
                     autocomplete="username"
                     />
                <span v-if="resetForm.errors.email" class="error-msg">
                    {{ resetForm.errors.email }}
                </span>
            </div>
            <div class="form-actions">
                <button type="submit" :disabled="resetForm.processing" class="btn-primary">
                    {{ resetForm.processing ? 'Sending...' : 'Send Reset Link' }}
                </button>                               
                <a href="javascript://"  @click="showForm='login'">Login</a> 
            </div>
        </form>
    </div>
    <div class="login-card" v-if="showForm=='login'">
        <div class="header" >
            <h3>Sign In</h3>          
        </div>
        
        <form @submit.prevent="submit">
            <!-- Email Field -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    id="email"
                    v-model="loginForm.email" 
                    type="email" 
                    placeholder="name@example.com"
                    :class="{ 'input-error': loginForm.errors.email }"
                    autocomplete="username"
                />
                <span v-if="loginForm.errors.email" class="error-msg">
                    {{ loginForm.errors.email }}
                </span>
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    id="password"
                    v-model="loginForm.password" 
                    type="password" 
                    placeholder="••••••••"
                    :class="{ 'input-error': loginForm.errors.password }"
                    autocomplete="current-password"
                />
                <span v-if="loginForm.errors.password" class="error-msg">
                    {{ loginForm.errors.password }}
                </span>
            </div>

            <!-- Remember Me -->
            <div class="form-options">
                <label class="checkbox-label">
                    <input type="checkbox" v-model="loginForm.remember" />
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" :disabled="loginForm.processing" class="btn-primary">
                    {{ loginForm.processing ? 'Signing in...' : 'Sign In' }}
                </button>                               
                <a href="javascript://" @click="showForm='reset'">Forget your password?</a> 
            </div>
        </form>
    </div>
</template>

<style scoped>
.login-card {    
    padding: 24px;        
    max-width: 380px;
    width: 100%;
}

.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.header h3 { margin: 0; font-size: 1.25rem; color: #111827; }


.form-group { margin-bottom: 16px; }
label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.875rem; color: #374151; }

input[type="email"], 
input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 0.875rem;
}

.input-error { border-color: #ef4444 !important; outline-color: #ef4444; }
.error-msg { color: #ef4444; font-size: 0.75rem; margin-top: 4px; display: block; }

.form-options { margin-bottom: 20px; }
.checkbox-label { display: flex; align-items: center; gap: 8px; font-size: 0.875rem; color: #4b5563; cursor: pointer; }


</style>