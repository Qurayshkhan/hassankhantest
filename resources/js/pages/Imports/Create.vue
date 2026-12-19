<script setup>
import { ref } from 'vue';
import { Form, Head } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import Button from '@/components/ui/button/Button.vue';
import InputError from '@/components/InputError.vue';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Upload } from '@lucide/vue';
import { VueDatePicker } from '@vuepic/vue-datepicker';
import { formatDisplayDate } from '@/lib/utils';

const date = ref('');

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Imports', href: '/imports' }],
    },
});
</script>

<template>
    <Head title="Imports" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <Card class="w-full">
            <CardHeader>
                <CardTitle>Import File</CardTitle>
            </CardHeader>

            <CardContent>
                <Form action="/imports" method="post" enctype="multipart/form-data" v-slot="{ errors, processing }">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <Label for="type">Import Type</Label>
                            <Select name="type" default-value="quotations">
                                <SelectTrigger id="type" class="w-full">
                                    <SelectValue placeholder="Select import type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="quotations">Quotations</SelectItem>
                                    <SelectItem value="delivery-challans">Delivery Challans</SelectItem>
                                    <SelectItem value="invoices">Invoices</SelectItem>
                                    <!-- <SelectItem value="ses">SES Documents</SelectItem> -->
                                </SelectContent>
                            </Select>
                            <InputError class="mt-1" :message="errors.type" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <Label for="date">Date</Label>
                             <VueDatePicker v-model="date" uid="delivery_date" placeholder="dd/mm/yyyy"
                                :formats="{ input: 'dd/MM/yyyy' }" :time-config="{ enableTimePicker: false }"
                                :auto-apply="true" />
                            <input type="hidden" name="date" :value="formatDisplayDate(date)" />
                            <InputError class="mt-1" :message="errors.date" />
                        </div>

                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <Label for="file">File</Label>
                            <Input id="file" name="file" type="file" accept=".csv,.xls,.xlsx" />
                            <p class="text-xs text-muted-foreground">CSV or Excel file, up to 10 MB.</p>
                            <InputError class="mt-1" :message="errors.file" />
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end">
                        <Button type="submit" variant="default" :disabled="processing">
                            <Upload class="mr-2 h-4 w-4" />
                            {{ processing ? 'Uploading...' : 'Upload File' }}
                        </Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
