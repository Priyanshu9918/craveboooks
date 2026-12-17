<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';
import { formatDate, firstError } from '../../lib/presentation';

const authors = ref([]);
const loading = ref(true);
const error = ref('');

onMounted(async () => {
    try {
        const response = await api.get('/admin/authors');
        authors.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section>
        <div class="mb-7"><p class="eyebrow mb-2">The people behind the pages</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">Authors</h1><p class="mb-0 mt-2 text-sm text-stone">Every author account and the books they’ve added.</p></div>
        <p v-if="error" class="rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-else-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading authors…</div>
        <div v-else-if="authors.length" class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="hidden grid-cols-[minmax(0,1.5fr)_minmax(0,1.4fr)_120px_150px] gap-4 border-b border-line bg-paper/70 px-6 py-3 text-[10px] font-bold uppercase tracking-[.16em] text-stone sm:grid"><span>Author</span><span>Email</span><span>Books</span><span>Joined</span></div>
            <article v-for="author in authors" :key="author.id" class="grid gap-2 border-b border-line p-4 last:border-0 sm:grid-cols-[minmax(0,1.5fr)_minmax(0,1.4fr)_120px_150px] sm:items-center sm:gap-4 sm:px-6">
                <div class="flex items-center gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-full bg-sage font-display text-lg text-moss">{{ author.name.slice(0, 1) }}</span><span class="font-semibold text-ink">{{ author.name }}</span></div>
                <span class="break-all text-sm text-stone">{{ author.email }}</span>
                <span class="text-sm text-ink">{{ author.books_count }} {{ author.books_count === 1 ? 'book' : 'books' }}</span>
                <span class="text-xs text-stone">{{ formatDate(author.joined_at, { day: 'numeric', month: 'short', year: 'numeric' }) }}</span>
            </article>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center"><p class="mb-2 font-display text-3xl text-ink">No author accounts yet.</p><p class="m-0 text-sm text-stone">New authors will appear here after they register.</p></div>
    </section>
</template>
