<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';
import { firstError } from '../../lib/presentation';
import BookCard from '../../components/BookCard.vue';
import BookCover from '../../components/BookCover.vue';

const featured = ref([]);
const email = ref('');
const subscribing = ref(false);
const notice = ref('');
const formError = ref('');

onMounted(async () => {
    try {
        const response = await api.get('/books', { params: { per_page: 3 } });
        featured.value = response.data.data;
    } catch {
        featured.value = [];
    }
});

async function subscribe() {
    subscribing.value = true;
    formError.value = '';
    notice.value = '';

    try {
        const response = await api.post('/newsletter-subscriptions', { email: email.value });
        notice.value = response.data.message;
        email.value = '';
    } catch (error) {
        formError.value = firstError(error);
    } finally {
        subscribing.value = false;
    }
}
</script>

<template>
    <section class="paper-grain relative overflow-hidden bg-ink text-cream">
        <div class="pointer-events-none absolute -right-28 -top-32 size-[420px] rounded-full border border-cream/10" />
        <div class="pointer-events-none absolute -right-8 -top-12 size-[270px] rounded-full border border-cream/10" />
        <div class="mx-auto grid max-w-7xl gap-12 px-5 py-16 md:grid-cols-[1.08fr_.92fr] md:items-center md:py-24 lg:px-8 lg:py-28">
            <div class="relative z-10 max-w-2xl">
                <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-cream/20 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.18em] text-sun">
                    <span class="size-1.5 rounded-full bg-coral" /> A little more wonder on your shelf
                </p>
                <h1 class="font-display text-5xl leading-[1.05] tracking-[-.04em] sm:text-6xl lg:text-7xl">The next book someone loves is <span class="italic text-sun">already out there.</span></h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-cream/75 sm:text-lg">We bring remarkable independent books closer to the readers who are looking for them.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <RouterLink class="inline-flex items-center gap-2 rounded-full bg-sun px-5 py-3 text-sm font-bold text-ink transition hover:bg-[#f0d99f]" :to="{ name: 'books' }">Browse the bookshelf <span aria-hidden="true">→</span></RouterLink>
                    <RouterLink class="inline-flex items-center gap-2 rounded-full border border-cream/25 px-5 py-3 text-sm font-semibold text-cream transition hover:bg-cream/10" :to="{ name: 'register' }">I’m an author</RouterLink>
                </div>
                <div class="mt-12 flex items-center gap-4 border-t border-cream/15 pt-6 text-xs text-cream/65">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl border border-cream/15 bg-cream/[.06] text-sun">
                        <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
                            <path d="M5 5.5c2.7-.8 5-.4 7 1.2v12c-2-1.6-4.3-2-7-1.2v-12Zm14 0c-2.7-.8-5-.4-7 1.2v12c2-1.6 4.3-2 7-1.2v-12Z" />
                        </svg>
                    </span>
                    <p class="m-0 max-w-sm leading-5">Independent stories, thoughtfully gathered for curious readers.</p>
                </div>
            </div>

            <div class="relative mx-auto grid w-full max-w-[500px] grid-cols-[.78fr_1fr_.78fr] items-center gap-3 sm:gap-5">
                <div class="relative z-0 mt-16 rotate-[-7deg] transition duration-500 hover:z-20 hover:rotate-0" v-if="featured[0]">
                    <BookCover :book="featured[0]" />
                    <p class="mt-3 text-center text-[10px] font-medium text-cream/60">{{ featured[0].title }}</p>
                </div>
                <div class="relative z-10 -mt-8 rotate-[2deg] transition duration-500 hover:rotate-0" v-if="featured[1]">
                    <BookCover :book="featured[1]" />
                    <p class="mt-3 text-center text-xs font-medium text-cream/75">{{ featured[1].title }}</p>
                </div>
                <div class="relative z-0 mt-16 rotate-[8deg] transition duration-500 hover:z-20 hover:rotate-0" v-if="featured[2]">
                    <BookCover :book="featured[2]" />
                    <p class="mt-3 text-center text-[10px] font-medium text-cream/60">{{ featured[2].title }}</p>
                </div>
                <div v-if="!featured.length" class="col-span-3 grid aspect-[1.2/1] place-items-center rounded-[2rem] border border-cream/15 bg-cream/5 p-10 text-center">
                    <div><p class="eyebrow !text-sun">For every curious reader</p><p class="font-display text-3xl">Your next favourite is waiting.</p></div>
                </div>
                <div class="absolute -bottom-7 -right-3 z-20 rounded-2xl bg-sun px-4 py-3 text-ink shadow-xl sm:-right-8">
                    <p class="m-0 text-[9px] font-bold uppercase tracking-[.16em] text-ink/60">Find a story</p>
                    <p class="m-0 font-display text-lg">Worth staying up for</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 md:py-20 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
            <div><p class="eyebrow mb-3">A few good places to begin</p><h2 class="m-0 font-display text-4xl tracking-tight text-ink sm:text-5xl">Featured books</h2></div>
            <RouterLink class="group inline-flex items-center gap-2 text-sm font-semibold text-moss hover:text-coral" :to="{ name: 'books' }">Explore every book <span class="transition group-hover:translate-x-1">→</span></RouterLink>
        </div>
        <div v-if="featured.length" class="grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 sm:gap-x-7 lg:grid-cols-3 lg:gap-x-9">
            <BookCard v-for="book in featured" :key="book.id" :book="book" />
        </div>
        <div v-else class="rounded-3xl border border-line bg-cream p-8 text-center text-sm text-stone">The bookshelf is getting its first titles ready. Please check back soon.</div>
    </section>

    <section class="bg-sage/55">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 md:grid-cols-[.75fr_1.25fr] md:items-center md:py-20 lg:px-8">
            <div><p class="eyebrow mb-3">Made for independent authors</p><h2 class="m-0 max-w-md font-display text-4xl leading-tight tracking-tight text-ink sm:text-5xl">Your story deserves a room full of readers.</h2></div>
            <div class="grid gap-7 sm:grid-cols-3">
                <div><span class="font-display text-3xl text-coral">01</span><h3 class="mt-2 mb-2 text-sm font-bold text-ink">Bring your book</h3><p class="m-0 text-sm leading-6 text-stone">Create a home for your title, its cover and the story behind it.</p></div>
                <div><span class="font-display text-3xl text-coral">02</span><h3 class="mt-2 mb-2 text-sm font-bold text-ink">Choose your moment</h3><p class="m-0 text-sm leading-6 text-stone">Pick a promotion that meets your launch where it is.</p></div>
                <div><span class="font-display text-3xl text-coral">03</span><h3 class="mt-2 mb-2 text-sm font-bold text-ink">Meet new readers</h3><p class="m-0 text-sm leading-6 text-stone">Book a date and let more readers discover your work.</p></div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-16 md:py-20 lg:px-8">
        <div class="paper-grain grid gap-8 overflow-hidden rounded-[2rem] bg-[#eadfbf] p-7 sm:p-10 md:grid-cols-[1fr_auto] md:items-center md:p-12">
            <div class="max-w-2xl"><p class="eyebrow mb-3">The Sunday reading list</p><h2 class="m-0 font-display text-4xl tracking-tight text-ink sm:text-5xl">A good story in your inbox.</h2><p class="mb-0 mt-4 max-w-lg text-sm leading-6 text-ink-soft">New finds, thoughtful recommendations and notes from the CraveBooks bookshelf.</p></div>
            <form class="w-full md:min-w-[360px]" @submit.prevent="subscribe">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input v-model="email" class="form-control" type="email" autocomplete="email" placeholder="Your email address" required aria-label="Email address">
                    <button class="btn-primary shrink-0" type="submit" :disabled="subscribing">{{ subscribing ? 'Joining…' : 'Count me in' }}</button>
                </div>
                <p v-if="notice" class="mb-0 mt-3 text-sm font-semibold text-moss">{{ notice }}</p>
                <p v-else-if="formError" class="mb-0 mt-3 text-sm font-semibold text-coral">{{ formError }}</p>
                <p v-else class="mb-0 mt-3 text-xs text-stone">No noise. Just books worth talking about.</p>
            </form>
        </div>
    </section>
</template>
