<script setup>
defineProps({ eyebrow: String, title: String, text: String, icon: { type: [Object, Function], default: null } });
</script>

<template>
    <section class="wrap py-8 lg:py-10">
        <div class="mx-auto grid max-w-4xl justify-items-center bg-sun px-5 py-10 text-center text-deep sm:px-12 sm:py-12">
            <component :is="icon" v-if="icon" class="mb-3 size-8" :stroke-width="1.5" aria-hidden="true" />
            <p v-if="eyebrow" class="eyebrow !text-ink">{{ eyebrow }}</p>
            <h2 class="mt-2 text-2xl sm:text-3xl">{{ title }}</h2>
            <p v-if="text" class="mt-3 max-w-xl">{{ text }}</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3"><slot /></div>
        </div>
    </section>
</template>
