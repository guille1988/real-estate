// vite.config.ts runs lang:export with this function of Node; the project has no Node types, only this one.
declare module 'node:child_process' {
    export function execSync(
        command: string,
        options?: { stdio?: string },
    ): unknown;
}
