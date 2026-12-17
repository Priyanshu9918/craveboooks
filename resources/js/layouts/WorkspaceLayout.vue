<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { currentUser, signOut } from '../auth';
import WorkspaceIcon from '../components/WorkspaceIcon.vue';

const props = defineProps({
    role: {
        type: String,
        required: true,
        validator: (value) => ['admin', 'author'].includes(value),
    },
});

const route = useRoute();
const router = useRouter();

const links = computed(() => props.role === 'admin' ? [
    { label: 'Overview', name: 'admin.dashboard', icon: 'overview' },
    { label: 'Authors', name: 'admin.authors', icon: 'authors' },
    { label: 'Promotion orders', name: 'admin.orders', icon: 'orders' },
    { label: 'Contact inquiries', name: 'admin.inquiries', icon: 'inquiries' },
    { label: 'Newsletter', name: 'admin.subscribers', icon: 'newsletter' },
] : [
    { label: 'Overview', name: 'author.dashboard', icon: 'overview' },
    { label: 'My books', name: 'author.books', icon: 'books' },
    { label: 'Promote a book', name: 'author.promotions', icon: 'promote' },
    { label: 'My promotions', name: 'author.orders', icon: 'orders' },
]);

const workspaceName = computed(() => props.role === 'admin' ? 'Admin workspace' : 'Author studio');
const routeTitles = {
    'author.book-create': 'Add a book',
    'author.book-edit': 'Edit book details',
    'author.checkout': 'Review promotion',
};
const pageTitle = computed(() => routeTitles[route.name] ?? links.value.find((link) => link.name === route.name)?.label ?? workspaceName.value);
const initials = computed(() => (currentUser.value?.name ?? 'CraveBooks')
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0])
    .join('')
    .toUpperCase());

function isLinkActive(link) {
    if (route.name === link.name) {
        return true;
    }

    if (props.role === 'author' && link.name === 'author.books') {
        return ['author.book-create', 'author.book-edit'].includes(route.name);
    }

    if (props.role === 'author' && link.name === 'author.promotions') {
        return route.name === 'author.checkout';
    }

    return false;
}

async function logout() {
    await signOut();
    await router.push({ name: 'home' });
}
</script>

