<script setup>
import { computed, onMounted, ref } from 'vue';
import { api } from '../../api';
import BookCard from '../../components/BookCard.vue';

const books = ref([]);
const search = ref('');
const loading = ref(true);
const error = ref('');

const filteredBooks = computed(() => {
    const term = search.value.trim().toLocaleLowerCase();

    if (!term) {
        return books.value;
    }

    return books.value.filter((book) => `${book.title} ${book.author?.name ?? ''}`.toLocaleLowerCase().includes(term));
});

onMounted(async () => {
    try {
        const response = await api.get('/books', { params: { per_page: 24 } });
        books.value = response.data.data;
    } catch {
        error.value = 'We could not load the bookshelf just now. Please refresh in a moment.';
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section class="mx-auto max-w-7xl px-5 py-12 md:py-16 lg:px-8">
        <div class="grid gap-6 border-b border-line pb-8 md:grid-cols-[1fr_auto] md:items-end">
            <div><p class="eyebrow mb-3">Take your time. Find your story.</p><h1 class="m-0 font-display text-5xl tracking-tight text-ink sm:text-6xl">The bookshelf</h1><p class="mb-0 mt-4 max-w-xl text-sm leading-6 text-stone">Independent stories, carefully gathered for your next quiet afternoon or late night.</p></div>
            <label class="block w-full md:w-72">
                <span class="mb-2 block text-xs font-bold uppercase tracking-[.12em] text-stone">Search titles or authors</span>
                <input v-model="search" class="form-control" type="search" placeholder="Try a name or a title">
            </label>
        </div>
        <p v-if="loading" class="py-16 text-center text-sm text-stone">Gathering the books…</p>
        <p v-else-if="error" class="mt-10 rounded-2xl bg-[#f7e4de] p-5 text-sm text-coral">{{ error }}</p>
        <div v-else-if="filteredBooks.length" class="mt-10 grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 sm:gap-x-7 lg:grid-cols-4 lg:gap-x-9">
            <BookCard v-for="book in filteredBooks" :key="book.id" :book="book" />
        </div>
        <div v-else class="mt-10 rounded-3xl border border-dashed border-line bg-cream px-6 py-16 text-center">
            <p class="mb-2 font-display text-3xl text-ink">{{ books.length ? 'No matching titles yet.' : 'A fresh shelf is on its way.' }}</p>
            <p class="m-0 text-sm text-stone">{{ books.length ? 'Try another title or author name.' : 'Our independent authors are adding their stories.' }}</p>
        </div>
    </section>
</template>
