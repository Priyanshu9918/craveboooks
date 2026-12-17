<script setup>
import { computed } from 'vue';

const props = defineProps({ name: { type: String, required: true } });

const paths = {
    overview: 'M4 4h6v6H4z M14 4h6v6h-6z M4 14h6v6H4z M14 14h6v6h-6z',
    books: 'M5 4.5c2.6-.7 4.9-.3 7 1.1v14c-2.1-1.4-4.4-1.8-7-1.1v-14Zm14 0c-2.6-.7-4.9-.3-7 1.1v14c2.1-1.4 4.4-1.8 7-1.1v-14Z',
    promote: 'M12 3.5 14.6 9l6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6-4.4-4.2 6-.8L12 3.5Z',
    orders: 'M7 5h13M7 10h13M7 15h13M4 5h.01M4 10h.01M4 15h.01',
    authors: 'M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm6-6.5a3.5 3.5 0 0 1 0 6.8m2 4.2a4.5 4.5 0 0 1 3 4.3V20',
    inquiries: 'M4 5h16v11H8l-4 3V5Zm4 4h8m-8 3h5',
    newsletter: 'M4 6h16v12H4zM4 7l8 6 8-6',
};

const path = computed(() => paths[props.name] ?? paths.overview);
</script>

<template>
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="size-5 shrink-0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
        <path :d="path" />
    </svg>
</template>
