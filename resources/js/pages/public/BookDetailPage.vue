<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { currentUser } from '../../auth';
import { api } from '../../api';
import { formatCurrency } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const route = useRoute();
const book = ref(null);
const loading = ref(true);
const error = ref('');

async function loadBook() {
    loading.value = true;
    error.value = '';

    try {
        const response = await api.get(`/books/${route.params.id}`);
        book.value = response.data.data;
    } catch {
        error.value = 'We could not find that book. It may have moved from the shelf.';
    } finally {
        loading.value = false;
    }
}

onMounted(loadBook);
watch(() => route.params.id, loadBook);
</script>

<template>
    <section class="mx-auto max-w-7xl px-5 py-12 md:py-20 lg:px-8">
        <RouterLink class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-moss hover:text-coral" :to="{ name: 'books' }"><span aria-hidden="true">←</span> Back to the bookshelf</RouterLink>
        <p v-if="loading" class="py-16 text-center text-sm text-stone">Opening the cover…</p>
        <p v-else-if="error" class="rounded-2xl bg-[#f7e4de] p-5 text-sm text-coral">{{ error }}</p>
        <div v-else-if="book" class="grid gap-10 md:grid-cols-[minmax(260px,390px)_1fr] md:items-center md:gap-16">
            <div class="mx-auto w-full max-w-[360px]"><BookCover :book="book" /></div>
            <div class="max-w-2xl">
                <p class="eyebrow mb-4">A CraveBooks pick</p>
                <h1 class="font-display text-5xl leading-[1.05] tracking-tight text-ink sm:text-6xl">{{ book.title }}</h1>
                <p class="mt-4 text-lg text-stone">by <span class="font-semibold text-ink">{{ book.author?.name }}</span></p>
                <div class="my-8 h-px w-20 bg-coral/60" />
                <p class="whitespace-pre-line text-base leading-8 text-ink-soft">{{ book.description }}</p>
                <div class="mt-9 flex flex-wrap items-center gap-5 border-t border-line pt-6">
                    <div><p class="mb-1 text-[10px] font-bold uppercase tracking-[.17em] text-stone">List price</p><p class="m-0 font-display text-2xl text-ink">{{ formatCurrency(book.price, book.currency) }}</p></div>
                    <RouterLink class="btn-primary" :to="currentUser?.role === 'author' ? { name: 'author.promotions' } : currentUser?.role === 'admin' ? { name: 'admin.dashboard' } : { name: 'register' }">{{ currentUser?.role === 'author' ? 'Explore promotion plans' : currentUser?.role === 'admin' ? 'Open admin workspace' : 'Are you the author? Get started' }} <span aria-hidden="true">→</span></RouterLink>
                </div>
            </div>
        </div>
    </section>
</template>
