<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { dashboardRoute, signIn } from '../../auth';
import { firstError } from '../../lib/presentation';

const route = useRoute();
const router = useRouter();
const form = reactive({ email: '', password: '' });
const busy = ref(false);
const error = ref('');

function fillDemoCredentials(role) {
    const credentials = role === 'admin'
        ? { email: 'admin@cravebooks.test', password: 'AdminBooks123!' }
        : { email: 'maya@cravebooks.test', password: 'AuthorBooks123!' };

    Object.assign(form, credentials);
    error.value = '';
}

async function submit() {
    busy.value = true;
    error.value = '';

    try {
        const user = await signIn(form);
        const redirect = typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/') && !route.query.redirect.startsWith('//')
            ? route.query.redirect
            : dashboardRoute(user);
        await router.push(redirect);
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <section class="paper-grain flex min-h-[70vh] items-center justify-center bg-paper px-5 py-12">
        <section class="w-full max-w-md rounded-[2rem] border border-line bg-cream p-7 shadow-[0_24px_80px_rgba(23,59,58,.09)] sm:p-10">
            <p class="eyebrow mb-3">Welcome back</p>
            <h1 class="m-0 font-display text-4xl tracking-tight text-ink">Sign in to your shelf.</h1>
            <p class="mb-0 mt-3 text-sm leading-6 text-stone">Pick up where you left off and keep your books moving.</p>
            <div class="mt-6 rounded-2xl border border-line bg-white/70 p-4">
                <p class="mb-1 text-sm font-semibold text-ink">Try a demo account</p>
                <p class="mb-3 text-xs text-stone">Choose a role to fill in its login details.</p>
                <div class="grid grid-cols-2 gap-2">
                    <button class="btn-secondary justify-center px-3 py-2 text-xs" type="button" :disabled="busy" @click="fillDemoCredentials('admin')">Fill admin login</button>
                    <button class="btn-secondary justify-center px-3 py-2 text-xs" type="button" :disabled="busy" @click="fillDemoCredentials('author')">Fill author login</button>
                </div>
            </div>
            <form class="mt-7 grid gap-5" @submit.prevent="submit">
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Email address</span><input v-model="form.email" class="form-control" type="email" autocomplete="email" required></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Password</span><input v-model="form.password" class="form-control" type="password" autocomplete="current-password" required></label>
                <p v-if="error" class="m-0 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm font-medium text-coral">{{ error }}</p>
                <button class="btn-primary w-full" type="submit" :disabled="busy">{{ busy ? 'Signing in…' : 'Sign in' }} <span aria-hidden="true">→</span></button>
            </form>
            <p class="mt-6 text-center text-sm text-stone">New to CraveBooks? <RouterLink class="font-bold text-ink hover:text-coral" :to="{ name: 'register' }">Create an author account</RouterLink></p>
            <p class="mt-5 border-t border-line pt-5 text-center text-xs text-stone">Admin accounts use the seeded login listed in the README.</p>
        </section>
    </section>
</template>
