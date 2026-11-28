import type FacebookPath from '@/Components/Icons/Paths/FacebookPath.vue';
import type LinkedinPath from '@/Components/Icons/Paths/LinkedinPath.vue';
import type XPath from '@/Components/Icons/Paths/XPath.vue';
import type YoutubePath from '@/Components/Icons/Paths/YoutubePath.vue';

export type PathComponentType =
    | typeof FacebookPath
    | typeof LinkedinPath
    | typeof XPath
    | typeof YoutubePath;
