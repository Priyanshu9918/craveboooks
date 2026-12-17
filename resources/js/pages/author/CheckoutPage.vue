<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api } from '../../api';
import { formatCurrency, formatDate, firstError } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const route = useRoute();
const router = useRouter();
const book = ref(null);
const plan = ref(null);
const loading = ref(true);
const confirming = ref(false);
const error = ref('');
const paymentMode = ref('demo');
const date = computed(() => typeof route.query.date === 'string' ? route.query.date : '');
const bookId = computed(() => typeof route.query.book === 'string' ? route.query.book : '');
const planId = computed(() => typeof route.query.plan === 'string' ? route.query.plan : '');
const total = computed(() => formatCurrency(plan.value?.price, plan.value?.currency));

onMounted(async () => {
    if (!bookId.value || !planId.value || !date.value) {
        await router.replace({ name: 'author.promotions' });
        return;
    }

    try {
        const [bookResponse, planResponse] = await Promise.all([
            api.get(`/author/books/${bookId.value}`),
            api.get('/author/promotion-plans'),
        ]);
        book.value = bookResponse.data.data;
        paymentMode.value = planResponse.data.payment_mode ?? 'demo';
        plan.value = planResponse.data.data.find((item) => `${item.id}` === planId.value) ?? null;

        if (!plan.value) {
            await router.replace({ name: 'author.promotions' });
        }
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
});

async function confirmBooking() {
    confirming.value = true;
    error.value = '';

    try {
        const response = await api.post('/author/promotion-orders', {
            book_id: Number(bookId.value),
            promotion_plan_id: Number(planId.value),
            promotion_date: date.value,
        });

        if (response.data.checkout_url) {
            window.location.assign(response.data.checkout_url);
            return;
        }

        await router.push({
            name: 'author.orders',
            query: { confirmed: response.data.data.order_number, payment: 'demo' },
        });
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        confirming.value = false;
    }
}
</script>

<template>
    <section class="mx-auto max-w-4xl">
        <RouterLink class="mb-5 inline-flex text-sm font-semibold text-moss hover:text-coral" :to="{ name: 'author.promotions' }">← Back to promotions</RouterLink>
        <div class="mb-7"><p class="eyebrow mb-2">One last look</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink sm:text-5xl">Review your booking.</h1><p class="mb-0 mt-3 text-sm text-stone">Check the details, then confirm your promotion date.</p></div>
        <div v-if="route.query.cancelled === '1'" class="mb-5 rounded-2xl bg-[#f7e4de] px-5 py-4 text-sm text-coral">Checkout was cancelled. Your card was not charged, and you can try again when you’re ready.</div>
        <div v-if="loading" class="rounded-3xl border border-line bg-white p-10 text-center text-sm text-stone">Preparing your summary…</div>
        <div v-else-if="book && plan" class="overflow-hidden rounded-3xl border border-line bg-white">
            <div class="grid gap-7 p-5 sm:p-8 md:grid-cols-[150px_1fr]">
                <BookCover :book="book" />
                <div class="self-center">
                    <p class="eyebrow mb-2">Promotion summary</p>
                    <h2 class="m-0 font-display text-3xl text-ink">{{ book.title }}</h2>
                    <p class="mb-0 mt-1 text-sm text-stone">by {{ book.author?.name }}</p>
                    <div class="my-5 h-px bg-line" />
                    <dl class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-3 text-sm">
                        <dt class="text-stone">Promotion package</dt><dd class="m-0 font-semibold text-ink">{{ plan.name }}</dd>
                        <dt class="text-stone">Start date</dt><dd class="m-0 font-semibold text-ink">{{ formatDate(date) }}</dd>
                        <dt class="text-stone">Payment</dt><dd class="m-0 font-semibold text-ink">{{ paymentMode === 'stripe' ? 'Stripe Checkout' : 'Demo confirmation' }}</dd>
                    </dl>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-5 border-t border-line bg-paper/65 px-5 py-5 sm:px-8">
                <div><p class="mb-1 text-xs font-semibold uppercase tracking-[.14em] text-stone">Total due</p><p class="m-0 font-display text-3xl text-ink">{{ total }}</p></div>
                <button class="btn-primary" type="button" :disabled="confirming" @click="confirmBooking">{{ confirming ? (paymentMode === 'stripe' ? 'Opening checkout…' : 'Confirming…') : (paymentMode === 'stripe' ? 'Continue to secure checkout' : 'Confirm demo booking') }} <span aria-hidden="true">→</span></button>
            </div>
        </div>
        <p v-if="error" class="mt-5 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm font-medium text-coral">{{ error }}</p>
        <p class="mt-4 text-xs leading-5 text-stone">{{ paymentMode === 'stripe' ? 'You’ll complete payment on Stripe’s secure hosted checkout page. Your promotion is confirmed after payment is verified.' : 'Demo mode is active. This confirms the booking without charging or collecting payment.' }}</p>
    </section>
</template>
