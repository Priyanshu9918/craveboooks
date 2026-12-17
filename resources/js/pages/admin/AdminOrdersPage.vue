<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';
import { formatCurrency, formatDate, firstError } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const orders = ref([]);
const loading = ref(true);
const error = ref('');
const statusClasses = {
    confirmed: 'bg-sage text-moss',
    pending: 'bg-[#f3e7cb] text-ink',
    failed: 'bg-[#f7e4de] text-coral',
    expired: 'bg-stone/10 text-stone',
};

onMounted(async () => {
    try {
        const response = await api.get('/admin/promotion-orders');
        orders.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section>
        <div class="mb-7"><p class="eyebrow mb-2">Payment activity</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">Promotion orders</h1><p class="mb-0 mt-2 text-sm text-stone">The author, book, package, date, payment status and amount for each order.</p></div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-else-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading orders…</div>
        <div v-else-if="orders.length" class="grid gap-3">
            <article v-for="order in orders" :key="order.id" class="grid gap-4 rounded-2xl border border-line bg-white p-4 sm:grid-cols-[64px_minmax(0,1fr)_150px] sm:items-center sm:p-5">
                <BookCover :book="order.book" compact />
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2"><h2 class="m-0 font-display text-xl text-ink">{{ order.book?.title }}</h2><span class="rounded-full px-2.5 py-1 text-[9px] font-bold uppercase tracking-[.12em]" :class="statusClasses[order.status] ?? 'bg-stone/10 text-stone'">{{ order.status }}</span></div>
                    <p class="mb-0 mt-1 break-all text-xs text-stone">{{ order.author?.name }} · {{ order.author?.email }}</p>
                    <p class="mb-0 mt-2 text-xs text-stone">{{ order.plan?.name }} · {{ formatDate(order.promotion_date) }} · {{ order.order_number }}</p>
                    <p class="mb-0 mt-1 text-xs text-stone">{{ order.payment_provider === 'stripe' ? 'Stripe' : 'Demo · no charge' }}</p>
                </div>
                <p class="m-0 font-display text-2xl text-ink sm:text-right">{{ formatCurrency(order.amount, order.currency) }}</p>
            </article>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center"><p class="mb-2 font-display text-3xl text-ink">No promotion orders yet.</p><p class="m-0 text-sm text-stone">Author bookings and payment attempts will show here.</p></div>
    </section>
</template>
