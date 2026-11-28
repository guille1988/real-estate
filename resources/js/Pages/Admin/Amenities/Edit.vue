<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Edit :amenity="amenity" :properties="properties" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Edit from '@/Components/Admin/Amenities/Edit.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { EditAmenityInterface } from '@/Types/Admin/Interfaces/EditAmenityInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    amenity: EditAmenityInterface;
    properties: OptionInterface<number | string>[];
}>();
</script>
