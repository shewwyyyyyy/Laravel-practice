
<template>
  <v-card width="400" elevation="8">
    <v-card-title class="text-h5 text-center">Login</v-card-title>
    <v-card-text>
      <v-form @submit.prevent="submitForm" ref="form">
        <v-text-field
          v-model="email"
          label="Email"
          type="email"
          prepend-inner-icon="mdi-email"
          required
        ></v-text-field>
        <v-text-field
          v-model="password"
          label="Password"
          type="password"
          prepend-inner-icon="mdi-lock"
          required
        ></v-text-field>
        <v-btn :loading="loading" type="submit" color="primary" block class="mt-4">Login</v-btn>
        <v-alert v-if="message" :type="alertType" class="mt-3" density="compact">
          {{ message }}
        </v-alert>
      </v-form>
    </v-card-text>
  </v-card>
</template>

<script setup>
import { ref } from 'vue';

const email = ref('');
const password = ref('');
const message = ref('');
const alertType = ref('error');
const loading = ref(false);

function submitForm() {
  message.value = '';
  if (!email.value || !password.value) {
    alertType.value = 'error';
    message.value = 'Please fill in all fields.';
    return;
  }
  loading.value = true;
  setTimeout(() => {
    if (email.value === 'user@example.com' && password.value === 'password') {
      alertType.value = 'success';
      message.value = 'Login successful!';
    } else {
      alertType.value = 'error';
      message.value = 'Invalid credentials.';
    }
    loading.value = false;
  }, 800);
}
</script>

<style scoped>
/* Vuetify handles most styling. Add custom styles here if needed. */
</style>
