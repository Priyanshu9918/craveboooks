import { ref } from 'vue';
import { api } from './api';

export const currentUser = ref(null);

let sessionChecked = false;
let sessionRequest;

export async function restoreSession() {
    if (sessionChecked) {
        return currentUser.value;
    }

    sessionRequest ??= api.get('/auth/me').then((response) => {
        currentUser.value = response.data.data;
        return currentUser.value;
    }).catch(() => {
        currentUser.value = null;
        return null;
    }).finally(() => {
        sessionChecked = true;
        sessionRequest = undefined;
    });

    return sessionRequest;
}

export async function signIn(credentials) {
    const response = await api.post('/auth/login', credentials);
    currentUser.value = response.data.data;
    sessionChecked = true;

    return currentUser.value;
}

export async function registerAuthor(details) {
    const response = await api.post('/auth/register', details);
    currentUser.value = response.data.data;
    sessionChecked = true;

    return currentUser.value;
}

export async function signOut() {
    try {
        await api.post('/auth/logout');
    } finally {
        currentUser.value = null;
        sessionChecked = true;
    }
}

export function dashboardRoute(user = currentUser.value) {
    return user?.role === 'admin' ? { name: 'admin.dashboard' } : { name: 'author.dashboard' };
}
