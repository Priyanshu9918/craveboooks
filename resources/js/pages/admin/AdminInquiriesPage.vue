<script setup>
import { onMounted, reactive, ref } from 'vue';
import { api } from '../../api';
import { formatDate, firstError } from '../../lib/presentation';

const inquiries = ref([]);
const drafts = reactive({});
const replyingTo = ref(null);
const loading = ref(true);
const error = ref('');
const notice = ref('');

async function loadInquiries() {
    try {
        const response = await api.get('/admin/contact-inquiries');
        inquiries.value = response.data.data;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        loading.value = false;
    }
}

async function sendReply(inquiry) {
    replyingTo.value = inquiry.id;
    error.value = '';
    notice.value = '';

    try {
        const response = await api.post(`/admin/contact-inquiries/${inquiry.id}/reply`, { reply: drafts[inquiry.id] });
        const index = inquiries.value.findIndex((item) => item.id === inquiry.id);
        inquiries.value[index] = response.data.data;
        drafts[inquiry.id] = '';
        notice.value = `Reply sent to ${inquiry.email}.`;
    } catch (exception) {
        error.value = firstError(exception);
    } finally {
        replyingTo.value = null;
    }
}

onMounted(loadInquiries);
</script>

<template>
    <section>
        <div class="mb-7"><p class="eyebrow mb-2">Reader notes</p><h1 class="m-0 font-display text-4xl tracking-tight text-ink">Contact inquiries</h1><p class="mb-0 mt-2 text-sm text-stone">Reply to a note and it will be emailed to its sender.</p></div>
        <p v-if="notice" class="mb-5 rounded-xl bg-sage px-4 py-3 text-sm font-semibold text-moss">{{ notice }}</p>
        <p v-if="error" class="mb-5 rounded-xl bg-[#f7e4de] px-4 py-3 text-sm text-coral">{{ error }}</p>
        <div v-if="loading" class="rounded-2xl border border-line bg-white p-8 text-center text-sm text-stone">Loading inquiries…</div>
        <div v-else-if="inquiries.length" class="grid gap-4">
            <article v-for="inquiry in inquiries" :key="inquiry.id" class="rounded-2xl border border-line bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div><div class="flex flex-wrap items-center gap-2"><h2 class="m-0 font-display text-2xl text-ink">{{ inquiry.name }}</h2><span class="rounded-full px-2.5 py-1 text-[9px] font-bold uppercase tracking-[.13em]" :class="inquiry.status === 'replied' ? 'bg-sage text-moss' : 'bg-[#f3e7cb] text-ink'">{{ inquiry.status }}</span></div><a class="mt-1 inline-flex break-all text-sm font-medium text-moss hover:text-coral" :href="`mailto:${inquiry.email}`">{{ inquiry.email }}</a></div>
                    <time class="text-xs text-stone">{{ formatDate(inquiry.created_at) }}</time>
                </div>
                <p class="mb-0 mt-5 whitespace-pre-line rounded-xl bg-paper/75 p-4 text-sm leading-6 text-ink-soft">{{ inquiry.message }}</p>
                <div v-if="inquiry.status === 'replied'" class="mt-4 border-l-2 border-moss pl-4"><p class="mb-1 text-[10px] font-bold uppercase tracking-[.15em] text-moss">Reply sent {{ formatDate(inquiry.replied_at) }}</p><p class="m-0 whitespace-pre-line text-sm leading-6 text-ink-soft">{{ inquiry.reply }}</p></div>
                <form v-else class="mt-5" @submit.prevent="sendReply(inquiry)">
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-ink">Write a reply</span><textarea v-model="drafts[inquiry.id]" class="form-control min-h-28 resize-y" maxlength="10000" placeholder="A thoughtful note back…" required /></label>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3"><p class="m-0 text-xs text-stone">The inquiry is marked replied after the email is accepted.</p><button class="btn-primary" type="submit" :disabled="replyingTo === inquiry.id">{{ replyingTo === inquiry.id ? 'Sending…' : 'Send reply' }} <span aria-hidden="true">→</span></button></div>
                </form>
            </article>
        </div>
        <div v-else class="rounded-3xl border border-dashed border-line bg-white px-6 py-14 text-center"><p class="mb-2 font-display text-3xl text-ink">All caught up.</p><p class="m-0 text-sm text-stone">New contact messages will appear here.</p></div>
    </section>
</template>
