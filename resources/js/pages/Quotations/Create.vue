<script setup>
import { computed, ref } from 'vue';
import { useSortableItems } from '@/composables/useSortableItems';
const itemsContainer = ref(null);
import { Form, Head } from '@inertiajs/vue3';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import Button from '@/components/ui/button/Button.vue';
import { Plus, Trash2 } from '@lucide/vue';
import QuotationController from '@/actions/App/Http/Controllers/QuotationController';
import InputError from '@/components/InputError.vue';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { VueDatePicker } from '@vuepic/vue-datepicker';
import { formatDisplayDate } from '@/lib/utils';
import ItemDescriptionEditor from '@/components/ItemDescriptionEditor.vue';
const props = defineProps({
    companies: {
        type: [Array, Object],
        required: true,
    },
});

const items = ref([createItem()]);
const date = ref('');
function createItem() {
    return {
        id: `${Date.now()}-${Math.random()}`,
        pr: '',
        description: '',
        unit: 'Each',
        quantity: 0.00,
        rate_per_unit: 0.00,
    };
}

function getLineTotal(item) {
    const qty = parseFloat(item.quantity);
    const rate = parseFloat(item.rate_per_unit);
    if (Number.isNaN(qty) || Number.isNaN(rate)) {
        return 0;
    }
    return +(qty * rate).toFixed(2);
}

const grandTotal = computed(() => {
    return +items.value
        .reduce((sum, item) => sum + getLineTotal(item), 0)
        .toFixed(2);
});

function addItem() {
    items.value.push(createItem());
}

function removeItem(id) {
    if (items.value.length === 1) {
        items.value = [createItem()];
        return;
    }
    items.value = items.value.filter((item) => item.id !== id);
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Quotations',
                href: '/quotation',
            },
            {
                title: 'Create',
                href: '/quotation/create',
            },
        ],
    },
});
useSortableItems(items, itemsContainer);
</script>

