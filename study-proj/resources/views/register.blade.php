<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <!-- Vuetify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@3.6.7/dist/vuetify.min.css" rel="stylesheet">
    <!-- Material Design Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    <!-- Vue 3 -->
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.prod.js"></script>
    <!-- Vuetify JS -->
    <script src="https://cdn.jsdelivr.net/npm/vuetify@3.6.7/dist/vuetify.min.js"></script>
</head>
<body>
    <div id="app">
        <v-app>
            <v-app-bar color="red" dark>
                <v-app-bar-title>Study Project</v-app-bar-title>
                <v-spacer></v-spacer>
                <v-btn href="/" variant="text" color="white">Home</v-btn>
                <v-btn href="/login" variant="text" color="white">Login</v-btn>
                <v-menu transition="scale-transition" location="bottom end">
                    <template #activator="{ props }">
                        <v-btn v-bind="props" icon color="white">
                            <v-icon>mdi-account-circle</v-icon>
                        </v-btn>
                    </template>
                    <v-list>
                        <v-list-item href="/profile">
                            <v-list-item-title>Profile</v-list-item-title>
                        </v-list-item>
                        <v-list-item href="/logout">
                            <v-list-item-title>Logout</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </v-app-bar>
            <v-main>
                <v-container class="d-flex align-center justify-center" style="height: 100vh;">
                    <v-card width="400" elevation="8">
                        <v-card-title class="text-h5 text-center">Register</v-card-title>
                        <v-card-text>
                            <v-form @submit.prevent="submitForm" ref="form">
                                <v-text-field v-model="name" label="Name" prepend-inner-icon="mdi-account" required></v-text-field>
                                <v-text-field v-model="email" label="Email" type="email" prepend-inner-icon="mdi-email" required></v-text-field>
                                <v-text-field v-model="password" label="Password" type="password" prepend-inner-icon="mdi-lock" required></v-text-field>
                                <v-btn :loading="loading" type="submit" color="red" block class="mt-4">Register</v-btn>
                                <v-alert v-if="message" :type="alertType" class="mt-3" density="compact">
                                    @{{ message }}
                                </v-alert>
                            </v-form>
                        </v-card-text>
                    </v-card>
                </v-container>
            </v-main>
        </v-app>
    </div>
    <script type="module">
        const { createApp, ref } = Vue;
        const { createVuetify } = Vuetify;

        createApp({
            setup() {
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

                return { name, email, password, message, alertType, loading, submitForm };
            }
        })
        .use(createVuetify())
        .mount('#app');
    </script>
</body>
</html>
