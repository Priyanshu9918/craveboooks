<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../api';
import { formatCurrency, firstError } from '../../lib/presentation';

const router = useRouter();
const plans = ref([]);
const books = ref([]);
const selectedPlan = ref(null);
const selectedBook = ref('');
const promotionDate = ref(new Date(Date.now() - new Date().getTimezoneOffset() * 60_000).toISOString().slice(0, 10));
const loading = ref(true);
const error = ref('');

const minimumDate = computed(() => new Date(Date.now() - new Date().getTimezoneOffset() * 60_000).toISOString().slice(0, 10));
const readyForCheckout = computed(() => selectedPlan.value && selectedBook.value && promotionDate.value >= minimumDate.value);

onMounted(async () => {
    try {
        const [planResponse, bookResponse] = await Promise.all([
            api.get('/author/promotion-plans'),
            api.get('/author/books'),
        ]);
        plans.value = planResponse.data.data;
        books.value = bookResponse.data.data;
        selectedPlan.value = plans.value.find((plan) => plan.is_featured)?.id ?? plans.value[0]?.id ?? null;
        selectedBook.value = books.value[0]?.id ?? '';
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
});

function continueToCheckout() {
    if (!readyForCheckout.value) {
        return;
    }

    router.push({
        name: 'author.checkout',
        query: { plan: selectedPlan.value, book: selectedBook.value, date: promotionDate.value },
    });
}
</script>

<template>
    <section>
        <div class="mb-7">
            <p class="eyebrow mb-2">A little more reach</p>
            <h1 class="m-0 font-display text-4xl tracking-tight text-ink sm:text-5xl">Choose your promotion.</h1>
            <p class="mb-0 mt-3 max-w-2xl text-sm leading-6 text-stone">Pick a package, tell us which book you’d like to share and choose a start date.</p>
        </div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading promotion plans…</div>
        <div v-else-if="!books.length" class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center">
            <p class="mb-2 font-display text-3xl text-ink">First, add a book to your shelf.</p>
            <p class="mb-6 text-sm text-stone">Once your book is ready, you can choose a promotion date.</p>
            <RouterLink class="btn-primary" :to="{ name: 'author.book-create' }">Add your first book →</RouterLink>
        </div>
        <template v-else>
            <div class="grid gap-4 xl:grid-cols-4">
                <button v-for="(plan, index) in plans" :key="plan.id" class="relative flex flex-col rounded-2xl border p-5 text-left transition" :class="selectedPlan === plan.id ? 'border-ink bg-ink text-cream shadow-[0_16px_40px_rgba(23,59,58,.16)]' : 'border-line bg-white text-ink hover:border-moss'" type="button" @click="selectedPlan = plan.id">
                    <span v-if="plan.is_featured" class="absolute right-4 top-4 rounded-full bg-sun px-2.5 py-1 text-[9px] font-bold uppercase tracking-[.14em] text-ink">Reader favourite</span>
                    <span class="mb-5 text-xs font-bold uppercase tracking-[.16em]" :class="selectedPlan === plan.id ? 'text-sun' : 'text-coral'">0{{ index + 1 }} / Package</span>
                    <span class="font-display text-2xl leading-tight">{{ plan.name }}</span>
                    <span class="mt-3 text-sm leading-6" :class="selectedPlan === plan.id ? 'text-cream/70' : 'text-stone'">{{ plan.description }}</span>
                    <span class="mt-5 font-display text-3xl">{{ formatCurrency(plan.price, plan.currency) }}</span>
                    <span class="my-5 h-px w-full" :class="selectedPlan === plan.id ? 'bg-cream/15' : 'bg-line'" />
                    <span class="grid gap-3 text-xs leading-5" :class="selectedPlan === plan.id ? 'text-cream/85' : 'text-ink-soft'">
                        <span v-for="feature in plan.features" :key="feature" class="flex gap-2"><span class="font-bold text-coral">✓</span>{{ feature }}</span>
                    </span>
                    <span class="mt-auto pt-6 text-xs font-bold" :class="selectedPlan === plan.id ? 'text-sun' : 'text-moss'">{{ selectedPlan === plan.id ? 'Selected' : 'Select this plan' }} <span aria-hidden="true">→</span></span>
                </button>
            </div>

            <div class="mt-7 grid gap-5 rounded-3xl border border-line bg-white p-5 sm:p-7 md:grid-cols-[1fr_1fr_auto] md:items-end">
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Which book should we feature?</span><select v-model="selectedBook" class="form-control" required><option disabled value="">Choose a book</option><option v-for="book in books" :key="book.id" :value="book.id">{{ book.title }}</option></select></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Promotion start date</span><input v-model="promotionDate" class="form-control" type="date" :min="minimumDate" required></label>
                <button class="btn-primary w-full md:w-auto" type="button" :disabled="!readyForCheckout" @click="continueToCheckout">Review booking <span aria-hidden="true">→</span></button>
            </div>
            <p class="mb-0 mt-4 text-xs text-stone">The amount is confirmed at checkout using the plan price saved on CraveBooks.</p>
        </template>
    </section>
</template>
