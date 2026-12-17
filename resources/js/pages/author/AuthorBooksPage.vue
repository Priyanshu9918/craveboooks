<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { api } from '../../api';
import { formatCurrency, firstError } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const router = useRouter();
const books = ref([]);
const loading = ref(true);
const error = ref('');
const notice = ref('');

async function loadBooks() {
    loading.value = true;

    try {
        const response = await api.get('/author/books');
        books.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
}

async function removeBook(book) {
    if (!window.confirm(`Remove “${book.title}” from your public shelf?`)) {
        return;
    }

    try {
        await api.delete(`/author/books/${book.id}`);
        notice.value = 'The book was removed from your shelf.';
        await loadBooks();
    } catch (exception) {
        error.value = firstError(exception);
    }
}

onMounted(loadBooks);
</script>

<template>
    <section>
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div><p class="eyebrow mb-2">Your catalogue</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">My books</h1><p class="mb-0 mt-2 text-sm text-stone">Keep each title’s details current for readers.</p></div>
            <RouterLink class="btn-primary" :to="{ name: 'author.book-create' }">Add a book <span aria-hidden="true">＋</span></RouterLink>
        </div>
        <p v-if="notice" class="mb-5 rounded-xl bg-sage px-4 py-3 text-sm font-semibold text-moss">{{ notice }}</p>
        <p v-if="error" class="mb-5 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading your books…</div>
        <div v-else-if="books.length" class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="hidden grid-cols-[minmax(0,1fr)_120px_160px] gap-4 border-b border-line bg-paper/70 px-6 py-3 text-[10px] font-bold uppercase tracking-[.16em] text-stone sm:grid"><span>Title</span><span>List price</span><span class="text-right">Actions</span></div>
            <article v-for="book in books" :key="book.id" class="grid gap-4 border-b border-line p-4 last:border-0 sm:grid-cols-[minmax(0,1fr)_120px_160px] sm:items-center sm:px-6">
                <div class="flex min-w-0 items-center gap-4">
                    <BookCover :book="book" compact />
                    <div class="min-w-0"><h2 class="m-0 truncate font-display text-xl text-ink">{{ book.title }}</h2><p class="mb-0 mt-1 line-clamp-2 text-xs leading-5 text-stone">{{ book.description }}</p></div>
                </div>
                <p class="m-0 text-sm font-semibold text-ink">{{ formatCurrency(book.price, book.currency) }}</p>
                <div class="flex items-center gap-4 sm:justify-end">
                    <RouterLink class="text-xs font-bold text-moss hover:text-coral" :to="{ name: 'author.book-edit', params: { id: book.id } }">Edit</RouterLink>
                    <button class="text-xs font-bold text-coral hover:text-ink" type="button" @click="removeBook(book)">Remove</button>
                </div>
            </article>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center">
            <p class="mb-2 font-display text-3xl text-ink">Your shelf is waiting for a story.</p>
            <p class="mb-6 text-sm text-stone">Add a title, a cover and a few words for readers.</p>
            <RouterLink class="btn-primary" :to="{ name: 'author.book-create' }">Add your first book →</RouterLink>
        </div>
    </section>
</template>
