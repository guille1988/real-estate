// The props arrive in camelCase, so a key of lang/ is turned into the name its photo arrives under.
export function camel(words: string): string {
    return words.replace(
        /_([a-z])/g,
        (_match: string, letter: string): string => letter.toUpperCase(),
    );
}
