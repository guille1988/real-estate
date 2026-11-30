import type { TurnstileInterface } from '@/types/app/interfaces/TurnstileInterface';

const scriptUrl: string =
    'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';

let loadingTurnstile: Promise<TurnstileInterface> | undefined;

// Each form that shows the widget asks for the script; it is added to the page only once.
export const loadTurnstile = (): Promise<TurnstileInterface> => {
    loadingTurnstile ??= new Promise(
        (
            resolve: (turnstile: TurnstileInterface) => void,
            reject: (reason: Error) => void,
        ): void => {
            const script: HTMLScriptElement = document.createElement('script');

            script.src = scriptUrl;
            script.addEventListener('load', (): void => {
                return window.turnstile === undefined
                    ? reject(
                          new Error(
                              'The Turnstile script loaded without its API.',
                          ),
                      )
                    : resolve(window.turnstile);
            });
            script.addEventListener('error', (): void => {
                loadingTurnstile = undefined;
                reject(new Error('The Turnstile script could not be loaded.'));
            });

            document.head.append(script);
        },
    );

    return loadingTurnstile;
};