<template>

    <Head title="Create Quotation" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <Card class="w-full">
            <CardHeader>
                <CardTitle>Create Quotation</CardTitle>
            </CardHeader>

            <CardContent>
                <Form v-bind="QuotationController.store.form()" v-slot="{ errors, processing }">

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="flex flex-col gap-1.5">
                            <Label for="company_id">Customer</Label>
                            <Select name="company_id">
                                <SelectTrigger id="company_id" class="w-full">
                                    <SelectValue placeholder="Select a customer" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        <SelectLabel>Customer Name</SelectLabel>
                                        <SelectItem v-for="company in props.companies" :key="company.id"
                                            :value="company.id">
                                            {{ `${company?.name}${company?.branch ? ` (${company.branch})` : ''}` }}
                                        </SelectItem>
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <InputError class="mt-1" :message="errors.company_id" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <Label for="date">Date</Label>
                            <VueDatePicker v-model="date" uid="date" placeholder="dd/mm/yyyy"
                                :formats="{ input: 'dd/MM/yyyy' }" :time-config="{ enableTimePicker: false }"
                                :auto-apply="true" />
                            <input type="hidden" name="date" :value="formatDisplayDate(date)" />
                            <InputError class="mt-1" :message="errors.date" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <Label for="validity">Validity</Label>
                            <Select name="validity" :default-value="7">
                                <SelectTrigger id="validity" class="w-full">
                                    <SelectValue placeholder="Select a Validity" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectGroup>
                                        <SelectLabel>Select Validity</SelectLabel>
                                        <SelectItem :value="7">7 days</SelectItem>
                                        <SelectItem :value="14">14 days</SelectItem>
                                    </SelectGroup>
                                </SelectContent>
                            </Select>
                            <InputError class="mt-1" :message="errors.validity" />
                        </div>
                    </div>


                    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t pt-6">
                        <div>
                            <h2 class="text-lg font-semibold">Items</h2>
                            <p class="text-sm text-muted-foreground">
                                Add one or more items with PR, quantity, unit rate, and description.
                            </p>
                        </div>
                        <Button type="button" variant="outline" @click="addItem">
                            <Plus class="mr-2 h-4 w-4" />
                            Add Item
                        </Button>
                    </div>


                    <div ref="itemsContainer" class="mt-4 space-y-4">
                        <div v-for="(item, index) in items" :key="item.id"
                            class="sortable-item overflow-hidden rounded-lg border bg-card shadow-xs">

                            <div
                                class="item-drag-handle flex cursor-grab items-center justify-between border-b bg-muted/40 px-4 py-2.5 active:cursor-grabbing">
                                <span class="text-sm font-medium text-foreground">
                                    Item #{{ index + 1 }}
                                </span>
                                <Button type="button" variant="ghost" size="sm"
                                    class="h-8 gap-1.5 text-muted-foreground hover:bg-destructive/10 hover:text-destructive"
                                    :aria-label="`Remove item ${index + 1}`" @click="removeItem(item.id)">
                                    <Trash2 class="h-4 w-4" />
                                    <span class="hidden sm:inline">Remove</span>
                                </Button>
                            </div>


                            <div class="space-y-4 p-4">

                                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-pr-${item.id}`">PR</Label>
                                        <Input :id="`item-pr-${item.id}`" v-model="item.pr"
                                            :name="`items[${index}][pr]`" placeholder="PR number" />
                                        <InputError class="mt-1" :message="errors[`items.${index}.pr`]" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-description-${item.id}`">Description</Label>
                                        <div class="min-w-0 w-full">
                                            <ItemDescriptionEditor :id="`item-description-${item.id}`"
                                                v-model="item.description" :name="`items[${index}][description]`" />
                                        </div>
                                        <InputError class="mt-1" :message="errors[`items.${index}.description`]" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-unit-${item.id}`">Unit</Label>
                                        <Select :id="`item-unit-${item.id}`" v-model="item.unit"
                                            :name="`items[${index}][unit]`">
                                            <SelectTrigger class="w-full">
                                                <SelectValue placeholder="Unit" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectLabel>Unit</SelectLabel>
                                                    <SelectItem value="Each">Each</SelectItem>
                                                    <SelectItem value="Pcs">Pcs</SelectItem>
                                                    <SelectItem value="Kg">Kg</SelectItem>
                                                    <SelectItem value="Box">Box</SelectItem>
                                                    <SelectItem value="Meter">Meter</SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <InputError class="mt-1" :message="errors[`items.${index}.unit`]" />
                                    </div>

                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-quantity-${item.id}`">Quantity</Label>
                                        <Input :id="`item-quantity-${item.id}`" v-model="item.quantity"
                                            :name="`items[${index}][quantity]`" type="number" min="0" step="any"
                                            placeholder="0" />
                                        <InputError class="mt-1" :message="errors[`items.${index}.quantity`]" />
                                    </div>

                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-rate-${item.id}`">Rate / Unit</Label>
                                        <Input :id="`item-rate-${item.id}`" v-model="item.rate_per_unit"
                                            :name="`items[${index}][rate_per_unit]`" type="number" min="0" step="any"
                                            placeholder="0.00" />
                                        <InputError class="mt-1" :message="errors[`items.${index}.rate_per_unit`]" />
                                    </div>

                                    <div class="flex flex-col gap-1.5">
                                        <Label :for="`item-line-total-${item.id}`">Line Total</Label>
                                        <Input :id="`item-line-total-${item.id}`"
                                            :model-value="getLineTotal(item).toFixed(2)"
                                            :name="`items[${index}][line_total]`" type="number" step="any" readonly
                                            class="bg-muted/50 font-semibold tabular-nums" />
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div
                        class="mt-6 flex flex-col items-end justify-between gap-4 border-t pt-6 sm:flex-row sm:items-center">
                        <div class="rounded-lg border bg-muted/40 px-4 py-2.5 text-right sm:text-left">
                            <span class="text-sm text-muted-foreground">Total Amount: </span>
                            <span class="text-xl font-bold tabular-nums">{{ grandTotal.toFixed(2) }}</span>
                        </div>

                        <Button type="submit" variant="default" :disabled="processing">
                            <Plus class="mr-2 h-4 w-4" />
                            {{ processing ? 'Saving...' : 'Create Quotation' }}
                        </Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
