<script setup>
import SmartImage from './SmartImage.vue';

// A picture overlapping a pale block of text. "reverse" puts the picture on the right.
defineProps({ image: String, alt: { type: String, default: '' }, icon: { type: [Object, Function], default: null }, reverse: Boolean, white: Boolean });
</script>

<template>
    <section class="wrap py-6 lg:py-10">
        <div class="grid items-start lg:grid-cols-2">
            <SmartImage :src="image" :alt="alt" :icon="icon" class="relative z-10 aspect-[3/2]" :class="reverse && 'lg:order-2'" />
            <div class="mx-3 -mt-6 min-w-0 p-6 pt-12 sm:p-10 sm:pt-14 lg:mt-14 lg:py-12"
                :class="[white ? 'bg-white' : 'bg-canvas', reverse ? 'lg:-mr-20 lg:ml-0 lg:pr-32 lg:pl-12' : 'lg:mr-0 lg:-ml-24 lg:pr-12 lg:pl-36']">
                <slot />
            </div>
        </div>
    </section>
</template>
