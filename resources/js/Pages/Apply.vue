<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ImagePlus, Tent } from '@lucide/vue';
import { computed } from 'vue';
import Field from '@/Components/Field.vue';
import PageHead from '@/Components/PageHead.vue';
import { useUser } from '@/lib';

defineProps({ open: Boolean });
const page = usePage();
const user = useUser();
const form = useForm({ business_name: '', phone: user.value?.phone || '', category: null, product_type: null, description: '', motivation: '', online_links: '', alternate_name: '', alternate_phone: '', photos: [], acknowledge: false });
const photoError = computed(() => Object.entries(form.errors).find(([key]) => key.startsWith('photos'))?.[1]);
const send = () => form.post('/apply', { forceFormData: true });
</script>

<template>
    <Head title="Apply to trade" />
    <PageHead compact title="Apply to trade" intro="Tell us about your goods. The market team reviews every application." :icon="Tent" />
    <div class="wrap !max-w-3xl py-8">
        <div v-if="open" class="card grid justify-items-start gap-3"><p>Your application is waiting for review. We will email you when there is a decision.</p><Link href="/account" class="btn">View my application</Link></div>
        <form v-else class="card grid gap-4 sm:grid-cols-2" @submit.prevent="send">
            <Field v-model="form.business_name" label="Business or stall name" required :error="form.errors.business_name" />
            <Field v-model="form.phone" label="Phone" type="tel" required :error="form.errors.phone" />
            <Field v-model="form.category" label="Category" type="select" required :options="page.props.categories.map((c) => [c, c])" :error="form.errors.category" />
            <Field v-model="form.product_type" label="Goods are" type="select" required :options="[['new', 'New'], ['second_hand', 'Second hand']]" :error="form.errors.product_type" />
            <Field v-model="form.description" label="What do you sell?" type="textarea" required :error="form.errors.description" class="sm:col-span-2" />
            <Field v-model="form.motivation" label="Why this market?" type="textarea" :rows="3" :error="form.errors.motivation" class="sm:col-span-2" />
            <Field v-model="form.online_links" label="Website or social links" :error="form.errors.online_links" class="sm:col-span-2" />
            <Field v-model="form.alternate_name" label="Second contact person" :error="form.errors.alternate_name" />
            <Field v-model="form.alternate_phone" label="Their phone" type="tel" :error="form.errors.alternate_phone" />
            <label class="sm:col-span-2"><span class="label flex items-center gap-2"><ImagePlus class="size-4" />Photos of your goods <span class="font-normal text-quiet">(up to 6, 5 MB each)</span></span>
                <input type="file" multiple accept="image/jpeg,image/png,image/webp" class="input" @change="form.photos = Array.from($event.target.files)" />
                <span v-if="photoError" class="error block">{{ photoError }}</span></label>
            <Field v-model="form.acknowledge" type="checkbox" required label="I understand that applying does not guarantee a space and that trading fees apply." :error="form.errors.acknowledge" class="sm:col-span-2" />
            <button class="btn sm:col-span-2" :disabled="form.processing">{{ form.processing ? 'Sending application' : 'Send application' }}</button>
        </form>
    </div>
</template>
