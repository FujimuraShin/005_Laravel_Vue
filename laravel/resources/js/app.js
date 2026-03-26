import './bootstrap';

import { createApp } from 'vue';
import CustomerList from './components/CustomerList.vue'
import 'bootstrap/dist/css/bootstrap.min.css'

createApp(CustomerList).mount('#app')