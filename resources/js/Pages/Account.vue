<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ReceiptText, Store, User } from '@lucide/vue';
import Badge from '@/Components/Badge.vue';
import DashHead from '@/Components/DashHead.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Field from '@/Components/Field.vue';
import { date, money, useUser } from '@/lib';

defineProps({ orders: Array, applications: Array });
const user = useUser();
const form = useForm({ name: user.value.name, email: user.value.email, phone: user.value.phone || '', current_password: '', password: '', password_confirmation: '' });
const save = () => form.put('/account', { preserveScroll: true, onSuccess: () => form.reset('current_password', 'password', 'password_confirmation') });
</script>

<template>
    <Head title="My account" />
    <DashHead title="My account" :intro="`Signed in as ${user.email}`" :icon="User">
        <Link v-if="user.role === 'customer'" href="/apply" class="btn btn-sm"><Store class="size-4" />Apply to trade</Link>
    </DashHead>
    <div class="grid gap-5 xl:grid-cols-2">
        <div class="grid content-start gap-5">
            <section v-if="applications.length" class="card">
                <h2 class="mb-3 text-xl">Trader applications</h2>
                <div v-for="a in applications" :key="a.id" class="flex flex-wrap items-start justify-between gap-2 border-t border-soft py-3">
                    <div><strong>{{ a.business_name }}</strong><span class="block text-sm text-quiet">Sent {{ date(a.date) }}</span><p v-if="a.note" class="text-sm">{{ a.note }}</p></div>
                    <Badge :value="a.status" />
                </div>
            </section>
            <section>
                <h2 class="mb-3 flex items-center gap-2 text-xl"><ReceiptText class="size-5 text-clay" />My orders</h2>
                <EmptyState v-if="!orders.length" text="You have no orders yet."><Link href="/shop" class="btn btn-sm">Browse the shop</Link></EmptyState>
                <div v-for="order in orders" :key="order.id" class="card mb-3">
                    <p class="flex flex-wrap justify-between gap-2"><strong>{{ order.reference }}</strong><span>Collect {{ date(order.collect) }}</span></p>
                    <ul class="mt-2 grid gap-1">
                        <li v-for="item in order.items" :key="item.id" class="flex flex-wrap justify-between gap-2 text-sm"><span>{{ item.quantity }} × {{ item.name }} <span class="text-quiet">from {{ item.store }}</span></span><Badge :value="item.status" /></li>
                    </ul>
                    <p class="mt-2 text-right font-bold">{{ money(order.total_cents) }}</p>
                </div>
            </section>
        </div>
        <form class="card grid content-start gap-4" @submit.prevent="save">
            <h2 class="text-xl">Profile and password</h2>
            <Field v-model="form.name" label="Full name" required :error="form.errors.name" />
            <Field v-model="form.email" label="Email" type="email" required :error="form.errors.email" />
            <Field v-model="form.phone" label="Phone" type="tel" :error="form.errors.phone" />
            <Field v-model="form.current_password" label="Current password" type="password" :error="form.errors.current_password" help="Needed to change your email or password." />
            <Field v-model="form.password" label="New password" type="password" :error="form.errors.password" />
            <Field v-model="form.password_confirmation" label="Repeat new password" type="password" />
            <button class="btn" :disabled="form.processing">Save profile</button>
        </form>
    </div>
</template>
