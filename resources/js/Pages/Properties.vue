<template>
    <Layout>
        <Search
            :properties="properties"
            :areas="areas"
            :locations="locations"
            :prices="prices"
            :types="types"
            :filters="filters"
        />
        <MakeItHappen
            :locations="locations"
            :types="types"
            :budgets="budgets"
            :bathrooms="bathrooms"
            :bedrooms="bedrooms"
        />
    </Layout>
</template>

<script setup lang="ts">
import Layout from '@/Components/Layout/Layout.vue';
import MakeItHappen from '@/Components/Properties/MakeItHappen/MakeItHappen.vue';
import Search from '@/Components/Properties/Search/Search.vue';
import type { PropertyAreaRangeEnum } from '@/Types/App/Enums/PropertyAreaRangeEnum';
import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyMessageBudgetEnum } from '@/Types/App/Enums/PropertyMessageBudgetEnum';
import type { PropertyPriceRangeEnum } from '@/Types/App/Enums/PropertyPriceRangeEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { FilterInterface } from '@/Types/App/Interfaces/FilterInterface';
import type { IndexPropertyPaginatedInterface } from '@/Types/App/Interfaces/IndexPropertyPaginatedInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    properties: IndexPropertyPaginatedInterface;
    filters: FilterInterface;
    areas: OptionInterface<PropertyAreaRangeEnum>[];
    locations: OptionInterface<PropertyLocationEnum>[];
    prices: OptionInterface<PropertyPriceRangeEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
}>();
</script>
