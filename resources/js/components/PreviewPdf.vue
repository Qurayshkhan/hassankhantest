<script setup>
import { nextTick, onBeforeUnmount, ref } from 'vue';
import axios from 'axios';
import * as pdfjsLib from 'pdfjs-dist';
import pdfjsWorker from 'pdfjs-dist/build/pdf.worker.min.mjs?url';
import Button from '@/components/ui/button/Button.vue';
import Modal from '@/components/Modal.vue';
import { Eye, Download, Loader2, X, Send } from '@lucide/vue';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfjsWorker;

const props = defineProps({
    previewUrl: {
        type: String,
        required: true,
    },
    downloadUrl: {
        type: String,
        default: '',
    },
    filename: {
        type: String,
        default: 'document.pdf',
    },
    title: {
        type: String,
        default: 'PDF Preview',
    },
});

const loadingPreview = ref(false);
const renderingPages = ref(false);
const downloading = ref(false);
const showModal = ref(false);
const objectUrl = ref('');
const isMobile = ref(false);
const canvasContainer = ref(null);

function detectMobile() {
    return (
        /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent) ||
        window.innerWidth < 768
    );
}

function clearObjectUrl() {
    if (objectUrl.value) {
        window.URL.revokeObjectURL(objectUrl.value);
        objectUrl.value = '';
    }
}

function clearCanvases() {
    if (canvasContainer.value) {
        canvasContainer.value.innerHTML = '';
    }
}

function closeModal() {
    showModal.value = false;
    clearObjectUrl();
    clearCanvases();
}

