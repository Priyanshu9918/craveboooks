<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';
import { formatCurrency } from '../../lib/presentation';
import WorkspaceIcon from '../../components/WorkspaceIcon.vue';

const summary = ref(null);
const loading = ref(true);
const error = ref('');

onMounted(async () => {
    try {
        const response = await api.get('/author/dashboard');
        summary.value = response.data;
    } catch {
        error.value = 'Your overview could not be loaded. Please refresh.';
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section>
        <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
            <div><p class="eyebrow mb-2">Your author workspace</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink sm:text-5xl">A story in motion.</h1><p class="mb-0 mt-3 text-sm text-stone">Keep your books close and your next reader closer.</p></div>
            <RouterLink class="btn-primary" :to="{ name: 'author.book-create' }">Add a book <span aria-hidden="true">＋</span></RouterLink>
        </div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] p-4 text-sm text-coral">{{ error }}</p>
        <div v-else class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <RouterLink :to="{ name: 'author.books' }" class="group rounded-2xl border border-line bg-[#fffefa] p-5 text-ink no-underline shadow-[0_4px_16px_rgba(23,59,58,.025)] transition hover:-translate-y-0.5 hover:border-moss/30 hover:shadow-[0_14px_32px_rgba(23,59,58,.08)]">
                <div class="flex items-start justify-between gap-3"><p class="mb-0 text-xs font-semibold uppercase tracking-[.12em] text-stone">Books on your shelf</p><span class="grid size-9 place-items-center rounded-xl bg-sage/70 text-moss"><WorkspaceIcon name="books" /></span></div>
                <p class="mb-1 mt-5 font-display text-4xl tabular-nums text-ink">{{ loading ? '—' : summary?.books_count ?? 0 }}</p>
                <span class="inline-flex items-center gap-1 text-xs font-bold text-moss transition group-hover:text-coral">Manage titles <span aria-hidden="true">→</span></span>
            </RouterLink>
            <RouterLink :to="{ name: 'author.orders' }" class="group rounded-2xl border border-line bg-[#fffefa] p-5 text-ink no-underline shadow-[0_4px_16px_rgba(23,59,58,.025)] transition hover:-translate-y-0.5 hover:border-moss/30 hover:shadow-[0_14px_32px_rgba(23,59,58,.08)]">
                <div class="flex items-start justify-between gap-3"><p class="mb-0 text-xs font-semibold uppercase tracking-[.12em] text-stone">Promotions booked</p><span class="grid size-9 place-items-center rounded-xl bg-[#f3e7cb] text-coral"><WorkspaceIcon name="promote" /></span></div>
                <p class="mb-1 mt-5 font-display text-4xl tabular-nums text-ink">{{ loading ? '—' : summary?.promotions_count ?? 0 }}</p>
                <span class="inline-flex items-center gap-1 text-xs font-bold text-moss transition group-hover:text-coral">See your promotions <span aria-hidden="true">→</span></span>
            </RouterLink>
            <RouterLink :to="{ name: 'author.orders' }" class="group rounded-2xl border border-line bg-[#fffefa] p-5 text-ink no-underline shadow-[0_4px_16px_rgba(23,59,58,.025)] transition hover:-translate-y-0.5 hover:border-moss/30 hover:shadow-[0_14px_32px_rgba(23,59,58,.08)]">
                <div class="flex items-start justify-between gap-3"><p class="mb-0 text-xs font-semibold uppercase tracking-[.12em] text-stone">Upcoming dates</p><span class="grid size-9 place-items-center rounded-xl bg-[#f7e4de] text-coral"><WorkspaceIcon name="overview" /></span></div>
                <p class="mb-1 mt-5 font-display text-4xl tabular-nums text-ink">{{ loading ? '—' : summary?.upcoming_count ?? 0 }}</p>
                <span class="inline-flex items-center gap-1 text-xs font-bold text-moss transition group-hover:text-coral">View confirmed campaigns <span aria-hidden="true">→</span></span>
            </RouterLink>
            <RouterLink :to="{ name: 'author.orders' }" class="group rounded-2xl border border-[#e8d7ad] bg-[#f3e7cb] p-5 text-ink no-underline shadow-[0_4px_16px_rgba(23,59,58,.025)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_32px_rgba(23,59,58,.08)]">
                <div class="flex items-start justify-between gap-3"><p class="mb-0 text-xs font-semibold uppercase tracking-[.12em] text-stone">Promotion spend</p><span class="grid size-9 place-items-center rounded-xl bg-white/60 text-moss"><WorkspaceIcon name="orders" /></span></div>
                <p class="mb-1 mt-5 font-display text-3xl tabular-nums text-ink">{{ loading ? '—' : formatCurrency(summary?.total_spend) }}</p>
                <span class="inline-flex items-center gap-1 text-xs font-bold text-moss transition group-hover:text-coral">Across confirmed bookings <span aria-hidden="true">→</span></span>
            </RouterLink>
        </div>

        <div class="mt-7 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
            <article class="rounded-3xl border border-line bg-white p-6 sm:p-8">
                <p class="eyebrow mb-2">A simple way to begin</p>
                <h2 class="m-0 font-display text-3xl tracking-tight text-ink">Your next reader is out there.</h2>
                <p class="mb-0 mt-3 max-w-xl text-sm leading-6 text-stone">Add a clear cover and a thoughtful description. When you’re ready, choose a promotion date and let us help your book find new readers.</p>
                <div class="mt-6 flex flex-wrap gap-3"><RouterLink class="btn-secondary" :to="{ name: 'author.books' }">Manage my books</RouterLink><RouterLink class="btn-primary" :to="{ name: 'author.promotions' }">Explore promotions →</RouterLink></div>
            </article>
            <article class="paper-grain rounded-3xl bg-ink p-6 text-cream sm:p-8">
                <span class="text-3xl text-sun">✳</span>
                <p class="eyebrow mb-2 mt-5 !text-sun">Built for authors</p>
                <h2 class="m-0 font-display text-3xl leading-tight">Your voice stays yours.</h2>
                <p class="mb-0 mt-3 text-sm leading-6 text-cream/70">You choose the book, the promotion and the date. We make the next step simple.</p>
            </article>
        </div>
    </section>
</template>
