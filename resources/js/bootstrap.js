import axios from 'axios';
window.axios = axios;

// Asegura encabezado estándar
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Lee CSRF del meta y usa X-CSRF-TOKEN explícitamente
const tokenEl = document.querySelector('meta[name="csrf-token"]');
if (tokenEl) {
  const token = tokenEl.getAttribute('content');
  if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
  }
}

// Evita que Axios use automáticamente la cookie XSRF-TOKEN
window.axios.defaults.xsrfCookieName = '_NO_XSRF_COOKIE_';
window.axios.defaults.xsrfHeaderName = 'X-No-XSRF';

// Opcional: si el servidor devuelve 419, recarga suave
window.axios.interceptors.response.use(
  (resp) => resp,
  (error) => {
    if (error?.response?.status === 419) {
      alert('Tu sesión fue actualizada. Recarga para continuar.');
      window.location.reload();
    }
    return Promise.reject(error);
  }
);

// Envolver fetch para anexar X-CSRF-TOKEN en métodos mutantes
const nativeFetch = window.fetch?.bind(window);
if (nativeFetch && tokenEl) {
  const token = tokenEl.getAttribute('content');
  window.fetch = (input, init = {}) => {
    const method = (init.method || 'GET').toUpperCase();
    if (['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)) {
      init.headers = new Headers(init.headers || {});
      if (token && !init.headers.has('X-CSRF-TOKEN')) {
        init.headers.set('X-CSRF-TOKEN', token);
      }
      if (!init.headers.has('X-Requested-With')) {
        init.headers.set('X-Requested-With', 'XMLHttpRequest');
      }
    }
    return nativeFetch(input, init);
  };
}
