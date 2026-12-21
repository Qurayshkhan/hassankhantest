<script setup>
import ItemDescriptionEditor from '@/components/ItemDescriptionEditor.vue';
import { ref } from 'vue';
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
import DeliveryChallanController from '@/actions/App/Http/Controllers/DeliveryChallanController';
import InputError from '@/components/InputError.vue';

import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import { VueDatePicker } from '@vuepic/vue-datepicker';
import { formatDisplayDate } from '@/lib/utils';

const props = defineProps({
    companies: Object
})
const items = ref([createItem()]);
const date = ref('');
function createItem() {
    return {
        id: `${Date.now()}-${Math.random()}`,
        description: '',
        unit: 'Each',
        quantity: 0.00,
    };
}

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
                title: 'Delivery Challans',
                href: '/delivery-challans',
            },
            {
                title: 'Create',
                href: '/delivery-challans/create',
            },
        ],
    },
});
useSortableItems(items, itemsContainer);
</script>

<template>

    <Head title="Create Delivery Challan" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <Card class="w-full">
            <CardHeader>
                <CardTitle>Create Delivery Challan</CardTitle>
            </CardHeader>

            <CardContent>
                <Form v-bind="DeliveryChallanController.store.form()" v-slot="{ errors, processing }">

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
                            <Label for="po_number">PO Number</Label>
                            <Input id="po_number" name="po_number" placeholder="Enter PO number" />
                            <InputError class="mt-1" :message="errors.po_number" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <Label for="delivery_date">Date</Label>
                            <VueDatePicker v-model="date" uid="delivery_date" placeholder="dd/mm/yyyy"
                                :formats="{ input: 'dd/MM/yyyy' }" :time-config="{ enableTimePicker: false }"
                                :auto-apply="true" />
                            <input type="hidden" name="delivery_date" :value="formatDisplayDate(date)" />
                            <InputError class="mt-1" :message="errors.delivery_date" />
                        </div>
                    </div>


                    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t pt-6">
                        <div>
                            <h2 class="text-lg font-semibold">Items</h2>
                            <p class="text-sm text-muted-foreground">
                                Add one or more items to this challan.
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
                                class="item-drag-handle flex cursor-grab items-center justify-between border-b px-4 py-2.5 active:cursor-grabbing bg-[#A7721C] text-white">
                                <span class="text-sm font-medium">
                                    Item #{{ index + 1 }}
                                </span>
                                <Button type="button" variant="ghost" size="sm"
                                    class="h-8 gap-1.5 text-white hover:bg-destructive/10 hover:text-white"
                                    :disabled="items.length === 1" :aria-label="`Remove item ${index + 1}`"
                                    @click="removeItem(item.id)">
                                    <Trash2 class="h-4 w-4" />
                                    <span class="hidden sm:inline">Remove</span>
                                </Button>
                            </div>


                            <div class="space-y-4 p-4">


                                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    <div class="flex min-w-0 flex-col gap-1.5">
                                        <Label :for="`item-description-${item.id}`">Item Description</Label>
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
                                                <SelectValue placeholder="Select a unit" />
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
                                        <Label :for="`item-quantity-${item.id}`">Qty</Label>
                                        <Input :id="`item-quantity-${item.id}`" v-model="item.quantity"
                                            :name="`items[${index}][quantity]`" type="number" min="0" step="any"
                                            placeholder="0" />
                                        <InputError class="mt-1" :message="errors[`items.${index}.quantity`]" />
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-lg border bg-muted/20 p-4 sm:p-5">
                        <h2 class="text-base font-semibold">Delivery Through (Signature)</h2>
                        <p class="mb-4 text-sm text-muted-foreground">
                            Optional: enter a name or upload a signature file.
                        </p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-1.5">
                                <Label for="signature_text">Signature Text</Label>
                                <Input id="signature_text" name="signature_text"
                                    placeholder="Enter name or signature text" />
                                <InputError class="mt-1" :message="errors.signature_text" />
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <Label for="signature_file">Signature File</Label>
                                <Input id="signature_file" name="signature_file" type="file" accept="image/*,.pdf" />
                                <InputError class="mt-1" :message="errors.signature_file" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-2 border-t pt-6">
                        <Button type="submit" variant="default" :disabled="processing">
                            <Plus class="mr-2 h-4 w-4" />
                            {{ processing ? 'Saving...' : 'Create Delivery Challan' }}
                        </Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
