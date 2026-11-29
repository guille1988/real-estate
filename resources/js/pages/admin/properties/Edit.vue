<script setup lang="ts">
import Edit from '@/components/admin/properties/Edit.vue';
import type { EditPropertyInterface } from '@/types/admin/interfaces/EditPropertyInterface';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    property: EditPropertyInterface;
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>

<template>
    <Edit :types="types" :locations="locations" :property="property" />
</template>
