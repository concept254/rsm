<script setup>
import { computed } from 'vue';

// Plain text with "## headings", "- lists" and "1. steps". No HTML is ever injected.
const props = defineProps({ text: String });
const blocks = computed(() => {
    const out = [];
    let open = null;
    for (const raw of (props.text || '').split(/\r?\n/)) {
        const line = raw.trim();
        const match = line.match(/^(##\s+|-\s+|\d+\.\s+)(.*)$/);
        if (!line) open = null;
        else if (match?.[1].startsWith('##')) {
            out.push({ tag: 'h2', text: match[2] });
            open = null;
        } else {
            const tag = !match ? 'p' : match[1].startsWith('-') ? 'ul' : 'ol';
            if (!open || open.tag !== tag) out.push((open = { tag, lines: [] }));
            open.lines.push(match ? match[2] : line);
        }
    }
    return out;
});
</script>

<template>
    <div class="max-w-prose">
        <template v-for="(block, i) in blocks" :key="i">
            <h2 v-if="block.tag === 'h2'" class="mt-6 mb-2 text-2xl">{{ block.text }}</h2>
            <p v-else-if="block.tag === 'p'" class="mb-4 leading-relaxed">{{ block.lines.join(' ') }}</p>
            <component :is="block.tag" v-else class="mb-4 grid gap-2" :class="block.tag === 'ul' ? '[&>li]:relative [&>li]:pl-6 [&>li]:before:absolute [&>li]:before:top-[0.55em] [&>li]:before:left-0 [&>li]:before:size-2 [&>li]:before:bg-sun' : 'list-decimal pl-6 marker:font-bold marker:text-clay'">
                <li v-for="(line, j) in block.lines" :key="j">{{ line }}</li>
            </component>
        </template>
    </div>
</template>
