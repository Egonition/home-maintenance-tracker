// Start the Vue application and connect its shared styles and router.

import './assets/main.css'

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

// Create the application using App.vue as the root component.
const app = createApp(App)

// Enable page navigation before displaying the application.
app.use(router)
// Display the application inside the app element in index.html.
app.mount('#app')
