<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api } from '../../api';
import { firstError, formatCurrency } from '../../lib/presentation';
import BookCover from '../../components/BookCover.vue';

const route = useRoute();
const router = useRouter();
const isEditing = computed(() => Boolean(route.params.id));
const form = reactive({ title: '', description: '', price: '' });
const cover = ref(null);
const preview = ref('');
const busy = ref(false);
const loading = ref(false);
const error = ref('');
const currentCover = ref(null);

function chooseCover(event) {
    const file = event.target.files?.[0] ?? null;
    cover.value = file;

    if (preview.value.startsWith('blob:')) {
        URL.revokeObjectURL(preview.value);
    }

    preview.value = file ? URL.createObjectURL(file) : currentCover.value?.cover_url ?? '';
}

async function loadBook() {
    if (!isEditing.value) {
        return;
    }

    loading.value = true;
    error.value = '';

    try {
        const response = await api.get(`/author/books/${route.params.id}`);
        currentCover.value = response.data.data;
        Object.assign(form, {
            title: currentCover.value.title,
            description: currentCover.value.description,
            price: currentCover.value.price,
        });
        preview.value = currentCover.value.cover_url ?? '';
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
}

async function submit() {
    busy.value = true;
    error.value = '';
    const payload = new FormData();
    payload.append('title', form.title);
    payload.append('description', form.description);
    payload.append('price', form.price);

    if (cover.value) {
        payload.append('cover', cover.value);
    }

    try {
        if (isEditing.value) {
            payload.append('_method', 'PUT');
            await api.post(`/author/books/${route.params.id}`, payload);
        } else {
            if (!cover.value) {
                error.value = 'Please choose a cover image for your book.';
                busy.value = false;
                return;
            }

            await api.post('/author/books', payload);
        }

        await router.push({ name: 'author.books' });
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        busy.value = false;
    }
}

onMounted(loadBook);
watch(() => route.params.id, loadBook);
onBeforeUnmount(() => {
    if (preview.value.startsWith('blob:')) {
        URL.revokeObjectURL(preview.value);
    }
});
</script>

<template>
    <section>
        <div class="mb-7">
            <RouterLink class="mb-4 inline-flex text-sm font-semibold text-moss hover:text-coral" :to="{ name: 'author.books' }">← Back to my books</RouterLink>
            <p class="eyebrow mb-2">{{ isEditing ? 'Refresh your listing' : 'Add to your catalogue' }}</p>
            <h1 class="m-0 font-display text-4xl tracking-tight text-ink">{{ isEditing ? 'Edit book details' : 'Add a new book' }}</h1>
        </div>
        <p v-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading book details…</p>
        <form v-else class="grid gap-7 rounded-3xl border border-line bg-white p-5 sm:p-8 lg:grid-cols-[minmax(0,1fr)_270px]" @submit.prevent="submit">
            <div class="grid gap-5">
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Book title</span><input v-model="form.title" class="form-control" type="text" maxlength="255" required></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Description</span><textarea v-model="form.description" class="form-control min-h-48 resize-y" maxlength="20000" placeholder="Give readers a reason to turn the first page…" required /></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">List price (USD)</span><div class="relative"><span class="absolute left-4 top-1/2 -translate-y-1/2 text-stone">$</span><input v-model="form.price" class="form-control pl-9" type="number" min="0" max="999999.99" step="0.01" required></div><span class="mt-2 block text-xs text-stone">Reader-facing list price: {{ form.price ? formatCurrency(form.price) : '—' }}</span></label>
                <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Cover image</span><input class="form-control file:mr-4 file:rounded-full file:border-0 file:bg-sage file:px-4 file:py-2 file:text-xs file:font-bold file:text-ink" type="file" accept="image/jpeg,image/png,image/webp" :required="!isEditing" @change="chooseCover"><span class="mt-2 block text-xs text-stone">JPG, PNG or WebP up to 4 MB.</span></label>
                <p v-if="error" class="m-0 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm font-medium text-coral">{{ error }}</p>
                <div class="flex flex-wrap gap-3 border-t border-line pt-5"><button class="btn-primary" type="submit" :disabled="busy">{{ busy ? 'Saving…' : isEditing ? 'Save changes' : 'Add book to shelf' }}</button><RouterLink class="btn-secondary" :to="{ name: 'author.books' }">Cancel</RouterLink></div>
            </div>
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <p class="mb-3 text-xs font-bold uppercase tracking-[.14em] text-stone">Cover preview</p>
                <BookCover :book="{ title: form.title || 'Your book title', author: { name: 'Your name' }, cover_url: preview }" />
                <p class="mb-0 mt-4 text-xs leading-5 text-stone">A clear, portrait cover helps readers recognise your book at a glance.</p>
            </aside>
        </form>
    </section>
</template>
