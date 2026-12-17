<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { currentUser, dashboardRoute, signOut } from '../auth';

const router = useRouter();
const route = useRoute();
const menuOpen = ref(false);

function isNavActive(name) {
    if (name === 'books') {
        return ['books', 'book-detail'].includes(route.name);
    }

    return route.name === name;
}

async function logout() {
    await signOut();
    menuOpen.value = false;
    await router.push({ name: 'home' });
}
</script>

<template>
    <header class="relative z-20 border-b border-ink/10 bg-paper/90 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 lg:px-8">
            <RouterLink :to="{ name: 'home' }" class="flex shrink-0 items-center gap-3 text-ink no-underline">
                <span class="grid size-10 place-items-center rounded-full bg-ink text-sun">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true">
                        <path d="M5 5.5c2.7-.8 5-.4 7 1.2v12c-2-1.6-4.3-2-7-1.2v-12Zm14 0c-2.7-.8-5-.4-7 1.2v12c2-1.6 4.3-2 7-1.2v-12Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                    </svg>
                </span>
                <span>
                    <span class="block font-display text-xl leading-none tracking-tight">CraveBooks</span>
                    <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[.22em] text-stone">Find your next read</span>
                </span>
            </RouterLink>

            <button class="grid size-10 place-items-center rounded-full border border-ink/15 text-ink md:hidden" type="button" :aria-expanded="menuOpen" aria-label="Toggle navigation" @click="menuOpen = !menuOpen">
                <span class="text-lg">{{ menuOpen ? '×' : '☰' }}</span>
            </button>

            <nav :class="menuOpen ? 'absolute left-0 right-0 top-full flex flex-col gap-1 border-b border-line bg-paper px-5 py-4 shadow-lg md:static md:flex md:flex-row md:items-center md:gap-8 md:border-0 md:bg-transparent md:p-0 md:shadow-none' : 'hidden items-center gap-8 md:flex'" aria-label="Main navigation">
                <RouterLink
                    :class="[
                        'rounded-full px-3 py-2 text-sm transition',
                        isNavActive('books') ? 'bg-sage/70 font-semibold text-ink' : 'font-medium text-ink-soft hover:bg-white/70 hover:text-coral',
                    ]"
                    :aria-current="isNavActive('books') ? 'page' : undefined"
                    :to="{ name: 'books' }"
                    @click="menuOpen = false"
                >Browse books</RouterLink>
                <RouterLink
                    :class="[
                        'rounded-full px-3 py-2 text-sm transition',
                        isNavActive('contact') ? 'bg-sage/70 font-semibold text-ink' : 'font-medium text-ink-soft hover:bg-white/70 hover:text-coral',
                    ]"
                    :aria-current="isNavActive('contact') ? 'page' : undefined"
                    :to="{ name: 'contact' }"
                    @click="menuOpen = false"
                >Contact</RouterLink>
                <RouterLink v-if="currentUser" class="btn-secondary mt-2 md:mt-0" :to="dashboardRoute()" @click="menuOpen = false">My dashboard <span aria-hidden="true">↗</span></RouterLink>
                <template v-else>
                    <RouterLink class="btn-primary mt-2 md:mt-0" :aria-current="route.name === 'login' ? 'page' : undefined" :to="{ name: 'login' }" @click="menuOpen = false">Sign in</RouterLink>
                    <RouterLink :class="['btn-secondary mt-2 md:mt-0', route.name === 'register' ? 'bg-sage' : '']" :aria-current="route.name === 'register' ? 'page' : undefined" :to="{ name: 'register' }" @click="menuOpen = false">Register</RouterLink>
                </template>
                <button v-if="currentUser" class="mt-2 text-left text-sm font-medium text-stone hover:text-coral md:mt-0" type="button" @click="logout">Sign out</button>
            </nav>
        </div>
    </header>
</template>
