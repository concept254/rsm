<script setup>
import { computed, useId } from 'vue';

defineProps({ label: String, type: { type: String, default: 'text' }, error: String, options: Array, help: String, required: Boolean, rows: Number });
const model = defineModel();
const id = useId();
// An empty value selects the "Choose" line, so required lists are checked by the browser.
const chosen = computed({ get: () => model.value ?? '', set: (value) => (model.value = value) });
</script>

<template>
    <div>
        <label v-if="type === 'checkbox'" class="flex items-start gap-2 font-semibold"><input v-model="model" type="checkbox" class="mt-1 size-4" :required="required" />{{ label }}</label>
        <template v-else>
            <label :for="id" class="label">{{ label }} <span v-if="!required" class="font-normal text-quiet">(optional)</span></label>
            <textarea v-if="type === 'textarea'" :id="id" v-model="model" class="input" :rows="rows || 4" :required="required"></textarea>
            <select v-else-if="type === 'select'" :id="id" v-model="chosen" class="input" :required="required">
                <option value="" :disabled="required">Choose</option>
                <option v-for="[value, text] in options" :key="value" :value="value">{{ text }}</option>
            </select>
            <input v-else :id="id" v-model="model" :type="type" class="input" :required="required" :autocomplete="type === 'password' ? 'new-password' : undefined" />
        </template>
        <p v-if="help" class="mt-1 text-sm text-quiet">{{ help }}</p>
        <p v-if="error" class="error" role="alert">{{ error }}</p>
    </div>
</template>
