import './bootstrap';
import 'bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';

import { createApp } from 'vue';
import ExampleComponent from './Components/ExampleComponent.vue';

const app = createApp({});
app.component('example-component', ExampleComponent);
app.mount('#app');

AOS.init();
