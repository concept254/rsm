<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { Clock, LoaderCircle, Mail, MapPin, MessageCircle, Navigation, Phone, Send } from '@lucide/vue';
import { computed, ref } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import Field from '@/Components/Field.vue';
import PageHead from '@/Components/PageHead.vue';
import SocialLinks from '@/Components/SocialLinks.vue';
import { useSite, useUser } from '@/lib';

const props = defineProps({ topics: Array, topic: String });
const site = useSite();
const user = useUser();
const mapReady = ref(false);
const query = computed(() => encodeURIComponent(site.value.map_query || site.value.address || 'Rosebank Sunday Market'));
const form = useForm({ name: user.value?.name || '', email: user.value?.email || '', phone: user.value?.phone || '', topic: props.topic, message: '', website: '' });
const send = () => form.post('/contact', { preserveScroll: true, onSuccess: () => form.reset('message') });
</script>

<template>
    <Head title="Contact us" />
    <PageHead title="Contact us" eyebrow="Say hello" intro="Questions about visiting, trading, advertising or an order." :icon="Mail" :art="2" />
    <div class="wrap relative z-10 grid gap-6 py-8 lg:-mt-16 lg:grid-cols-2 lg:pt-0">
        <form class="card grid content-start gap-4 shadow-xl sm:grid-cols-2 sm:!p-10" @submit.prevent="send">
            <h2 class="text-2xl sm:col-span-2">Send a message</h2>
            <Field v-model="form.name" label="Your name" required :error="form.errors.name" />
            <Field v-model="form.email" label="Email" type="email" required :error="form.errors.email" />
            <Field v-model="form.phone" label="Phone" type="tel" :error="form.errors.phone" />
            <Field v-model="form.topic" label="About" type="select" required :options="topics.map((t) => [t, t])" :error="form.errors.topic" />
            <Field v-model="form.message" label="Message" type="textarea" required :rows="6" :error="form.errors.message" class="sm:col-span-2" />
            <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />
            <button class="btn sm:col-span-2" :disabled="form.processing"><Send class="size-4" />{{ form.processing ? 'Sending' : 'Send message' }}</button>
        </form>
        <div class="grid content-start gap-4">
            <ul class="card grid gap-3 !bg-canvas sm:!p-8">
                <li class="flex gap-3"><MapPin class="size-5 shrink-0 text-clay" />{{ site.address }}</li>
                <li class="flex gap-3"><Clock class="size-5 shrink-0 text-clay" />{{ site.hours }}</li>
                <li v-if="site.phone" class="flex gap-3"><Phone class="size-5 shrink-0 text-clay" /><span>Visitors: <a class="underline" :href="`tel:${site.phone.replace(/\s/g, '')}`">{{ site.phone }}</a></span></li>
                <li v-if="site.phone_traders" class="flex gap-3"><Phone class="size-5 shrink-0 text-clay" /><span>Traders: <a class="underline" :href="`tel:${site.phone_traders.replace(/\s/g, '')}`">{{ site.phone_traders }}</a></span></li>
                <li class="flex gap-3 break-all"><Mail class="size-5 shrink-0 text-clay" /><a class="underline" :href="`mailto:${site.email}`">{{ site.email }}</a></li>
                <li v-if="site.whatsapp" class="flex gap-3"><MessageCircle class="size-5 shrink-0 text-clay" /><a class="underline" :href="`https://wa.me/${site.whatsapp.replace(/\D/g, '')}`" target="_blank" rel="noopener">Chat on WhatsApp</a></li>
            </ul>
            <div class="relative h-80 overflow-hidden rounded-2xl bg-soft">
                <div v-if="!mapReady" class="absolute inset-0 grid place-items-center"><LoaderCircle class="size-8 animate-spin text-clay" aria-label="Loading map" /></div>
                <iframe :src="`https://maps.google.com/maps?q=${query}&z=16&output=embed`" title="Map to the market" class="relative h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" @load="mapReady = true"></iframe>
            </div>
            <a :href="`https://www.google.com/maps/dir/?api=1&destination=${query}`" target="_blank" rel="noopener" class="btn"><Navigation class="size-4" />Get directions</a>
            <SocialLinks />
        </div>
    </div>
    <AdSlot placement="directory" />
</template>
