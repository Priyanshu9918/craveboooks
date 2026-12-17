<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { registerAuthor } from '../../auth';
import { firstError } from '../../lib/presentation';

const router = useRouter();
const form = reactive({ name: '', email: '', password: '', password_confirmation: '' });
const busy = ref(false);
const error = ref('');

async function submit() {
    busy.value = true;
    error.value = '';

    try {
        await registerAuthor(form);
        await router.push({ name: 'author.dashboard' });
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <section class="paper-grain flex min-h-[70vh] items-center justify-center bg-paper px-5 py-12">
        <section class="w-full max-w-lg rounded-[2rem] border border-line bg-cream p-7 shadow-[0_24px_80px_rgba(23,59,58,.09)] sm:p-10">
            <p class="eyebrow mb-3">For independent authors</p>
            <h1 class="m-0 font-display text-4xl tracking-tight text-ink">Let’s find your readers.</h1>
            <p class="mb-0 mt-3 text-sm leading-6 text-stone">Create your author account to add books and explore promotion plans.</p>
            <form class="mt-7 grid gap-5" @submit.prevent="submit">
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Your name</span><input v-model="form.name" class="form-control" type="text" autocomplete="name" maxlength="120" required></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Email address</span><input v-model="form.email" class="form-control" type="email" autocomplete="email" maxlength="255" required></label>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Password</span><input v-model="form.password" class="form-control" type="password" autocomplete="new-password" minlength="8" required></label>
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Confirm password</span><input v-model="form.password_confirmation" class="form-control" type="password" autocomplete="new-password" minlength="8" required></label>
                </div>
                <p v-if="error" class="m-0 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm font-medium text-coral">{{ error }}</p>
                <button class="btn-primary w-full" type="submit" :disabled="busy">{{ busy ? 'Creating account…' : 'Create author account' }} <span aria-hidden="true">→</span></button>
            </form>
            <p class="mt-6 text-center text-sm text-stone">Already have an account? <RouterLink class="font-bold text-ink hover:text-coral" :to="{ name: 'login' }">Sign in</RouterLink></p>
            <p class="mt-4 text-center text-xs leading-5 text-stone">Author registration is always limited to the author role. Admin accounts are seeded separately.</p>
        </section>
    </section>
</template>
