<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { Settings } from '@lucide/vue';
import DashHead from '@/Components/DashHead.vue';
import Field from '@/Components/Field.vue';
import { label } from '@/lib';

const props = defineProps({ values: Object });
const form = useForm({ ...props.values });
const groups = [
    ['Contact details', ['phone', 'phone_traders', 'email', 'whatsapp', 'address', 'map_query', 'hours']],
    ['Social media', ['facebook', 'instagram', 'tiktok', 'x', 'youtube']],
    ['Booking fees (rand) and banking', ['fee_stall', 'fee_table', 'fee_extra_table', 'fee_boot_sale', 'bank_details']],
    ['Home page', ['hero_fallback_url']],
];
const names = { phone: 'Visitor phone', phone_traders: 'Trader phone', map_query: 'Map search text', fee_stall: 'Stall fee', fee_table: 'Table fee', fee_extra_table: 'Extra table fee', fee_boot_sale: 'Boot sale bay fee', hero_fallback_url: 'Slideshow fallback image address', tiktok: 'TikTok', x: 'X (Twitter)', youtube: 'YouTube', whatsapp: 'WhatsApp number' };
const type = (key) => (key.startsWith('fee_') ? 'number' : key === 'bank_details' || key === 'address' ? 'textarea' : key === 'email' ? 'email' : ['facebook', 'instagram', 'tiktok', 'x', 'youtube', 'hero_fallback_url'].includes(key) ? 'url' : 'text');
const save = () => form.put('/admin/settings', { preserveScroll: true });
</script>

<template>
    <Head title="Settings" />
    <DashHead title="Settings" intro="Details shown across the website." :icon="Settings" />
    <form class="grid max-w-3xl gap-4" @submit.prevent="save">
        <fieldset v-for="[title, keys] in groups" :key="title" class="card grid gap-4 sm:grid-cols-2">
            <legend class="float-left mb-1 font-display text-lg font-bold sm:col-span-2">{{ title }}</legend>
            <Field v-for="key in keys" :key="key" v-model="form[key]" :label="names[key] || label(key)" :type="type(key)" :required="key.startsWith('fee_') || key === 'email'" :error="form.errors[key]" class="clear-both" />
        </fieldset>
        <p v-if="Object.keys(form.errors).length" class="error" role="alert">Some settings need attention.</p>
        <button class="btn justify-self-start" :disabled="form.processing">Save settings</button>
    </form>
</template>
