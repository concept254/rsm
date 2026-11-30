<script setup>
import { Head, router } from '@inertiajs/vue3';
import { Check, ClipboardCheck, Hourglass, X } from '@lucide/vue';
import { reactive, ref } from 'vue';
import Badge from '@/Components/Badge.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import SmartImage from '@/Components/SmartImage.vue';
import { date, label } from '@/lib';

defineProps({ items: Array });
const notes = reactive({});
const busy = ref(null);
const filter = ref('');
const decide = (item, decision) => {
    const key = `${item.type}-${item.id}`;
    busy.value = key;
    router.post(`/admin/approvals/${item.type}/${item.id}`, { decision, note: notes[key] || null }, { preserveScroll: true, onFinish: () => (busy.value = null) });
};
const names = { application: 'Trader application', store: 'Store', product: 'Product', special: 'Special', photo: 'Photo', story: 'News story' };
</script>

<template>
    <Head title="Approvals" />
    <DashHead title="Approvals" intro="Nothing from traders or staff shows on the website until it is approved." :icon="ClipboardCheck">
        <select v-model="filter" class="input !w-auto" aria-label="Show type">
            <option value="">Everything ({{ items.length }})</option>
            <option v-for="(name, key) in names" :key="key" :value="key">{{ name }} ({{ items.filter((i) => i.type === key).length }})</option>
        </select>
    </DashHead>
    <EmptyState v-if="!items.length" text="All caught up. Nothing is waiting for approval." />
    <div class="grid gap-3 xl:grid-cols-2">
        <article v-for="item in items.filter((i) => !filter || i.type === filter)" :key="`${item.type}-${item.id}`" class="card">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div><h2 class="text-lg">{{ item.title }}</h2><p class="text-sm text-quiet">{{ names[item.type] || label(item.type) }}, sent {{ date(item.date) }}</p></div>
                <Badge :value="item.status" />
            </div>
            <ul v-if="item.images.length" class="mt-3 flex flex-wrap gap-2">
                <li v-for="src in item.images" :key="src"><a :href="src" target="_blank" rel="noopener"><SmartImage :src="src" :alt="item.title" class="size-24 rounded-xl" /></a></li>
            </ul>
            <dl class="mt-3 grid gap-2 text-sm">
                <div v-for="(value, key) in item.details" :key="key"><dt class="font-semibold">{{ key }}</dt><dd class="max-h-40 overflow-y-auto break-words whitespace-pre-line">{{ value }}</dd></div>
            </dl>
            <label class="mt-3 block"><span class="label">Note to the sender <span class="font-normal text-quiet">(optional)</span></span><input v-model="notes[`${item.type}-${item.id}`]" class="input" maxlength="500" /></label>
            <div class="mt-3 flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm" :disabled="busy !== null" @click="decide(item, 'approved')"><Check class="size-4" />Approve</button>
                <button v-if="item.type === 'application' && item.status !== 'waitlisted'" type="button" class="btn btn-line btn-sm" :disabled="busy !== null" @click="decide(item, 'waitlisted')"><Hourglass class="size-4" />Waitlist</button>
                <button type="button" class="btn btn-danger btn-sm" :disabled="busy !== null" @click="decide(item, 'declined')"><X class="size-4" />Decline</button>
            </div>
        </article>
    </div>
</template>
