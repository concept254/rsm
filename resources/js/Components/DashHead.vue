<script setup>
defineProps({ title: String, intro: String, icon: { type: [Object, Function], default: null } });
</script>

<template>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <span v-if="icon" class="grid size-12 shrink-0 place-items-center bg-deep text-sun" aria-hidden="true"><component :is="icon" class="size-6" :stroke-width="1.6" /></span>
            <div>
                <h1 class="text-2xl md:text-3xl">{{ title }}</h1>
                <p v-if="intro" class="text-quiet">{{ intro }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2"><slot /></div>
    </div>
</template>
