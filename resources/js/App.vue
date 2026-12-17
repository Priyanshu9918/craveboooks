<script setup>
import { onMounted } from 'vue';
import { restoreSession } from './auth';

onMounted(() => {
    restoreSession();
});
</script>

<template>
    <RouterView />
</template>
