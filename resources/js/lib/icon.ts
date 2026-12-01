import { type Component, defineAsyncComponent } from 'vue';

export function iconComponent(icon: string): Component {
    return defineAsyncComponent(
        (): Promise<Component> =>
            import(`../components/icons/${icon}.vue`) as Promise<Component>,
    );
}
