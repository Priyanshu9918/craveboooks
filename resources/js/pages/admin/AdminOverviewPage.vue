<script setup>
import { computed, onMounted, ref } from 'vue';
import { api } from '../../api';
import WorkspaceIcon from '../../components/WorkspaceIcon.vue';

const summary = ref(null);
const loading = ref(true);
const error = ref('');

const stats = computed(() => [
    { label: 'Authors', value: summary.value?.authors_count ?? 0, to: 'admin.authors', note: 'registered voices', tone: 'bg-sage/60', icon: 'authors' },
    { label: 'Books', value: summary.value?.books_count ?? 0, to: 'admin.authors', note: 'on the bookshelf', tone: 'bg-[#fffefa]', icon: 'books' },
    { label: 'Promotion orders', value: summary.value?.orders_count ?? 0, to: 'admin.orders', note: 'all payment statuses', tone: 'bg-[#f3e7cb]', icon: 'orders' },
    { label: 'Open inquiries', value: summary.value?.pending_inquiries_count ?? 0, to: 'admin.inquiries', note: 'waiting for a reply', tone: 'bg-[#f7e4de]', icon: 'inquiries' },
    { label: 'Subscribers', value: summary.value?.subscribers_count ?? 0, to: 'admin.subscribers', note: 'reader addresses', tone: 'bg-[#fffefa]', icon: 'newsletter' },
]);

onMounted(async () => {
    try {
        const response = await api.get('/admin/dashboard');
        summary.value = response.data;
    } catch {
        error.value = 'The admin overview could not be loaded.';
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section>
        <div class="mb-8"><p class="eyebrow mb-2">The CraveBooks desk</p><h1 class="m-0 max-w-3xl font-display text-4xl leading-[1.08] tracking-tight text-ink sm:text-5xl">A view of the whole shelf.</h1><p class="mb-0 mt-3 text-sm leading-6 text-stone">Authors, campaigns and reader notes at a glance.</p></div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] p-4 text-sm text-coral">{{ error }}</p>
        <div v-else class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-3">
            <RouterLink v-for="stat in stats" :key="stat.label" :to="{ name: stat.to }" class="group rounded-2xl border border-line/80 p-5 text-ink no-underline shadow-[0_4px_16px_rgba(23,59,58,.025)] transition hover:-translate-y-0.5 hover:border-moss/30 hover:shadow-[0_14px_32px_rgba(23,59,58,.08)]" :class="stat.tone">
                <div class="flex items-start justify-between gap-3">
                    <p class="mb-0 pt-1 text-xs font-bold uppercase tracking-[.12em] text-stone">{{ stat.label }}</p>
                    <span class="grid size-10 place-items-center rounded-xl bg-white/65 text-moss transition group-hover:bg-white/90 group-hover:text-coral"><WorkspaceIcon :name="stat.icon" /></span>
                </div>
                <p class="mb-1 mt-5 font-display text-5xl tabular-nums text-ink">{{ loading ? '—' : stat.value }}</p>
                <div class="flex items-center justify-between gap-3">
                    <p class="m-0 text-xs text-stone">{{ stat.note }}</p>
                    <span class="text-sm font-semibold text-moss transition group-hover:translate-x-1 group-hover:text-coral" aria-hidden="true">→</span>
                </div>
            </RouterLink>
        </div>
        <div class="mt-7 rounded-3xl bg-ink p-7 text-cream sm:p-9">
            <p class="eyebrow mb-3 !text-sun">A thoughtful reply goes a long way</p>
            <h2 class="m-0 max-w-2xl font-display text-3xl leading-tight sm:text-4xl">Reader notes are part of the story, too.</h2>
            <p class="mb-0 mt-4 max-w-2xl text-sm leading-6 text-cream/70">Open an inquiry to write back. CraveBooks sends the reply to the reader and records its status for the team.</p>
            <RouterLink class="mt-6 inline-flex rounded-full bg-sun px-5 py-3 text-sm font-bold text-ink hover:bg-[#f0d99f]" :to="{ name: 'admin.inquiries' }">Review open inquiries →</RouterLink>
        </div>
    </section>
</template>
