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
import Layout from '@/components/layout/Layout.vue';
import MakeItHappen from '@/components/properties/make-it-happen/MakeItHappen.vue';
import Search from '@/components/properties/search/Search.vue';
import type { PropertyAreaRangeEnum } from '@/types/app/enums/PropertyAreaRangeEnum';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyPriceRangeEnum } from '@/types/app/enums/PropertyPriceRangeEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { FilterInterface } from '@/types/app/interfaces/FilterInterface';
import type { IndexPropertyPaginatedInterface } from '@/types/app/interfaces/IndexPropertyPaginatedInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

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
