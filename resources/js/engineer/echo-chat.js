import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

export function createEngineerEcho(csrfToken) {
    const key = import.meta.env.VITE_REVERB_APP_KEY;
    if (!key) return null;

    const host = import.meta.env.VITE_REVERB_HOST || window.location.hostname;
    const scheme = (import.meta.env.VITE_REVERB_SCHEME || (window.location.protocol === 'https:' ? 'https' : 'http')).toLowerCase();
    const isHttps = scheme === 'https';
    const port = Number(import.meta.env.VITE_REVERB_PORT || (isHttps ? 443 : 8080));

    return new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: host,
        wsPort: port,
        wssPort: port,
        forceTLS: isHttps,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        withCredentials: true,
        auth: {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        },
    });
}