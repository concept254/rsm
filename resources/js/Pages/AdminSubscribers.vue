<script setup>
import { Head } from '@inertiajs/vue3';
import { Download, Mail } from '@lucide/vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Pagination from '@/Components/Pagination.vue';
import { date } from '@/lib';

defineProps({ subscribers: Object });
</script>

<template>
    <Head title="Subscribers" />
    <DashHead title="Subscribers" intro="The download includes each person's unsubscribe link. Put it in every newsletter." :icon="Mail">
        <a href="/admin/subscribers/export" class="btn btn-sm"><Download class="size-4" />Download CSV</a>
    </DashHead>
    <EmptyState v-if="!subscribers.data.length" text="No subscribers yet." />
    <div v-else class="card">
        <table class="w-full text-left text-sm">
            <thead><tr><th scope="col" class="py-2">Email</th><th scope="col" class="hidden md:table-cell">First name</th><th scope="col" class="hidden sm:table-cell">Joined</th><th scope="col">Status</th></tr></thead>
            <tbody><tr v-for="s in subscribers.data" :key="s.id" class="border-t border-soft"><td class="py-2 break-all">{{ s.email }}</td><td class="hidden md:table-cell">{{ s.first_name }}</td><td class="hidden sm:table-cell">{{ date(s.date) }}</td><td>{{ s.active ? 'Active' : 'Unsubscribed' }}</td></tr></tbody>
        </table>
    </div>
    <Pagination :data="subscribers" />
</template>
