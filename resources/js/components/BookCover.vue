<script setup>
defineProps({
    book: { type: Object, required: true },
    compact: { type: Boolean, default: false },
});
</script>

<template>
    <div class="relative aspect-[3/4] overflow-hidden rounded-xl bg-sage shadow-[0_16px_36px_rgba(23,59,58,.17)]" :class="compact ? 'w-20 shrink-0' : 'w-full'">
        <img v-if="book.cover_url" class="size-full object-cover" :src="book.cover_url" :alt="`Cover of ${book.title}`" loading="lazy">
        <div v-else class="paper-grain flex size-full flex-col justify-between bg-ink px-5 py-7 text-center text-cream">
            <span class="mx-auto h-px w-12 bg-sun/70" />
            <span class="font-display text-2xl leading-tight">{{ book.title }}</span>
            <span class="text-[10px] font-semibold uppercase tracking-[.2em] text-sun">{{ book.author?.name ?? 'Independent fiction' }}</span>
        </div>
        <span class="pointer-events-none absolute inset-0 rounded-xl ring-1 ring-inset ring-ink/10" />
    </div>
</template>
