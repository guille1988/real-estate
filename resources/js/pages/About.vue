<script setup lang="ts">
import Achievements from '@/components/about/achievements/Achievements.vue';
import Clients from '@/components/about/clients/Clients.vue';
import Journey from '@/components/about/journey/Journey.vue';
import MeetTeam from '@/components/about/meet-team/MeetTeam.vue';
import NavigatingExperience from '@/components/about/navigating-experience/NavigatingExperience.vue';
import Values from '@/components/about/values/Values.vue';
import type { AboutAssetsInterface } from '@/types/app/interfaces/AboutAssetsInterface';

defineProps<{
    assets: AboutAssetsInterface;
    teamPhotos: Record<string, string>;
}>();
</script>

<template>
    <Journey :house="assets.house" />
    <Values />
    <Achievements />
    <NavigatingExperience />
    <MeetTeam :photos="teamPhotos" />
    <Clients />
</template>
