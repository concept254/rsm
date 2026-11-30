<script setup>
import { useForm } from '@inertiajs/vue3';
import { useId } from 'vue';

defineProps({ tone: { type: String, default: 'dark' }, stacked: Boolean });
const form = useForm({ first_name: '', email: '', consent: false });
const id = useId();
const subscribe = () => form.post('/subscribe', { preserveScroll: true, onSuccess: () => form.reset() });
</script>

<template>
    <form class="grid gap-3" @submit.prevent="subscribe">
        <div class="grid items-end gap-3" :class="!stacked && 'md:grid-cols-[1fr_1.2fr_auto] md:gap-5'">
            <input v-model="form.first_name" type="text" autocomplete="given-name" maxlength="80" :class="tone === 'dark' ? 'input-line' : 'input-line !border-ink/60 !text-ink placeholder:!text-ink/70'" placeholder="First name" aria-label="First name" />
            <input v-model="form.email" type="email" autocomplete="email" required :class="tone === 'dark' ? 'input-line' : 'input-line !border-ink/60 !text-ink placeholder:!text-ink/70'" placeholder="Email" aria-label="Email address" />
            <button class="btn" :class="tone === 'dark' && '!bg-white !text-deep hover:!bg-sun'" :disabled="form.processing">Subscribe</button>
        </div>
        <label :for="id" class="flex items-start gap-2 text-sm"><input :id="id" v-model="form.consent" type="checkbox" required class="mt-0.5 size-4 shrink-0 accent-clay" />I agree to receive market emails and can unsubscribe at any time.</label>
        <p v-if="form.errors.email || form.errors.consent || form.errors.first_name" class="error" :class="tone === 'dark' && '!text-sun'" role="alert">{{ form.errors.email || form.errors.consent || form.errors.first_name }}</p>
    </form>
</template>
