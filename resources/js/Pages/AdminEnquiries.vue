<script setup>
import { Head, router } from '@inertiajs/vue3';
import { Check, MessageSquare, Reply, RotateCcw } from '@lucide/vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Pagination from '@/Components/Pagination.vue';
import { date } from '@/lib';

defineProps({ enquiries: Object });
const toggle = (e) => router.patch(`/admin/enquiries/${e.id}`, {}, { preserveScroll: true });
</script>

<template>
    <Head title="Enquiries" />
    <DashHead title="Enquiries" intro="Messages from the contact form." :icon="MessageSquare" />
    <EmptyState v-if="!enquiries.data.length" text="No messages yet." />
    <article v-for="e in enquiries.data" :key="e.id" class="card mb-3" :class="e.is_handled && 'opacity-70'">
        <h2 class="text-lg">{{ e.topic }}, from {{ e.name }}</h2>
        <p class="text-sm text-quiet">{{ date(e.date) }}, {{ e.email }} {{ e.phone }}</p>
        <p class="mt-2 break-words whitespace-pre-line">{{ e.message }}</p>
        <div class="mt-3 flex flex-wrap gap-2">
            <a :href="`mailto:${e.email}?subject=${encodeURIComponent(`Rosebank Sunday Market: ${e.topic}`)}`" class="btn btn-sm"><Reply class="size-4" />Reply by email</a>
            <button type="button" class="btn btn-line btn-sm" @click="toggle(e)"><component :is="e.is_handled ? RotateCcw : Check" class="size-4" />{{ e.is_handled ? 'Reopen' : 'Mark handled' }}</button>
        </div>
    </article>
    <Pagination :data="enquiries" />
</template>