function getFilenameFromHeader(disposition, fallback) {
    if (!disposition || !disposition.includes('filename=')) {
        return fallback;
    }
    return disposition
        .split('filename=')[1]
        .replace(/['"]/g, '')
        .trim();
}

function appendPreviewQuery(url) {
    const separator = url.includes('?') ? '&' : '?';
    return `${url}${separator}preview=1`;
}

async function renderBlobToCanvases(blob) {
    await nextTick();
    if (!canvasContainer.value) return;

    renderingPages.value = true;
    clearCanvases();

    try {
        const arrayBuffer = await blob.arrayBuffer();
        const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
        const containerWidth =
            canvasContainer.value.clientWidth || window.innerWidth - 64;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
            const page = await pdf.getPage(pageNum);
            const unscaledViewport = page.getViewport({ scale: 1 });
            const scale = containerWidth / unscaledViewport.width;
            const viewport = page.getViewport({ scale });

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');

            const displayWidth = Math.floor(viewport.width);
            const displayHeight = Math.floor(viewport.height);

            canvas.style.width = `${displayWidth}px`;
            canvas.style.height = `${displayHeight}px`;
            canvas.width = Math.floor(displayWidth * dpr);
            canvas.height = Math.floor(displayHeight * dpr);
            canvas.className =
                pageNum < pdf.numPages
                    ? 'mb-3 block rounded bg-white shadow-sm'
                    : 'block rounded bg-white shadow-sm';

            context.setTransform(dpr, 0, 0, dpr, 0, 0);
            canvasContainer.value.appendChild(canvas);

            await page.render({ canvasContext: context, viewport }).promise;
        }
    } catch (error) {
        console.error('Mobile PDF canvas render failed:', error);
    } finally {
        renderingPages.value = false;
    }
}

const openPreview = async () => {
    if (!props.previewUrl || loadingPreview.value) return;

    loadingPreview.value = true;
    clearObjectUrl();
    clearCanvases();
    isMobile.value = detectMobile();

    try {
        const response = await axios({
            url: appendPreviewQuery(props.previewUrl),
            method: 'GET',
            responseType: 'blob',
        });

        if (response.status === 204 || response.data.size === 0) {
            return;
        }

        const blob = new Blob([response.data], { type: 'application/pdf' });
        objectUrl.value = window.URL.createObjectURL(blob);
        showModal.value = true;

        if (isMobile.value) {
            await renderBlobToCanvases(blob);
        }
    } catch (error) {
        console.error('PDF preview failed:', error);
    } finally {
        loadingPreview.value = false;
    }
};

const handleDownload = async () => {
    const targetUrl = props.downloadUrl || props.previewUrl;
    if (!targetUrl || downloading.value) return;

    downloading.value = true;

    try {
        const response = await axios({
            url: targetUrl,
            method: 'GET',
            responseType: 'blob',
        });

        if (response.status === 204 || response.data.size === 0) {
            return;
        }

        const resolvedName = getFilenameFromHeader(
            response.headers['content-disposition'],
            props.filename
        );

        const blob = new Blob([response.data], { type: 'application/pdf' });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', resolvedName);
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.error('PDF download failed:', error);
    } finally {
        downloading.value = false;
    }
};

onBeforeUnmount(() => {
    clearObjectUrl();
});

const shareViaGmail = (fileName) => {
    const subject = fileName;
    openGmailCompose({ subject });
};

function openGmailCompose({ subject = '', body = '', to = '' }) {
    const gmailUrl = new URL('https://mail.google.com/mail/');
    gmailUrl.searchParams.set('view', 'cm');
    gmailUrl.searchParams.set('fs', '1');
    if (to) gmailUrl.searchParams.set('to', to);
    if (subject) gmailUrl.searchParams.set('su', subject);
    if (body) gmailUrl.searchParams.set('body', body);

    window.open(gmailUrl.toString(), '_blank', 'noopener,noreferrer');
}
</script>

<template>
    <div class="inline-flex">
        <Button
            type="button"
            variant="ghost"
            size="sm"
            :disabled="loadingPreview"
            :title="`Preview ${title}`"
            class="cursor-pointer"
            @click="openPreview"
        >
            <Loader2 v-if="loadingPreview" class="h-4 w-4 animate-spin" />
            <Eye v-else class="h-4 w-4" />
        </Button>

        <Modal :show="showModal" maxWidth="7xl" @close="closeModal">
            <div class="flex max-h-[85vh] flex-col p-4 sm:p-6">
                <!-- Header -->
                <div class="mb-3 flex shrink-0 items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate text-base sm:text-lg font-medium text-foreground">
                            {{ title }}
                        </h2>
                        <p class="truncate text-xs sm:text-sm text-muted-foreground">
                            {{ filename }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                        <Button
                            type="button"
                            size="sm"
                            :disabled="downloading"
                            class="cursor-pointer"
                            @click="handleDownload"
                            variant="ghost"
                        >
                            <Loader2 v-if="downloading" class="h-4 w-4 animate-spin" />
                            <Download v-else class="h-4 w-4" />
                        </Button>

                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            title="Share via Gmail"
                            class="cursor-pointer"
                            @click="shareViaGmail(filename)"
                        >
                            <Send class="h-4 w-4" />
                        </Button>

                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            aria-label="Close PDF preview"
                            class="cursor-pointer"
                            @click="closeModal"
                        >
                            <X class="h-4 w-4" />
                        </Button>
                    </div>
                </div>

                <!-- Desktop: Fixed height iframe -->
                <div
                    v-if="!isMobile && objectUrl"
                    class="h-[72vh] w-full overflow-hidden rounded-md border bg-muted/30"
                >
                    <iframe
                        :src="objectUrl"
                        :title="title"
                        class="h-full w-full border-0"
                    />
                </div>

                <!-- Mobile: Fits content height up to max scroll area, no empty bottom gap -->
                <div
                    v-else-if="isMobile"
                    class="max-h-[68vh] w-full overflow-y-auto rounded-md border bg-muted/30 p-2.5"
                >
                    <div
                        v-if="renderingPages"
                        class="flex items-center justify-center py-6 text-sm text-muted-foreground"
                    >
                        <Loader2 class="mr-2 h-4 w-4 animate-spin" />
                        Rendering PDF...
                    </div>
                    <div ref="canvasContainer" class="flex flex-col items-center" />
                </div>
            </div>
        </Modal>
    </div>
</template>
