<script setup>
import { ref, watch } from 'vue';

// A store's round logo. Without one, its initial letter stands in.
const props = defineProps({ store: Object });
const failed = ref(false);
watch(() => props.store.logo, () => (failed.value = false));
</script>

<template>
    <span class="z-10 grid shrink-0 place-items-center overflow-hidden rounded-full bg-white p-1 shadow-md" aria-hidden="true">
        <img v-if="store.logo && !failed" :src="store.logo" alt="" loading="lazy" class="size-full rounded-full object-cover" @error="failed = true" />
        <span v-else class="grid size-full place-items-center rounded-full bg-deep font-display text-xl text-white">{{ store.name.charAt(0) }}</span>
    </span>
</template>
