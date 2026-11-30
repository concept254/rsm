<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { LoaderCircle, Minus, Package, Plus, ShoppingBasket, Trash2 } from '@lucide/vue';
import { computed, onMounted, ref } from 'vue';
import Field from '@/Components/Field.vue';
import PageHead from '@/Components/PageHead.vue';
import SmartImage from '@/Components/SmartImage.vue';
import { basket, date, money, useUser } from '@/lib';

const props = defineProps({ days: Array });
const user = useUser();
const products = ref([]);
const loading = ref(true);
const failed = ref(false);
const removed = ref(false);
const form = useForm({ name: user.value?.name || '', email: user.value?.email || '', phone: user.value?.phone || '', notes: '', market_day_id: props.days[0]?.id ?? null });

// Prices and stock are refreshed from the server each time.
const load = async () => {
    loading.value = true;
    failed.value = false;
    const ids = Object.keys(basket.items);
    try {
        if (ids.length) {
            const response = await fetch(`/basket/items?ids=${ids.join(',')}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            products.value = await response.json();
            for (const id of ids) {
                const found = products.value.find((p) => String(p.id) === id);
                if (!found || !found.stock) {
                    delete basket.items[id];
                    removed.value = true;
                } else basket.items[id] = Math.min(basket.items[id], found.stock, 99);
            }
        }
    } catch {
        failed.value = true;
    }
    loading.value = false;
};
onMounted(load);

const lines = computed(() => products.value.filter((p) => basket.items[p.id]).map((p) => ({ ...p, quantity: basket.items[p.id] })));
const total = computed(() => lines.value.reduce((sum, l) => sum + l.current_price_cents * l.quantity, 0));
const change = (line, by) => (basket.items[line.id] = Math.max(1, Math.min(line.stock, 99, line.quantity + by)));
const itemError = computed(() => Object.entries(form.errors).find(([key]) => key.startsWith('items'))?.[1]);
const order = () => form
    .transform((data) => ({ ...data, items: lines.value.map((l) => ({ id: l.id, quantity: l.quantity })) }))
    .post('/checkout', { preserveScroll: true, onSuccess: () => (basket.items = {}), onError: () => load() });
</script>

<template>
    <Head title="Your basket" />
    <PageHead compact title="Your basket" intro="Order now, then collect and pay each trader at the market." :icon="ShoppingBasket" />
    <div class="wrap py-8">
        <div v-if="loading" class="grid justify-items-center gap-2 py-12" role="status"><LoaderCircle class="size-9 animate-spin text-clay" />Loading your basket</div>
        <div v-else-if="failed" class="card grid justify-items-center gap-3"><p>Your basket could not load. Check your connection.</p><button type="button" class="btn" @click="load">Try again</button></div>
        <template v-else>
            <p v-if="removed" class="mb-4 rounded-xl bg-sun p-3 font-semibold text-[#1d1d1b]">Some items are no longer available and were removed.</p>
            <div v-if="!lines.length" class="card grid justify-items-center gap-3 py-10"><ShoppingBasket class="size-10 text-clay" /><p>Your basket is empty.</p><Link href="/shop" class="btn">Browse the shop</Link></div>
            <div v-else class="grid gap-6 lg:grid-cols-[1fr_24rem]">
                <ul class="grid content-start gap-3">
                    <li v-for="line in lines" :key="line.id" class="flex gap-3 rounded-2xl bg-white p-3">
                        <SmartImage :src="line.image" :alt="line.name" :icon="Package" class="size-20 shrink-0 rounded-xl" />
                        <div class="min-w-0 grow">
                            <Link :href="`/shop/${line.slug}`" class="font-semibold hover:underline">{{ line.name }}</Link>
                            <p class="text-sm text-quiet">{{ line.store?.name }}, {{ money(line.current_price_cents) }} each</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <button type="button" class="grid size-9 place-items-center rounded-full bg-soft" :aria-label="`One less ${line.name}`" :disabled="line.quantity <= 1" @click="change(line, -1)"><Minus class="size-4" /></button>
                                <span class="w-8 text-center font-bold" aria-live="polite">{{ line.quantity }}</span>
                                <button type="button" class="grid size-9 place-items-center rounded-full bg-soft" :aria-label="`One more ${line.name}`" :disabled="line.quantity >= line.stock" @click="change(line, 1)"><Plus class="size-4" /></button>
                                <button type="button" class="grid size-9 place-items-center rounded-full text-[#9b3d33]" :aria-label="`Remove ${line.name}`" @click="delete basket.items[line.id]"><Trash2 class="size-5" /></button>
                                <strong class="ml-auto">{{ money(line.current_price_cents * line.quantity) }}</strong>
                            </div>
                        </div>
                    </li>
                </ul>
                <form class="card grid content-start gap-4" @submit.prevent="order">
                    <p class="flex justify-between text-xl font-bold"><span>Total</span><span>{{ money(total) }}</span></p>
                    <Field v-model="form.name" label="Your name" required :error="form.errors.name" />
                    <Field v-model="form.email" label="Email" type="email" required :error="form.errors.email" />
                    <Field v-model="form.phone" label="Phone" type="tel" required :error="form.errors.phone" />
                    <Field v-model="form.market_day_id" label="Collect on" type="select" required :options="days.map((d) => [d.id, date(d.date)])" :error="form.errors.market_day_id" />
                    <Field v-model="form.notes" label="Note for the traders" type="textarea" :rows="2" :error="form.errors.notes" />
                    <p v-if="itemError" class="error" role="alert">{{ itemError }}</p>
                    <button class="btn" :disabled="form.processing || !days.length">{{ form.processing ? 'Placing order' : 'Place order' }}</button>
                    <p class="text-sm text-quiet">No payment is taken online. You pay when you collect.</p>
                </form>
            </div>
        </template>
    </div>
</template>
