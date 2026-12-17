import axios from 'axios';

const csrfClient = axios.create({
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
});

export const api = axios.create({
    baseURL: '/api/v1',
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
});

let csrfReady = false;
let csrfRequest;

api.interceptors.request.use(async (config) => {
    const method = (config.method ?? 'get').toLowerCase();
    const isMutation = ['post', 'put', 'patch', 'delete'].includes(method);

    if (isMutation && !csrfReady) {
        csrfRequest ??= csrfClient.get('/sanctum/csrf-cookie').then(() => {
            csrfReady = true;
        }).finally(() => {
            csrfRequest = undefined;
        });

        await csrfRequest;
    }

    return config;
});

api.interceptors.response.use(undefined, (error) => {
    if (error.response?.status === 419) {
        csrfReady = false;
    }

    return Promise.reject(error);
});
