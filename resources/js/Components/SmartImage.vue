<script setup>
import { Image as ImageIcon, LoaderCircle } from '@lucide/vue';
import { ref, watch } from 'vue';

// Shows a spinner while loading and a placeholder when there is no image.
const props = defineProps({ src: String, alt: { type: String, default: '' }, icon: { type: [Object, Function], default: null }, contain: Boolean });
const state = ref(props.src ? 'loading' : 'none');
watch(() => props.src, (src) => (state.value = src ? 'loading' : 'none'));
</script>

<template>
    <div class="relative overflow-hidden bg-soft">
        <img v-if="src && state !== 'none'" :key="src" :src="src" :alt="alt" loading="lazy" decoding="async"
            class="absolute inset-0 h-full w-full transition-opacity duration-300"
            :class="[contain ? 'object-contain p-3' : 'object-cover', state === 'loaded' ? 'opacity-100' : 'opacity-0']"
            @load="state = 'loaded'" @error="state = 'none'" />
        <div v-if="state === 'loading'" class="absolute inset-0 grid place-items-center">
            <LoaderCircle class="size-7 animate-spin text-clay" aria-label="Loading image" />
        </div>
        <div v-if="state === 'none'" class="absolute inset-0 grid place-items-center" role="img" :aria-label="alt ? `No image for ${alt}` : 'No image yet'">
            <div class="grid size-3/5 max-h-28 max-w-28 place-items-center rounded-full bg-canvas text-clay">
                <component :is="icon || ImageIcon" class="size-2/5" aria-hidden="true" />
            </div>
        </div>
    </div>
</template>
