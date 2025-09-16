<template>
	<v-app>
		<Navbar />
		<v-main>
			<v-container class="d-flex align-center justify-center" style="height: 100vh;">
				<LoginForm />
			</v-container>
		</v-main>
	</v-app>
</template>

<script setup>
import Navbar from './components/Navbar.vue';
import LoginForm from './components/LoginForm.vue';
</script>

 