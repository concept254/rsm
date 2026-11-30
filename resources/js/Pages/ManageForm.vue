<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Trash2, Undo2 } from '@lucide/vue';
import { onBeforeUnmount, reactive } from 'vue';
import DashHead from '@/Components/DashHead.vue';
import Field from '@/Components/Field.vue';
import SmartImage from '@/Components/SmartImage.vue';
import { label } from '@/lib';

const props = defineProps({ area: String, resource: Object, fields: Array, values: Object, id: Number, reviewNote: String });
const base = `/${props.area}/manage/${props.resource.key}`;
const images = props.fields.filter((f) => f.type === 'image');

// Image fields hold a new file (or nothing). The current picture stays in "values".
const form = useForm(Object.fromEntries(props.fields.map((f) => [f.name, f.type === 'image' ? null : props.values[f.name] ?? (f.type === 'boolean' ? false : '')])));
const removed = reactive({});
const previews = reactive({});
const pick = (name, event) => {
    if (previews[name]) URL.revokeObjectURL(previews[name]);
    form[name] = event.target.files[0] || null;
    previews[name] = form[name] ? URL.createObjectURL(form[name]) : null;
    removed[name] = false;
};
onBeforeUnmount(() => Object.values(previews).forEach((url) => url && URL.revokeObjectURL(url)));

const save = () => form
    .transform((data) => {
        const payload = { ...data };
        for (const field of images) {
            if (!payload[field.name]) delete payload[field.name];
            if (removed[field.name]) payload[`remove_${field.name}`] = 1;
        }
        return props.id ? { ...payload, _method: 'put' } : payload;
    })
    .post(props.id ? `${base}/${props.id}` : base, { forceFormData: true, preserveScroll: 'errors' });

const fieldType = (type) => ({ boolean: 'checkbox', richtext: 'textarea', money: 'number', datetime: 'datetime-local' })[type] || type;
const wide = (type) => ['richtext', 'textarea', 'image', 'boolean'].includes(type);
const help = (f) => f.help || (f.type === 'richtext' ? 'Start a line with "## " for a heading or "- " for a list. Leave a blank line between paragraphs.' : undefined);
</script>

<template>
    <Head :title="`${id ? 'Edit' : 'Add'} ${resource.singular}`" />
    <DashHead :title="`${id ? 'Edit' : 'Add'} ${resource.singular}`">
        <Link :href="base" class="btn btn-line btn-sm"><ArrowLeft class="size-4" />Back to {{ resource.label.toLowerCase() }}</Link>
    </DashHead>
    <p v-if="reviewNote" class="mb-4 max-w-3xl rounded-xl bg-sun p-3 text-[#1d1d1b]"><strong>Note from the market:</strong> {{ reviewNote }}</p>
    <form class="card grid max-w-3xl gap-4 sm:grid-cols-2" @submit.prevent="save">
        <div v-for="f in fields" :key="f.name" :class="wide(f.type) && 'sm:col-span-2'">
            <div v-if="f.type === 'image'">
                <p class="label">{{ f.label }} <span v-if="!f.required" class="font-normal text-quiet">(optional)</span></p>
                <div class="flex flex-wrap items-center gap-3">
                    <SmartImage :src="previews[f.name] || (removed[f.name] ? null : values[f.name])" :alt="f.label" class="h-28 w-40 rounded-xl" />
                    <div class="grid gap-2">
                        <input type="file" accept="image/jpeg,image/png,image/webp" class="max-w-full text-sm" :aria-label="f.label" :required="f.required && !values[f.name]" @change="pick(f.name, $event)" />
                        <button v-if="values[f.name] && !f.required && !previews[f.name]" type="button" class="btn btn-line btn-sm justify-self-start" @click="removed[f.name] = !removed[f.name]">
                            <component :is="removed[f.name] ? Undo2 : Trash2" class="size-4" />{{ removed[f.name] ? 'Keep picture' : 'Remove picture' }}</button>
                    </div>
                </div>
                <p class="mt-1 text-sm text-quiet">JPG, PNG or WebP, up to 5 MB. {{ f.help }}</p>
                <p v-if="form.errors[f.name]" class="error" role="alert">{{ form.errors[f.name] }}</p>
            </div>
            <div v-else-if="f.type === 'money'">
                <label class="label" :for="f.name">{{ f.label }} <span v-if="!f.required" class="font-normal text-quiet">(optional)</span></label>
                <input :id="f.name" v-model="form[f.name]" type="number" step="0.01" min="0" class="input" :required="f.required" />
                <p v-if="f.help" class="mt-1 text-sm text-quiet">{{ f.help }}</p>
                <p v-if="form.errors[f.name]" class="error" role="alert">{{ form.errors[f.name] }}</p>
            </div>
            <Field v-else v-model="form[f.name]" :label="f.label" :type="fieldType(f.type)" :required="f.required && f.type !== 'boolean'" :rows="f.type === 'richtext' ? 12 : 3"
                :options="f.options?.map(([v, t]) => [v, f.name === 'role' || f.name === 'status' ? t || label(v) : t])" :help="help(f)" :error="form.errors[f.name]" />
        </div>
        <p v-if="Object.keys(form.errors).length" class="error sm:col-span-2" role="alert">Please check the highlighted fields.</p>
        <button class="btn sm:col-span-2" :disabled="form.processing">{{ form.processing ? `Saving ${form.progress?.percentage ?? 0}%` : 'Save' }}</button>
    </form>
</template>
