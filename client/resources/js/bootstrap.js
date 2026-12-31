import Constants from '../../../shared-constants/index.js';
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common[Constants.HTTP_AJAX_HEADER] = Constants.HTTP_AJAX_VALUE;
