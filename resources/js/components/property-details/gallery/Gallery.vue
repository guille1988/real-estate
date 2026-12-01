<script setup lang="ts">
import type { ComponentPublicInstance, ComputedRef } from 'vue';
import { computed, onMounted, type Ref, ref, watch } from 'vue';

import BathroomIcon from '@/components/icons/BathroomIcon.vue';
import BedroomIcon from '@/components/icons/BedroomIcon.vue';
import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import HouseIcon from '@/components/icons/HouseIcon.vue';
import LocalizationIcon from '@/components/icons/LocalizationIcon.vue';
import Amenity from '@/components/property-details/gallery/Amenity.vue';
import Description from '@/components/property-details/gallery/Description.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import { t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { PropertyDescriptionInterface } from '@/types/app/interfaces/PropertyDescriptionInterface';
import type { PropertyImageInterface } from '@/types/app/interfaces/PropertyImageInterface';
import type { ShowPropertyInterface } from '@/types/app/interfaces/ShowPropertyInterface';

const { property }: { property: ShowPropertyInterface } = defineProps<{
    property: ShowPropertyInterface;
}>();

const descriptionCards: PropertyDescriptionInterface[] = [
    {
        id: 1,
        icon: BathroomIcon,
        title: 'property.gallery.bathrooms',
        description: property.bathrooms,
    },
    {
        id: 2,
        icon: BedroomIcon,
        title: 'property.gallery.bedrooms',
        description: property.bedrooms,
    },
    {
        id: 3,
        icon: HouseIcon,
        title: 'property.gallery.area',
        description: property.area,
    },
];

const thumbnailContainer: Ref<HTMLElement | null> = ref<HTMLElement | null>(
    null,
);
const thumbnailRefs: Record<string, HTMLElement> = {};

const isPreviewOpen: Ref<boolean> = ref<boolean>(false);

const openPreview = (): void => {
    isPreviewOpen.value = true;
};

const setThumbnailRef = (
    el: Element | ComponentPublicInstance | null,
    uuid: string,
): void => {
    if (el instanceof Element) {
        thumbnailRefs[uuid] = el as HTMLElement;
    }
};

const currentImage: Ref<string> = ref<string>(
    property.images.at(0)?.uuid ?? '',
);

const getCurrentImage: ComputedRef<PropertyImageInterface | undefined> =
    computed<PropertyImageInterface | undefined>(
        (): PropertyImageInterface | undefined =>
            property.images.find(
                (image: PropertyImageInterface) =>
                    image.uuid === currentImage.value,
            ) ?? property.images.at(0),
    );

const scrollToSelectedThumbnail = (): void => {
    if (!thumbnailContainer.value) return;

    const selectedThumbnail = thumbnailRefs[currentImage.value];

    if (!selectedThumbnail) return;

    const containerRect = (
        thumbnailContainer.value as HTMLElement
    ).getBoundingClientRect();

    const thumbnailRect = selectedThumbnail.getBoundingClientRect();

    if (isNotVisible(thumbnailRect, containerRect)) {
        const scrollLeft =
            selectedThumbnail.offsetLeft -
            containerRect.width / 2 +
            thumbnailRect.width / 2;

        (thumbnailContainer.value as HTMLElement).scrollTo({
            left: scrollLeft,
            behavior: 'smooth',
        });
    }
};

const isNotVisible = (
    thumbnailRect: DOMRect,
    containerRect: DOMRect,
): boolean => {
    return (
        thumbnailRect.left < containerRect.left ||
        thumbnailRect.right > containerRect.right
    );
};

const nextImage = (): void => {
    const currentIndex: number = property.images.findIndex(
        (image: PropertyImageInterface) => image.uuid === currentImage.value,
    );
    const nextIndex: number = (currentIndex + 1) % property.images.length;

    currentImage.value =
        property.images.at(nextIndex)?.uuid ?? currentImage.value;
};

const previousImage = (): void => {
    const currentIndex: number = property.images.findIndex(
        (image: PropertyImageInterface) => image.uuid === currentImage.value,
    );
    const prevIndex: number =
        (currentIndex - 1 + property.images.length) % property.images.length;

    currentImage.value =
        property.images.at(prevIndex)?.uuid ?? currentImage.value;
};

watch(currentImage, (): void => {
    scrollToSelectedThumbnail();
});

onMounted((): void => {
    scrollToSelectedThumbnail();
});
</script>

