<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { KeyRound, LogIn, UserPlus } from '@lucide/vue';
import { computed, watch } from 'vue';
import Field from '@/Components/Field.vue';

const props = defineProps({ mode: String, token: String, email: String });
const form = useForm({ name: '', email: props.email || '', phone: '', password: '', password_confirmation: '', remember: false, token: props.token || '' });
watch(() => props.mode, () => {
    form.reset('password', 'password_confirmation');
    form.clearErrors();
});
const view = computed(() => ({
    login: ['Sign in', '/login', LogIn],
    register: ['Create your account', '/register', UserPlus],
    forgot: ['Reset your password', '/forgot-password', KeyRound],
    reset: ['Choose a new password', '/reset-password', KeyRound],
})[props.mode]);
const button = computed(() => ({ login: 'Sign in', register: 'Create account', forgot: 'Email me a reset link', reset: 'Save password' })[props.mode]);
const submit = () => form.post(view.value[1], { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head :title="view[0]" />
    <div class="wrap !max-w-md pt-16 pb-10">
        <form class="card grid gap-4" @submit.prevent="submit">
            <h1 class="flex items-center gap-2 text-2xl"><component :is="view[2]" class="size-7 text-clay" />{{ view[0] }}</h1>
            <p v-if="mode === 'register'" class="text-quiet">For shoppers, boot sale sellers and future traders.</p>
            <Field v-if="mode === 'register'" v-model="form.name" label="Full name" required :error="form.errors.name" />
            <Field v-model="form.email" label="Email" type="email" required :error="form.errors.email" />
            <Field v-if="mode === 'register'" v-model="form.phone" label="Phone" type="tel" :error="form.errors.phone" />
            <div v-if="mode === 'login'">
                <label class="label" for="password">Password</label>
                <input id="password" v-model="form.password" type="password" class="input" required autocomplete="current-password" />
                <p v-if="form.errors.password" class="error">{{ form.errors.password }}</p>
            </div>
            <template v-if="mode === 'register' || mode === 'reset'">
                <Field v-model="form.password" label="Password" type="password" required :error="form.errors.password" help="At least 8 characters." />
                <Field v-model="form.password_confirmation" label="Repeat password" type="password" required />
            </template>
            <Field v-if="mode === 'login'" v-model="form.remember" label="Keep me signed in" type="checkbox" />
            <button class="btn" :disabled="form.processing">{{ form.processing ? 'Please wait' : button }}</button>
            <div class="flex flex-wrap justify-between gap-2 text-sm font-semibold">
                <template v-if="mode === 'login'"><Link href="/register" class="underline">Create an account</Link><Link href="/forgot-password" class="underline">Forgot password?</Link></template>
                <Link v-else href="/login" class="underline">Back to sign in</Link>
            </div>
        </form>
    </div>
</template>
