<template>
  <v-card width="400" elevation="8">
    <v-card-title class="text-h5 text-center">Register</v-card-title>
    <v-card-text>
      <v-form @submit.prevent="submitForm" ref="form">
        <v-text-field v-model="name" label="Name" prepend-inner-icon="mdi-account" required />
        <v-text-field v-model="email" label="Email" type="email" prepend-inner-icon="mdi-email" required />
        <v-text-field v-model="password" label="Password" type="password" prepend-inner-icon="mdi-lock" required />
        <v-btn :loading="loading" type="submit" color="red" block class="mt-4">Register</v-btn>
        <v-alert v-if="message" :type="alertType" class="mt-3" density="compact">
          {{ message }}
        </v-alert>
      </v-form>
    </v-card-text>
  </v-card>
</template>

<script setup>
//RegisterForm.vue
import { ref } from 'vue';

const name = ref('');
const email = ref('');
const password = ref('');
const message = ref('');
const alertType = ref('error');
const loading = ref(false);

function submitForm() {
  message.value = '';
  if (!name.value || !email.value || !password.value) {
    alertType.value = 'error';
    message.value = 'Please fill in all fields.';
    return;
  }
  loading.value = true;
  setTimeout(() => {
    alertType.value = 'success';
    message.value = 'Registration successful!';
    loading.value = false;
  }, 800);
}
</script>
