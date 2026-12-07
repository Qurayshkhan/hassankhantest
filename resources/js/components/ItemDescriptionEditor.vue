<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const props = defineProps({
    id: { type: String, required: true },
    name: { type: String, required: true },
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'Enter item description...' },
});
const emit = defineEmits(['update:modelValue']);
const host = ref(null);
let editor;

onMounted(() => {
    editor = new Quill(host.value, {
        theme: 'snow',
        placeholder: props.placeholder,
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'clean'],
                [{ color: [] }, { background: [] }],
            ],
        },
    });
    if (props.modelValue) editor.clipboard.dangerouslyPasteHTML(props.modelValue);
    editor.on('text-change', () => emit('update:modelValue', editor.root.innerHTML));
});

watch(() => props.modelValue, (value) => {
    if (editor && value !== editor.root.innerHTML) {
        const selection = editor.getSelection();
        editor.clipboard.dangerouslyPasteHTML(value || '');
        if (selection) editor.setSelection(selection);
    }
});

onBeforeUnmount(() => editor?.disable());
</script>

<template>
    <div class="item-description-editor min-w-0 rounded-md bg-background">
        <div :id="id" ref="host" />
        <input type="hidden" :name="name" :value="modelValue" />
    </div>
</template>

<style scoped>
.item-description-editor :deep(.ql-container) { min-height: 6rem; border-radius: 0 0 0.375rem 0.375rem; font: inherit; }
.item-description-editor :deep(.ql-editor) { min-height: 6rem; }
.item-description-editor :deep(.ql-toolbar) { border-radius: 0.375rem 0.375rem 0 0; }
</style>
