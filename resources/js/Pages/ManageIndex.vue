<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { Check, Pencil, Plus, Search, Trash2, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import Badge from '@/Components/Badge.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Pagination from '@/Components/Pagination.vue';
import SmartImage from '@/Components/SmartImage.vue';
import { date, label, money, time } from '@/lib';

const props = defineProps({ area: String, resource: Object, columns: Array, rows: Object, q: String });
const term = ref(props.q);
watch(() => props.resource.key, () => (term.value = props.q));
const base = () => `/${props.area}/manage/${props.resource.key}`;
const search = () => router.get(base(), term.value ? { q: term.value } : {}, { preserveState: true });
const remove = (row) => window.confirm(`Delete this ${props.resource.singular}? This cannot be undone.`) && router.delete(`${base()}/${row.id}`, { preserveScroll: true });
const show = (value, type) => {
    if (value === null || value === undefined || value === '') return '';
    if (type === 'money') return money(value);
    if (type === 'date') return date(value);
    if (type === 'datetime') return `${date(value)} ${time(value)}`;
    return typeof value === 'string' && value.includes('_') && !value.includes('@') && !value.includes(' ') ? label(value) : value;
};
</script>

<template>
    <Head :title="resource.label" />
    <DashHead :title="resource.label">
        <form role="search" class="flex gap-1" @submit.prevent="search">
            <input v-model="term" type="search" class="input !w-44 sm:!w-64" placeholder="Search" :aria-label="`Search ${resource.label}`" />
            <button class="btn btn-line btn-sm !min-h-11" aria-label="Search"><Search class="size-4" /></button>
        </form>
        <Link v-if="resource.canCreate" :href="`${base()}/create`" class="btn"><Plus class="size-4" />Add {{ resource.singular }}</Link>
    </DashHead>
    <EmptyState v-if="!rows.data.length" :text="q ? 'Nothing matches your search.' : `No ${resource.label.toLowerCase()} yet.`" />
    <!-- A table on wide screens, stacked cards on phones. -->
    <div v-else class="md:overflow-x-auto md:border-t-4 md:border-deep md:bg-white md:p-2">
        <table class="w-full text-left text-sm">
            <thead class="sr-only md:not-sr-only"><tr><th v-for="c in columns" :key="c.name" scope="col" class="p-3">{{ c.label }}</th><th scope="col" class="p-3 text-right">Actions</th></tr></thead>
            <tbody class="block md:table-row-group">
                <tr v-for="row in rows.data" :key="row.id" class="mb-3 block rounded-2xl bg-white p-3 md:mb-0 md:table-row md:rounded-none md:border-t md:border-soft md:p-0">
                    <td v-for="c in columns" :key="c.name" class="flex items-center justify-between gap-3 py-1 md:table-cell md:p-3">
                        <span class="font-semibold md:hidden">{{ c.label }}</span>
                        <SmartImage v-if="c.type === 'image'" :src="row[c.name]" :alt="c.label" class="size-12 rounded-lg" />
                        <template v-else-if="c.type === 'bool'"><component :is="row[c.name] ? Check : X" class="size-5" :class="row[c.name] ? 'text-clay' : 'text-quiet'" :aria-label="row[c.name] ? 'Yes' : 'No'" /></template>
                        <Badge v-else-if="c.type === 'status'" :value="row[c.name]" />
                        <span v-else class="min-w-0 text-right break-words md:text-left">{{ show(row[c.name], c.type) }}</span>
                    </td>
                    <td class="block pt-2 md:table-cell md:p-3">
                        <div class="flex justify-end gap-1.5">
                            <Link :href="`${base()}/${row.id}/edit`" class="btn btn-line btn-sm"><Pencil class="size-4" />Edit</Link>
                            <button v-if="resource.canDelete" type="button" class="btn btn-danger btn-sm" aria-label="Delete" @click="remove(row)"><Trash2 class="size-4" /></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <Pagination :data="rows" />
</template>
