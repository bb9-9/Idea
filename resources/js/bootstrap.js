import axios from 'axios'
import alpinejs from 'alpinejs'
import alpine from "alpinejs/src/alpine.js";
window.axios = axios
window.Alpine = alpine;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
alpine.start()
