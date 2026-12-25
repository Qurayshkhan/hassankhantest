<script setup lang="ts">
import { Label } from "@/components/ui/label"
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import InputError from "@/components/InputError.vue"

type CompanyOption = {
  id: string | number
  name?: string | null
  branch?: string | null
}

defineProps<{
  companies: CompanyOption[]
  error?: string
  defaultValue?: string | number
  modelValue?: string | number
}>()

defineEmits<{
  "update:modelValue": [value: string | number]
}>()
</script>

<template>
  <div class="flex flex-col gap-1.5">
    <Label for="company_id">Customer</Label>
    <Select
      name="company_id"
      :default-value="defaultValue"
      :model-value="modelValue"
      @update:model-value="$emit('update:modelValue', $event)"
    >
      <SelectTrigger id="company_id" class="w-full">
        <SelectValue placeholder="Select a customer" />
      </SelectTrigger>
      <SelectContent>
        <SelectGroup>
          <SelectLabel>Customer Name</SelectLabel>
          <SelectItem v-for="company in companies" :key="company.id" :value="company.id">
            {{ `${company.name ?? ''}${company.branch ? ` (${company.branch})` : ''}` }}
          </SelectItem>
        </SelectGroup>
      </SelectContent>
    </Select>
    <InputError class="mt-1" :message="error" />
  </div>
</template>
