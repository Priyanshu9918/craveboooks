<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';
import { formatDate, firstError } from '../../lib/presentation';

const subscribers = ref([]);
const loading = ref(true);
const error = ref('');

onMounted(async () => {
    try {
        const response = await api.get('/admin/newsletter-subscribers');
        subscribers.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section>
        <div class="mb-7"><p class="eyebrow mb-2">Reader community</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">Newsletter subscribers</h1><p class="mb-0 mt-2 text-sm text-stone">Email addresses shared on the public homepage.</p></div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-else-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading subscribers…</div>
        <div v-else-if="subscribers.length" class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="grid grid-cols-[minmax(0,1fr)_150px] gap-4 border-b border-line bg-paper/70 px-5 py-3 text-[10px] font-bold uppercase tracking-[.16em] text-stone sm:px-6"><span>Email address</span><span class="text-right">Subscribed</span></div>
            <div v-for="subscriber in subscribers" :key="subscriber.id" class="grid grid-cols-[minmax(0,1fr)_150px] gap-4 border-b border-line px-5 py-4 last:border-0 sm:px-6">
                <a class="break-all text-sm font-medium text-moss hover:text-coral" :href="`mailto:${subscriber.email}`">{{ subscriber.email }}</a>
                <time class="text-right text-xs text-stone">{{ formatDate(subscriber.subscribed_at) }}</time>
            </div>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center"><p class="mb-2 font-display text-3xl text-ink">No subscribers yet.</p><p class="m-0 text-sm text-stone">Reader signups from the homepage will appear here.</p></div>
    </section>
</template>
