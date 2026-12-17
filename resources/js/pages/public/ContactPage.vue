<script setup>
import { reactive, ref } from 'vue';
import { api } from '../../api';
import { firstError } from '../../lib/presentation';

const form = reactive({ name: '', email: '', message: '' });
const sending = ref(false);
const success = ref('');
const error = ref('');

async function submit() {
    sending.value = true;
    success.value = '';
    error.value = '';

    try {
        const response = await api.post('/contact-inquiries', form);
        success.value = response.data.message;
        Object.assign(form, { name: '', email: '', message: '' });
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <section class="mx-auto grid max-w-7xl gap-12 px-5 py-12 md:grid-cols-[.8fr_1.2fr] md:py-20 lg:px-8">
        <div class="pt-3">
            <p class="eyebrow mb-3">We’re listening</p>
            <h1 class="m-0 max-w-lg font-display text-5xl leading-[1.08] tracking-tight text-ink sm:text-6xl">A note, a question, a book tip?</h1>
            <p class="mt-6 max-w-md text-base leading-7 text-stone">Send our small team a message. We read every note and will reply as soon as we can.</p>
            <div class="mt-10 rounded-2xl bg-sage/60 p-5">
                <p class="mb-2 text-xs font-bold uppercase tracking-[.15em] text-moss">For authors</p>
                <p class="m-0 text-sm leading-6 text-ink-soft">Want to help your book find new readers? Create an author account to see our promotion options.</p>
                <RouterLink class="mt-4 inline-flex text-sm font-bold text-ink hover:text-coral" :to="{ name: 'register' }">Get started →</RouterLink>
            </div>
        </div>
        <form class="rounded-[2rem] border border-line bg-cream p-6 shadow-[0_18px_60px_rgba(23,59,58,.06)] sm:p-9" @submit.prevent="submit">
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Your name</span><input v-model="form.name" class="form-control" type="text" autocomplete="name" maxlength="120" required></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Email address</span><input v-model="form.email" class="form-control" type="email" autocomplete="email" maxlength="255" required></label>
            </div>
            <label class="mt-5 block"><span class="mb-2 block text-sm font-semibold text-ink">Your message</span><textarea v-model="form.message" class="form-control min-h-44 resize-y" maxlength="10000" placeholder="What would you like us to know?" required /></label>
            <p v-if="success" class="mt-5 rounded-xl bg-sage px-4 py-3 text-sm font-semibold text-moss">{{ success }}</p>
            <p v-else-if="error" class="mt-5 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm font-semibold text-coral">{{ error }}</p>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <p class="m-0 text-xs text-stone">We’ll only use your email to respond to this note.</p>
                <button class="btn-primary" type="submit" :disabled="sending">{{ sending ? 'Sending…' : 'Send your note' }} <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </section>
</template>
