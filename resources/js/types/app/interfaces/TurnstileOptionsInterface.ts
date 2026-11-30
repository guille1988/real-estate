export interface TurnstileOptionsInterface {
    sitekey: string;
    // The site is dark, so the widget is too.
    theme: 'dark';
    // The other sizes are at least 300 px wide, more than a form has on the narrowest phone.
    size: 'compact';
    // Hidden until Cloudflare wants the person to interact, so a form looks the same as without it.
    appearance: 'interaction-only';
    'response-field': boolean;
    callback: (token: string) => void;
    'expired-callback': () => void;
    'error-callback': () => void;
    'before-interactive-callback': () => void;
}
