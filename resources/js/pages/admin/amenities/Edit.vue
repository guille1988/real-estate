<script setup lang="ts">
import Edit from '@/components/admin/amenities/Edit.vue';
import type { EditAmenityInterface } from '@/types/admin/interfaces/EditAmenityInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    amenity: EditAmenityInterface;
    properties: OptionInterface<number | string>[];
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Edit :amenity="amenity" :properties="properties" />
    </div>
</template>
