<script setup>
import BookCover from './BookCover.vue';
import { formatCurrency } from '../lib/presentation';

defineProps({ book: { type: Object, required: true } });
</script>

<template>
    <article class="group">
        <RouterLink class="block text-ink no-underline" :to="{ name: 'book-detail', params: { id: book.id } }">
            <div class="mb-4 overflow-hidden rounded-xl transition duration-300 group-hover:-translate-y-1">
                <BookCover :book="book" />
            </div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="mb-1 text-xs font-medium text-stone">{{ book.author?.name ?? 'Independent author' }}</p>
                    <h3 class="m-0 font-display text-xl leading-tight tracking-tight">{{ book.title }}</h3>
                </div>
                <span class="mt-1 shrink-0 text-xs font-semibold text-ink-soft">{{ formatCurrency(book.price, book.currency) }}</span>
            </div>
        </RouterLink>
    </article>
</template>
