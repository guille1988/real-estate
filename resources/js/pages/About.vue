<template>
    <Layout>
        <Journey :house="assets.house" />
        <Values />
        <Achievements />
        <NavigatingExperience />
        <MeetTeam :team="team" />
        <Clients :clients="clients" />
    </Layout>
</template>

<script setup lang="ts">
import Achievements from '@/components/about/achievements/Achievements.vue';
import Clients from '@/components/about/clients/Clients.vue';
import Journey from '@/components/about/journey/Journey.vue';
import MeetTeam from '@/components/about/meet-team/MeetTeam.vue';
import NavigatingExperience from '@/components/about/navigating-experience/NavigatingExperience.vue';
import Values from '@/components/about/values/Values.vue';
import Layout from '@/components/layout/Layout.vue';
import type { AboutAssetsInterface } from '@/types/app/interfaces/AboutAssetsInterface';
import type { ClientInterface } from '@/types/app/interfaces/ClientInterface';
import type { TeamInterface } from '@/types/app/interfaces/TeamInterface';

defineProps<{
    assets: AboutAssetsInterface;
    team: TeamInterface[];
    clients: ClientInterface[];
}>();
</script>
