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
    editor.on('text-change', () => {
        if (editor.getLength() === 1) {
            editor.format('bold', true);
        }

        emit('update:modelValue', editor.root.innerHTML);
    });

    editor.format('bold', true);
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
.item-description-editor {
    width: 100%;
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--border);
}

.item-description-editor :deep(.ql-toolbar.ql-snow) {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.25rem;
    border: 0;
    border-bottom: 1px solid var(--border);
    border-radius: 0;
    background: color-mix(in oklch, var(--muted) 35%, transparent);
}

.item-description-editor :deep(.ql-container.ql-snow) {
    /* min-height: 7rem; */
    border: 0;
    border-radius: 0;
    font: inherit;
}

.item-description-editor :deep(.ql-editor) {
    /* min-height: 7rem; */
    padding: 0.75rem;
    text-align: left;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.item-description-editor :deep(.ql-editor p) {
    margin: 0 0 0.35rem;
}
</style>
