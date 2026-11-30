<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { FileCheck, Landmark, Ticket, Upload } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import BookingSummary from '@/Components/BookingSummary.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Field from '@/Components/Field.vue';
import { date, money } from '@/lib';

const props = defineProps({ types: Array, extraTableCents: Number, days: Array, bankDetails: String, bookings: Array });
const page = usePage();
const form = useForm({ market_day_id: null, type: props.types[0]?.value, extra_tables: 0, note: '' });
const open = computed(() => props.days.filter((d) => form.type !== 'boot_sale' || d.has_boot_sale));
watch(() => form.type, () => {
    if (!open.value.some((d) => d.id === form.market_day_id)) form.market_day_id = null;
});
const fee = computed(() => (props.types.find((t) => t.value === form.type)?.fee_cents || 0) + (form.type === 'stall' ? form.extra_tables * props.extraTableCents : 0));
const book = () => form.post('/bookings', { preserveScroll: true, onSuccess: () => form.reset('market_day_id', 'note') });

const uploading = ref(null);
const upload = (booking, event) => {
    const proof = event.target.files[0];
    if (!proof) return;
    uploading.value = booking.id;
    router.post(`/bookings/${booking.id}/proof`, { proof }, { forceFormData: true, preserveScroll: true, onFinish: () => (uploading.value = null) });
    event.target.value = '';
};
const cancel = (booking) => window.confirm('Cancel this booking?') && router.post(`/bookings/${booking.id}/cancel`, {}, { preserveScroll: true });
const live = (b) => ['pending', 'approved'].includes(b.status);
</script>

<template>
    <Head title="Bookings" />
    <DashHead title="Bookings" intro="Reserve your spot, pay by EFT, then upload your proof of payment." :icon="Ticket">
        <Link href="/car-boot-sale" class="btn btn-line btn-sm">Boot sale information</Link>
    </DashHead>
    <div class="grid gap-5 xl:grid-cols-2">
        <div class="grid content-start gap-5">
            <form class="card grid gap-4" @submit.prevent="book">
                <fieldset>
                    <legend class="label">What would you like to book?</legend>
                    <div class="grid gap-2 sm:grid-cols-3">
                        <label v-for="t in types" :key="t.value" class="cursor-pointer rounded-xl border-2 p-3" :class="form.type === t.value ? 'border-clay bg-soft' : 'border-soft'">
                            <input v-model="form.type" type="radio" name="type" :value="t.value" class="sr-only" /><strong class="block">{{ t.label }}</strong><span>{{ money(t.fee_cents) }}</span>
                        </label>
                    </div>
                </fieldset>
                <Field v-model="form.market_day_id" label="Market Sunday" type="select" required :options="open.map((d) => [d.id, date(d.date)])" :error="form.errors.market_day_id || form.errors.type" />
                <Field v-if="form.type === 'stall'" v-model="form.extra_tables" :label="`Extra tables (${money(extraTableCents)} each)`" type="select" required :options="[0, 1, 2, 3, 4].map((n) => [n, n])" :error="form.errors.extra_tables" />
                <Field v-model="form.note" label="Note for the office" :error="form.errors.note" />
                <p class="flex justify-between text-xl font-bold"><span>Fee</span><span>{{ money(fee) }}</span></p>
                <button class="btn" :disabled="form.processing || !open.length">Request booking</button>
                <p v-if="!open.length" class="text-quiet">No dates are open for this yet.</p>
            </form>
            <div class="card">
                <h2 class="flex items-center gap-2 text-xl"><Landmark class="size-5 text-clay" />Banking details</h2>
                <p class="mt-2 whitespace-pre-line">{{ bankDetails || 'Ask the market office for banking details.' }}</p>
                <p class="mt-2 text-sm text-quiet">Use your booking number as the payment reference.</p>
            </div>
        </div>
        <section>
            <h2 class="mb-3 text-xl">My bookings</h2>
            <EmptyState v-if="!bookings.length" text="You have no bookings yet." />
            <div v-for="b in bookings" :key="b.id" class="card mb-3">
                <BookingSummary :booking="b" />
                <div v-if="b.has_proof || live(b)" class="mt-3 flex flex-wrap gap-2">
                    <label v-if="live(b) && b.payment_status !== 'paid'" class="btn btn-sm cursor-pointer focus-within:outline-3">
                        <Upload class="size-4" />{{ uploading === b.id ? 'Uploading' : b.has_proof ? 'Replace proof' : 'Upload proof of payment' }}
                        <input type="file" accept="image/jpeg,image/png,application/pdf" class="sr-only" :disabled="uploading !== null" @change="upload(b, $event)" />
                    </label>
                    <a v-if="b.has_proof" :href="`/bookings/${b.id}/proof`" class="btn btn-line btn-sm"><FileCheck class="size-4" />Download proof</a>
                    <button v-if="live(b) && b.payment_status === 'unpaid'" type="button" class="btn btn-danger btn-sm" @click="cancel(b)">Cancel booking</button>
                </div>
            </div>
            <p v-if="page.props.errors.proof" class="error" role="alert">{{ page.props.errors.proof }}</p>
        </section>
    </div>
</template>
