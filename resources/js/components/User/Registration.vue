<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});
const page = usePage();
const result = computed(() => page.props.flash?.result);

const submit = async () => {
    form.processing = true;
    form.clearErrors();
     form.post('/register-api', {
        preserveScroll: true,
        onFinish: () => form.reset('password', 'password_confirmation'),

        onSuccess: (page) => {
             console.log('Регистрация успешна, результат:', result.value);
        },
        onError: (errors) => {
            // Здесь будут ваши ошибки: { email: "Неверный логин..." }
            console.log("Произошла ошибка:", errors);
        }
     });
     
};
</script>

<template>
    <div class="register-card">        
        <div class="header">
            <h3>Sign Up</h3>          
        </div>
        <form @submit.prevent="submit">       
        <div>
            <label for="email">Email</label>
            <input v-model="form.email" type="email" id="email" name="email" autocomplete="username"/>            
            <div v-if="form.errors.email" style="color: red">{{ form.errors.email }}</div>
            <div><i>will be used for restore password</i></div>
        </div>

        <div>
            <label for="password">Password</label>
            <input v-model="form.password" type="password" id="password" autocomplete="new-password"/>
            <div v-if="form.errors.password" style="color: red">{{ form.errors.password }}</div>
        </div>

        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input v-model="form.password_confirmation" type="password" id="password_confirmation" autocomplete="new-password"/>
        </div>
        <div class="form-actions">
        <button type="submit" :disabled="form.processing" class="btn btn-primary">
            {{ form.processing ? 'Registering...' : 'Create account' }}
        </button>
        </div>        
    </form>
    </div>
        
    
</template>
<style scoped>
.register-card {    
    padding: 24px;        
    max-width: 380px;
    width: 100%;    
}
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.header h3 { margin: 0; font-size: 1.25rem; color: #111827; }
.form-group { margin-bottom: 16px; }
label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.875rem; color: #374151; }

input[type="email"], input[name="name"],
input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 0.875rem;
    background-color: light-dark(rgb(232, 240, 254), rgba(70, 90, 126, 0.4)) !important;
}

</style>