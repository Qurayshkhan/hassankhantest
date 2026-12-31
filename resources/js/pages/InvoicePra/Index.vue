<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import invoicePraRoutes from '@/routes/invoices-pra';
import Card from '@/components/ui/card/Card.vue';
import Button from '@/components/ui/button/Button.vue';
import Pagination from '@/components/Pagination.vue';
import { FileText, Plus, SquarePen, Download, Loader2 } from '@lucide/vue';
import Delete from './Delete.vue';
import Filters from './Filters.vue';
import PreviewPdf from '@/components/PreviewPdf.vue';
import {formatCurrency} from '@/lib/utils';
defineProps({
    invoices: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Invoice PRA',
                href: '/invoices-pra',
            },
        ],
    },
});

const exportingId = ref(null);

function formatDate(dateString) {
    if (!dateString) return 'â€”';
    const date = new Date(dateString);
    return Number.isNaN(date.getTime())
        ? dateString
        : date.toLocaleDateString('en-PK', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
        });
}

const monthColors = [
    'bg-amber-600 text-white',
    'bg-sky-700 text-white',
    'bg-emerald-700 text-white',
    'bg-violet-700 text-white',
    'bg-rose-700 text-white',
];

function groupByMonth(records, dateField) {
    const groups = new Map();
    records.forEach((record, index) => {
        const date = record?.[dateField];
        const monthKey = date ? String(date).slice(0, 7) : 'undated';
        const group = groups.get(monthKey) ?? { key: monthKey, records: [] };
        group.records.push({ record, index });
        groups.set(monthKey, group);
    });

    return [...groups.values()]
        .sort((a, b) => b.key.localeCompare(a.key))
        .map((group, colorIndex) => ({
            ...group,
            label: group.key === 'undated'
                ? 'Undated'
                : new Date(`${group.key}-01T00:00:00`).toLocaleDateString('en-PK', { month: 'long', year: 'numeric' }),
            colorIndex,
        }));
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

const exportToPdf = async (invoice) => {
    if (!invoice?.id || exportingId.value === invoice.id) return;

    exportingId.value = invoice.id;

    try {
        const response = await axios({
            url: invoicePraRoutes.generatePdf.url({ id: invoice.id }),
            method: 'GET',
            responseType: 'blob',
        });

        if (response.status === 204 || response.data.size === 0) {
            return;
        }

        const fallbackName = `invoice-pra-${invoice.invoice_number ?? invoice.id}.pdf`;
        const filename = getFilenameFromHeader(
            response.headers['content-disposition'],
            fallbackName
        );

        const blob = new Blob([response.data], { type: 'application/pdf' });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.error('PDF export failed:', error);
    } finally {
        exportingId.value = null;
    }
};
</script>

<template>
    <Head title="Invoice PRA" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold tracking-tight">PRA Invoices</h1>
                <p class="text-sm text-muted-foreground">
                    Manage PRA invoices, PO numbers, and 16% GST billing.
                </p>
            </div>

            <Button variant="default" as-child>
                <Link :href="invoicePraRoutes.create.url()">
                    <Plus class="mr-1.5 h-4 w-4" />
                    Create Invoice PRA
                </Link>
            </Button>
        </div>

        <Card class="overflow-hidden p-0">
            <Filters :filters="filters" />
            <div class="overflow-x-auto">
                <table class="w-full caption-bottom border-collapse text-left text-sm">
                    <thead
                        class="border-b bg-muted/50 text-xs font-medium uppercase tracking-wider text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Invoice PRA #</th>
                            <th class="px-4 py-3">Customer Name</th>
                            <th class="px-4 py-3">PO Number</th>
                            <!-- <th class="px-4 py-3">Pay Method</th> -->
                            <th class="px-4 py-3">Invoice PRA Date</th>
                            <th class="px-4 py-3">Excl. Tax</th>
                            <th class="px-4 py-3">GST 16%</th>
                            <th class="px-4 py-3">Payment Due</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <template v-for="group in groupByMonth(invoices.data, 'date')" :key="group.key">
                        <tr>
                            <th :colspan="9" :class="['px-4 py-3 text-center text-base font-bold uppercase tracking-wider', monthColors[group.colorIndex % monthColors.length]]">
                                {{ group.label }}
                            </th>
                        </tr>
                        <tr
                            v-for="{ record: invoice, index } in group.records"
                            :key="invoice.id"
                            class="transition-colors hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium text-muted-foreground">
                                {{ (invoices?.total ?? 0) - (invoices?.from ?? 1) + 1 - index }}
                            </td>
                            <td class="px-4 py-3 font-medium text-foreground">
                                {{ invoice?.invoice_number ?? 'â€”' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-foreground">
                                {{ invoice?.company?.name ?? 'â€”' }}
                                <span v-if="invoice?.company?.branch">
                                    ({{ invoice.company.branch }})
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-foreground">
                                {{ invoice?.po_number ?? 'â€”' }}
                            </td>
                            <!-- <td class="px-4 py-3 text-muted-foreground">
                                {{ invoice?.pay_method || 'â€”' }}
                            </td> -->
                            <td class="px-4 py-3 font-medium">
                                {{ formatDate(invoice?.date) }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                              {{ formatCurrency(invoice?.excl_tax_total ?? 'â€”') }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                              {{ formatCurrency(invoice?.gst_16_total ?? 'â€”') }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                              {{ formatCurrency(invoice?.grand_total ?? 'â€”') }}
                            </td>
                            <td class="flex items-center justify-end gap-1 px-4 py-3 text-right">
                                <Link
                                    :href="invoicePraRoutes?.edit?.url?.({ invoicePra: invoice.id })"
                                    title="Edit Invoice PRA"
                                >
                                    <SquarePen class="h-4 w-4 text-blue-900" />
                                </Link>

                                <PreviewPdf
                                    :preview-url="invoicePraRoutes.generatePdf.url({ id: invoice.id })"
                                    :download-url="invoicePraRoutes.generatePdf.url({ id: invoice.id })"
                                    :filename="`invoice-pra-${invoice.invoice_number ?? invoice.id}.pdf`"
                                    :title="`Invoice PRA ${invoice.invoice_number ?? ''}`"
                                />

                                <Button
                                    variant="ghost"
                                    size="sm"
                                    :disabled="exportingId === invoice.id"
                                    :title="`Download PDF for ${invoice?.invoice_number ?? 'Invoice PRA'}`"
                                    @click="exportToPdf(invoice)"
                                    class="cursor-pointer"
                                >
                                    <Loader2
                                        v-if="exportingId === invoice.id"
                                        class="mr-1.5 h-4 w-4 animate-spin"
                                    />
                                    <Download v-else class="h-4 w-4" />
                                </Button>

                                <Delete :id="invoice?.id" />
                            </td>
                        </tr>
                        </template>

                        <tr v-if="!invoices.data?.length">
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted">
                                        <FileText class="h-5 w-5 text-muted-foreground" />
                                    </div>
                                    <p class="font-medium">No invoices found</p>
                                    <p class="text-xs text-muted-foreground">
                                        Get started by creating your first PRA invoice.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination
                v-if="invoices.data?.length"
                :links="invoices.links"
                :from="invoices.from"
                :to="invoices.to"
                :total="invoices.total"
            />
        </Card>
    </div>
</template>
