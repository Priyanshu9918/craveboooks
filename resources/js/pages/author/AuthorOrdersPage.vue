<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { api } from '../../api';
import { formatCurrency, formatDate, firstError } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const route = useRoute();
const orders = ref([]);
const loading = ref(true);
const refreshing = ref(false);
const error = ref('');
const checkoutNotice = ref('');
const checkoutNoticeType = ref('success');
const noticeClasses = computed(() => checkoutNoticeType.value === 'error'
    ? 'bg-[#f7e4de] text-coral'
    : checkoutNoticeType.value === 'pending'
        ? 'bg-[#f3e7cb] text-ink'
        : 'bg-sage text-moss');

const statusClasses = {
    confirmed: 'bg-sage text-moss',
    pending: 'bg-[#f3e7cb] text-ink',
    failed: 'bg-[#f7e4de] text-coral',
    expired: 'bg-stone/10 text-stone',
};

const hasPendingStripeOrders = computed(() => orders.value.some((order) =>
    order.payment_provider === 'stripe' && order.status === 'pending'));

async function loadOrders() {
    refreshing.value = true;
    error.value = '';

    try {
        const response = await api.get('/author/promotion-orders');
        orders.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        refreshing.value = false;
        loading.value = false;
    }
}

onMounted(async () => {
    const sessionId = typeof route.query.session_id === 'string' ? route.query.session_id : '';

    if (sessionId && route.query.checkout === 'success') {
        try {
            const response = await api.post('/author/promotion-orders/confirm-checkout', { session_id: sessionId });
            const order = response.data.data;

            if (order.status === 'confirmed') {
                checkoutNoticeType.value = 'success';
                checkoutNotice.value = `Payment verified. Promotion ${order.order_number} is confirmed.`;
            } else if (order.status === 'failed' || order.status === 'expired') {
                checkoutNoticeType.value = 'error';
                checkoutNotice.value = order.status === 'expired'
                    ? `Checkout expired for order ${order.order_number}. Please start a new promotion booking.`
                    : `Payment did not complete for order ${order.order_number}. Please try again.`;
            } else {
                checkoutNoticeType.value = 'pending';
                checkoutNotice.value = `Payment is still processing for order ${order.order_number}. Refresh payment status in a moment to check again.`;
            }
        } catch (exception) {
            checkoutNoticeType.value = 'error';
            checkoutNotice.value = `${firstError(exception)} Your order status will update after Stripe verification.`;
        }
    } else if (route.query.confirmed) {
        checkoutNotice.value = route.query.payment === 'demo'
            ? `Order ${route.query.confirmed} is confirmed in demo mode. No payment was charged.`
            : `Promotion ${route.query.confirmed} is confirmed.`;
    }

    await loadOrders();
});
</script>

<template>
    <section>
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><p class="eyebrow mb-2">Your campaigns</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">My promotions</h1><p class="mb-0 mt-2 text-sm text-stone">Track every order, payment status, date and plan in one place.</p></div><button v-if="hasPendingStripeOrders" class="btn-secondary" type="button" :disabled="refreshing" @click="loadOrders">{{ refreshing ? 'Checking…' : 'Refresh payment status' }}</button></div>
        <div v-if="checkoutNotice" class="mb-5 rounded-2xl px-5 py-4 text-sm" :class="noticeClasses">{{ checkoutNotice }}</div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-else-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading your promotions…</div>
        <div v-else-if="orders.length" class="grid gap-4">
            <article v-for="order in orders" :key="order.id" class="grid gap-5 rounded-2xl border border-line bg-white p-4 sm:grid-cols-[80px_minmax(0,1fr)_auto] sm:items-center sm:p-5">
                <BookCover :book="order.book" compact />
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2"><h2 class="m-0 font-display text-2xl text-ink">{{ order.book?.title }}</h2><span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[.12em]" :class="statusClasses[order.status] ?? 'bg-stone/10 text-stone'">{{ order.status }}</span></div>
                    <p class="mb-0 mt-1 text-sm text-stone">{{ order.plan?.name }} · starts {{ formatDate(order.promotion_date) }}</p>
                    <p class="mb-0 mt-2 text-xs text-stone">Order {{ order.order_number }}</p>
                    <p class="mb-0 mt-1 text-xs text-stone">{{ order.payment_provider === 'stripe' ? 'Stripe payment' : 'Demo confirmation · no charge' }}</p>
                </div>
                <p class="m-0 font-display text-2xl text-ink">{{ formatCurrency(order.amount, order.currency) }}</p>
            </article>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center">
            <p class="mb-2 font-display text-3xl text-ink">No promotions booked yet.</p>
            <p class="mb-6 text-sm text-stone">Find a plan that fits your book and choose a date.</p>
            <RouterLink class="btn-primary" :to="{ name: 'author.promotions' }">Explore promotion plans →</RouterLink>
        </div>
    </section>
</template>
