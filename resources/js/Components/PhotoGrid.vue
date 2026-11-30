<script setup>
import { Camera, ChevronLeft, ChevronRight, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import SmartImage from './SmartImage.vue';

const props = defineProps({ photos: Array });
const index = ref(null);
const dialog = ref(null);
const photo = computed(() => props.photos[index.value]);
const open = (i) => {
    index.value = i;
    dialog.value.showModal();
};
const move = (by) => (index.value = (index.value + by + props.photos.length) % props.photos.length);
</script>

<template>
    <ul class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <li v-for="(item, i) in photos" :key="item.id">
            <button type="button" class="block w-full overflow-hidden rounded-2xl" :aria-label="`Enlarge photo: ${item.caption}`" @click="open(i)">
                <SmartImage :src="item.image" :alt="item.caption" :icon="Camera" class="aspect-square" />
            </button>
        </li>
    </ul>
    <dialog ref="dialog" class="m-auto w-[min(60rem,94vw)] rounded-2xl bg-deep p-3 text-white backdrop:bg-black/80" @close="index = null" @click.self="dialog.close()"
        @keydown.left="move(-1)" @keydown.right="move(1)">
        <template v-if="photo">
            <SmartImage :key="photo.id" :src="photo.image" :alt="photo.caption" contain class="h-[65vh] rounded-xl !bg-black/30" />
            <div class="mt-3 flex items-center gap-2">
                <p class="grow">{{ photo.caption }}</p>
                <button type="button" class="btn btn-sm !bg-white/15" aria-label="Previous photo" @click="move(-1)"><ChevronLeft class="size-5" /></button>
                <button type="button" class="btn btn-sm !bg-white/15" aria-label="Next photo" @click="move(1)"><ChevronRight class="size-5" /></button>
                <button type="button" class="btn btn-sm btn-sun" aria-label="Close" @click="dialog.close()"><X class="size-5" /></button>
            </div>
        </template>
    </dialog>
</template>