<template>
    <section class="w-full max-w-full bg-canvas py-8 text-ink">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div
                class="flex flex-wrap items-center justify-between border-b border-shade-800 pb-4"
            >
                <div class="mb-2 flex flex-wrap items-center gap-2 sm:mb-0">
                    <h1 class="text-xl font-semibold">
                        {{ property.title }}
                    </h1>
                    <div class="flex items-center text-sm text-shade-400">
                        <LocalizationIcon class="mr-1 h-4 w-4" />
                        {{ property.address }}
                    </div>
                </div>
                <div class="text-xl font-semibold">
                    {{ property.price }}
                </div>
            </div>

            <div class="mt-6 mb-6 w-full">
                <div class="-mx-4 overflow-x-auto" ref="thumbnailContainer">
                    <div class="flex min-w-max gap-2 px-4 pt-3 pb-2">
                        <div
                            v-for="image in property.images"
                            :key="image.uuid"
                            :ref="(el) => setThumbnailRef(el, image.uuid)"
                            class="h-14 w-20 shrink-0 cursor-pointer overflow-hidden rounded-lg transition-all duration-200 sm:h-16 sm:w-24"
                            :class="{
                                'ring-2 ring-purple-600 ring-offset-2 ring-offset-canvas':
                                    currentImage === image.uuid,
                            }"
                            @click="currentImage = image.uuid"
                        >
                            <img
                                :src="image.lowQualityUrl"
                                loading="lazy"
                                decoding="async"
                                :alt="t('property.gallery.photo')"
                                class="h-full w-full object-cover transition-opacity hover:opacity-75"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="mx-auto overflow-hidden rounded-lg">
                    <button
                        type="button"
                        class="block w-full"
                        @click="openPreview"
                        :aria-label="t('property.gallery.enlarge')"
                    >
                        <img
                            :src="getCurrentImage?.highQualityUrl"
                            :alt="t('property.gallery.photo')"
                            class="h-[300px] w-full cursor-zoom-in object-cover sm:h-[400px] md:h-[500px]"
                        />
                    </button>
                </div>
            </div>

            <Modal v-model="isPreviewOpen">
                <div class="flex items-center justify-center">
                    <img
                        :src="getCurrentImage?.highQualityUrl"
                        :alt="t('property.gallery.photo')"
                        class="max-h-[65vh] w-auto max-w-full rounded-md"
                    />
                </div>
            </Modal>

            <div class="flex items-center justify-center gap-4 py-4">
                <button
                    class="rounded-full bg-shade-800 p-2 transition-colors hover:bg-shade-700"
                    :aria-label="t('property.gallery.previous')"
                    @click="previousImage"
                >
                    <ChevronIcon :direction="ChevronDirectionEnum.Left" />
                </button>

                <div
                    class="flex max-w-[60vw] justify-center gap-1 overflow-x-auto py-1"
                >
                    <button
                        v-for="(image, index) in property.images"
                        :key="image.uuid"
                        :aria-label="
                            t('property.gallery.show', {
                                number: index + 1,
                            })
                        "
                        class="h-2 w-2 shrink-0 rounded-full"
                        :class="{
                            'bg-purple-600': currentImage === image.uuid,
                            'bg-shade-600': currentImage !== image.uuid,
                        }"
                        @click="currentImage = image.uuid"
                    ></button>
                </div>
                <button
                    class="rounded-full bg-shade-800 p-2 transition-colors hover:bg-shade-700"
                    :aria-label="t('property.gallery.next')"
                    @click="nextImage"
                >
                    <ChevronIcon :direction="ChevronDirectionEnum.Right" />
                </button>
            </div>

            <div
                class="grid grid-cols-1 gap-8 border-t border-shade-800 py-8 md:grid-cols-2"
            >
                <div>
                    <h2 class="mb-4 text-xl font-semibold">
                        {{ t('property.gallery.description') }}
                    </h2>
                    <p class="mb-6 text-shade-400">
                        {{ property.description }}
                    </p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <Description
                            v-for="descriptionCard in descriptionCards"
                            :key="descriptionCard.id"
                            :card="descriptionCard"
                        />
                    </div>
                </div>

                <div>
                    <h2 class="mb-8 text-2xl font-medium">
                        {{ t('property.gallery.amenities') }}
                    </h2>
                    <ul class="space-y-6">
                        <Amenity
                            v-for="amenity in property.amenities"
                            :key="amenity.uuid"
                            :card="amenity"
                        />
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>
