<script setup>
import { usePage } from '@inertiajs/vue3';
import { Megaphone } from '@lucide/vue';
import { computed } from 'vue';
import SmartImage from './SmartImage.vue';

const props = defineProps({ placement: String, tall: Boolean, paidOnly: Boolean });
const pool = computed(() => usePage().props.ads?.[props.placement] ?? []);
// Share the space between running adverts.
const ad = computed(() => pool.value[Math.floor(Math.random() * pool.value.length)] ?? null);
</script>

<template>
    <aside v-if="ad || !paidOnly" class="wrap !max-w-6xl py-4" :class="tall && '!px-0'" aria-label="Advertisement">
        <p class="mb-1 text-xs text-quiet">Advertisement</p>
        <component :is="!ad || ad.has_link ? 'a' : 'div'" :href="ad ? (ad.has_link ? `/ads/${ad.id}/click` : undefined) : '/contact?topic=Advertising'"
            :target="ad?.has_link ? '_blank' : undefined" rel="noopener sponsored"
            class="relative block overflow-hidden rounded-2xl border-2 border-dashed border-[#b3aea5] bg-white">
            <SmartImage v-if="ad?.image" :src="ad.image" :alt="ad.title" :class="tall ? 'aspect-[4/5]' : 'aspect-[3/1] sm:aspect-[5/1]'" />
            <div v-else class="flex items-center justify-center gap-4 p-5 text-center" :class="tall ? 'min-h-56 flex-col' : 'min-h-24'">
                <Megaphone class="size-8 shrink-0 text-clay" aria-hidden="true" />
                <span><strong class="block font-display text-lg">{{ ad ? ad.title : 'Advertise here' }}</strong>
                    <span class="text-sm text-quiet">{{ ad ? ad.advertiser : 'Reach Sunday shoppers. Ask us about this space.' }}</span></span>
            </div>
        </component>
    </aside>
</template>
