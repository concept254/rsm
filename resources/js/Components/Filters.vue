<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { Check, Search } from '@lucide/vue';
import { reactive, watch } from 'vue';

// Search box, category boxes and sorting. They sit on the dark photo headers.
const props = defineProps({ url: String, filters: Object, placeholder: String, categories: Boolean, sorting: Boolean });
const form = reactive({ ...props.filters });
watch(() => props.filters, (value) => Object.assign(form, value));
const page = usePage();
const apply = () => router.get(props.url, Object.fromEntries(Object.entries(form).filter(([, v]) => v)), { preserveState: true, preserveScroll: true });
const choose = (category) => {
    form.category = category;
    apply();
};
</script>

<template>
    <form role="search" class="mt-6 grid max-w-2xl gap-3" @submit.prevent="apply">
        <div class="flex gap-2">
            <input v-model="form.q" type="search" class="input !min-h-12 min-w-0 flex-1" :placeholder="placeholder" :aria-label="placeholder" />
            <button class="btn btn-sun shrink-0 !px-5"><Search class="size-4" aria-hidden="true" /><span class="max-sm:sr-only">Search</span></button>
        </div>
        <div v-if="categories" class="scroll-x flex gap-px sm:flex-wrap" role="group" aria-label="Category">
            <button v-for="c in ['', ...page.props.categories]" :key="c" type="button" class="chip shrink-0" :aria-pressed="(form.category || '') === c" @click="choose(c)">
                {{ c || 'All' }}<span class="chip-radio" aria-hidden="true"><Check class="size-3" :class="(form.category || '') !== c && 'opacity-0'" /></span>
            </button>
        </div>
        <label v-if="sorting" class="chip justify-self-start !pr-0">Sort
            <select v-model="form.sort" class="min-h-12 bg-deep pr-2 pl-1 text-[0.6875rem] font-bold tracking-[0.12em] uppercase" @change="apply">
                <option value="">Newest</option>
                <option value="price_low">Price: low to high</option>
                <option value="price_high">Price: high to low</option>
            </select>
        </label>
    </form>
</template>
