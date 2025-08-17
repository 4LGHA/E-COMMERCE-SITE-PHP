import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Add CSRF token to all requests
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Configure axios interceptors for better error handling
window.axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response) {
            // Handle different HTTP status codes
            switch (error.response.status) {
                case 401:
                    // Unauthorized - redirect to login
                    window.location.href = '/login';
                    break;
                case 403:
                    // Forbidden
                    if (window.platformUtils) {
                        window.platformUtils.showToast('You do not have permission to perform this action.', 'error');
                    }
                    break;
                case 419:
                    // CSRF token mismatch
                    if (window.platformUtils) {
                        window.platformUtils.showToast('Session expired. Please refresh the page.', 'warning');
                    }
                    break;
                case 422:
                    // Validation errors
                    if (error.response.data.errors) {
                        const firstError = Object.values(error.response.data.errors)[0][0];
                        if (window.platformUtils) {
                            window.platformUtils.showToast(firstError, 'error');
                        }
                    }
                    break;
                case 500:
                    // Server error
                    if (window.platformUtils) {
                        window.platformUtils.showToast('An internal server error occurred. Please try again.', 'error');
                    }
                    break;
                default:
                    // Other errors
                    if (window.platformUtils) {
                        window.platformUtils.showToast('An error occurred. Please try again.', 'error');
                    }
            }
        } else if (error.request) {
            // Network error
            if (window.platformUtils) {
                window.platformUtils.showToast('Network error. Please check your connection.', 'error');
            }
        }
        
        return Promise.reject(error);
    }
);

// Echo configuration for real-time features (optional)
// Uncomment and configure if you want to use Laravel Echo with Pusher
/*
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    wsHost: import.meta.env.VITE_PUSHER_HOST ? import.meta.env.VITE_PUSHER_HOST : `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher-channels.com`,
    wsPort: import.meta.env.VITE_PUSHER_PORT ?? 80,
    wssPort: import.meta.env.VITE_PUSHER_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});
*/
