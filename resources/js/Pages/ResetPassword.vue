<script setup>
import { useForm } from "@inertiajs/vue3";
import Header from '../components/Header.vue';
import axios from 'axios';
import { ref } from 'vue';
const props = defineProps({
  token: String,
  email: String,
});
const resetStatus = ref(null);
const form = useForm({
  token: props.token,
  email: props.email || "", // Email подставится автоматически из ссылки
  password: "",
  password_confirmation: "",
});

const submit = async () => {
  // Отправляем данные на ваш контроллер сброса (POST)
    form.processing = true;
    form.clearErrors();    

    try {
        // Отправляем обычный AJAX запрос
        const response = await axios.post('/change-password-api', form.data());
        console.log("Ответ от сервера:", response);
        if(response.status===200){
            // Показываем сообщение об успехе
            resetStatus.value = response.data.message || 'Password changed successfully';
            form.reset(); // Очищаем форму
            setTimeout(() => {
                window.location.href = '/'; // Редирект на главную или страницу входа
            }, 1000);
        }
       // window.location.reload();
    } catch (error) {
        console.log("Error:", error);
        // Axios поймает 422 ошибку здесь
        if (error.response?.status === 422) {
            form.setError(error.response.data.errors);
        }
    } finally {
        form.processing = false;
    }

  form.post("/change-password-api", {
    onFinish: () => {
        form.reset("password", "password_confirmation")
    },
  });
};
</script>

<template>
  <Header title="WebLab - The growers home" :role="role" :auth="auth"></Header>
  <br />
  <div class="definition main-div">
    <div class="reset-card">
      <h3>Choose a new password</h3>
        <div v-if="resetStatus" style="color: green; margin-bottom: 1rem;">
            {{ resetStatus }} 
        </div>
      <form @submit.prevent="submit" v-if="!resetStatus" >
        <input type="hidden" v-model="form.token" />

        <div class="form-group">
          <label>Email</label>
          <input v-model="form.email" type="email" readonly class="disabled-input" />
          <div v-if="form.errors.email" style="color: red">{{ form.errors.email }}</div>
        </div>

        <div class="form-group">
          <label>New Password</label>
          <input v-model="form.password" type="password" />
          <div v-if="form.errors.password" style="color: red">
            {{ form.errors.password }}
          </div>
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input v-model="form.password_confirmation" type="password" />
        </div>
         <div class="form-actions">
            <button type="submit" :disabled="form.processing"  class="btn-primary">Update Password</button>
        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
.disabled-input {
  background: #f3f4f6;
  cursor: not-allowed;
}
 .definition{    
    display:block!important;
    text-align: left;
        
}
input[type="password"],input[type="email"]  {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 0.875rem;
}

    
</style>