<template>
    <div class="min-h-screen bg-[#f5f6f2] text-ink lg:grid lg:grid-cols-[264px_minmax(0,1fr)]">
        <aside class="sticky top-0 hidden h-screen flex-col bg-ink px-5 py-6 text-cream lg:flex">
            <RouterLink :to="{ name: 'home' }" class="flex items-center gap-3 text-cream no-underline">
                <span class="grid size-11 place-items-center rounded-2xl bg-sun text-ink shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true">
                        <path d="M5 5.5c2.7-.8 5-.4 7 1.2v12c-2-1.6-4.3-2-7-1.2v-12Zm14 0c-2.7-.8-5-.4-7 1.2v12c2-1.6 4.3-2 7-1.2v-12Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                    </svg>
                </span>
                <span>
                    <span class="block font-display text-xl leading-none tracking-tight">CraveBooks</span>
                    <span class="mt-1.5 block text-[9px] font-semibold uppercase tracking-[.2em] text-cream/55">Find your next read</span>
                </span>
            </RouterLink>

            <div class="mt-9 rounded-2xl border border-white/10 bg-white/[.06] px-3.5 py-3">
                <p class="mb-1 text-[9px] font-bold uppercase tracking-[.18em] text-sun">{{ props.role === 'admin' ? 'Team desk' : 'Your workspace' }}</p>
                <p class="m-0 text-sm font-semibold text-cream">{{ workspaceName }}</p>
            </div>

            <p class="mb-2 mt-8 px-3 text-[10px] font-bold uppercase tracking-[.19em] text-cream/50">Workspace</p>
            <nav class="grid gap-1.5" :aria-label="`${workspaceName} navigation`">
                <RouterLink
                    v-for="link in links"
                    :key="link.name"
                    :to="{ name: link.name }"
                    :aria-current="isLinkActive(link) ? 'page' : undefined"
                    :class="[
                        'group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                        isLinkActive(link) ? 'bg-white/10 text-cream shadow-[inset_3px_0_0_#e6c582]' : 'text-cream/70 hover:bg-white/[.07] hover:text-cream',
                    ]"
                >
                    <span :class="[
                        'grid size-8 place-items-center rounded-lg transition',
                        isLinkActive(link) ? 'bg-sun text-ink' : 'bg-white/[.06] text-cream/75 group-hover:bg-white/10 group-hover:text-sun',
                    ]">
                        <WorkspaceIcon :name="link.icon" />
                    </span>
                    <span class="flex-1">{{ link.label }}</span>
                    <span v-if="isLinkActive(link)" class="size-1.5 rounded-full bg-sun" aria-hidden="true" />
                </RouterLink>
            </nav>

            <div class="mt-auto rounded-2xl border border-white/10 bg-white/[.055] p-4">
                <p class="mb-2 text-[9px] font-bold uppercase tracking-[.18em] text-sun">{{ props.role === 'admin' ? 'Reader care' : 'Your next step' }}</p>
                <p class="m-0 text-xs leading-5 text-cream/65">{{ props.role === 'admin' ? 'Thoughtful replies help readers feel heard.' : 'A clear book listing helps readers find your story.' }}</p>
                <RouterLink
                    class="mt-3 inline-flex text-xs font-semibold text-sun transition hover:text-white"
                    :to="{ name: props.role === 'admin' ? 'admin.inquiries' : 'author.book-create' }"
                >
                    {{ props.role === 'admin' ? 'Review inquiries' : 'Add a book' }} <span class="ml-1" aria-hidden="true">→</span>
                </RouterLink>
            </div>

            <RouterLink :to="{ name: 'books' }" class="mt-5 flex items-center gap-2 px-3 text-xs font-medium text-cream/55 transition hover:text-cream">
                <span aria-hidden="true">↗</span> View public bookshelf
            </RouterLink>
        </aside>

        <div class="flex min-h-screen min-w-0 flex-col">
            <header class="sticky top-0 z-30 border-b border-line/80 bg-[#fffefa]/95 backdrop-blur-xl">
                <div class="flex min-h-[76px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-9">
                    <div class="min-w-0">
                        <RouterLink :to="{ name: 'home' }" class="font-display text-lg tracking-tight text-ink lg:hidden">CraveBooks<span class="text-coral">.</span></RouterLink>
                        <p class="m-0 hidden text-[9px] font-bold uppercase tracking-[.2em] text-stone lg:block">{{ workspaceName }}</p>
                        <p class="m-0 hidden truncate pt-0.5 font-display text-xl leading-tight tracking-tight text-ink sm:block">{{ pageTitle }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <RouterLink :to="{ name: 'books' }" class="hidden items-center gap-2 rounded-xl border border-line px-3.5 py-2.5 text-xs font-semibold text-ink-soft transition hover:border-moss hover:bg-paper sm:inline-flex">
                            Public site <span aria-hidden="true">↗</span>
                        </RouterLink>
                        <RouterLink
                            v-if="props.role === 'author'"
                            :to="{ name: 'author.book-create' }"
                            class="hidden items-center gap-2 rounded-xl bg-ink px-3.5 py-2.5 text-xs font-semibold text-cream transition hover:bg-ink-soft sm:inline-flex"
                        >
                            <span aria-hidden="true">＋</span> Add book
                        </RouterLink>
                        <div class="flex items-center gap-2.5 pl-1 sm:border-l sm:border-line sm:pl-3.5">
                            <span class="grid size-9 place-items-center rounded-full bg-sage text-xs font-bold text-moss">{{ initials }}</span>
                            <span class="hidden min-w-0 sm:block">
                                <span class="block max-w-36 truncate text-[13px] font-semibold text-ink">{{ currentUser?.name }}</span>
                                <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-[.12em] text-stone">{{ props.role }}</span>
                            </span>
                        </div>
                        <button class="grid size-9 place-items-center rounded-xl text-stone transition hover:bg-paper hover:text-coral" type="button" aria-label="Sign out" title="Sign out" @click="logout">
                            <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                            </svg>
                        </button>
                    </div>
                </div>
            </header>

            <nav class="flex gap-2 overflow-x-auto border-b border-line bg-white px-4 py-3 lg:hidden" :aria-label="`${workspaceName} navigation`">
                <RouterLink
                    v-for="link in links"
                    :key="link.name"
                    :to="{ name: link.name }"
                    :aria-current="isLinkActive(link) ? 'page' : undefined"
                    :class="[
                        'flex shrink-0 items-center gap-2 rounded-xl border px-3 py-2 text-[13px] font-semibold transition',
                        isLinkActive(link) ? 'border-ink bg-ink text-cream' : 'border-line bg-[#fffefa] text-ink-soft hover:border-moss',
                    ]"
                >
                    <WorkspaceIcon :name="link.icon" />
                    {{ link.label }}
                </RouterLink>
            </nav>

            <main class="mx-auto w-full max-w-[1600px] flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-9 lg:py-10">
                <slot />
            </main>

            <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-line/80 px-4 py-4 text-[10px] font-medium text-stone sm:px-6 lg:px-9">
                <span>CRAVEBOOKS <span class="mx-1 text-coral">/</span> {{ workspaceName.toUpperCase() }}</span>
                <span>Good books find their people.</span>
            </footer>
        </div>
    </div>
</template>
