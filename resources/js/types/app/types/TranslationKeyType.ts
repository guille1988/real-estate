import type english from '@/lang/en.json';

type LeafPaths<Node, Path extends string = ''> = Node extends string
    ? Path
    : Node extends readonly unknown[]
      ? never
      : {
            [Key in keyof Node & string]: LeafPaths<
                Node[Key],
                Path extends '' ? Key : `${Path}.${Key}`
            >;
        }[keyof Node & string];

export type TranslationKeyType = LeafPaths<typeof english>;
