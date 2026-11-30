# Project Security Rules

- A parameter whose job is to carry a secret is marked `#[SensitiveParameter]` (with `use SensitiveParameter;`), so a stack trace never shows its value: a password, a token, a key, or an array of credentials (`#[SensitiveParameter] public string $password` in `LoginData`). This is the convention Laravel follows in its own code (`Hasher::make()`, `SessionGuard::attempt(array $credentials)`, `Http::withToken()`).
- A generic entry point for data is not marked, even when a secret sometimes travels through it: `AbstractData::from(array $attributes)` stays unmarked, as Laravel leaves `Model::fill(array $attributes)`.
- This is a judgement made while writing the code, not a test: decide by what the parameter is for, not by its name.

## Captcha

- Every form a guest can send writes into the panel without a session (contact, the inquiry of a property, "make it happen", the newsletter), so it asks for a Cloudflare Turnstile captcha and a bot cannot fill the panel. Its Form Request receives `App\Rules\TurnstileRule` as a parameter of `rules()` and validates `captcha_token` with it. Every page receives `captcha_site_key` as a shared prop, and `components/shared/captcha/CaptchaWidget.vue` renders the widget and asks it for a new token after every answer, because a token serves one request.
- The widget appears only when Cloudflare wants the person to interact (`appearance: 'interaction-only'`), so a form looks the same as without it: the classes a form gives the widget (its spacing) apply only while it shows something. When it appears it is the compact one, which fits the narrowest phone, and it sits where the person is about to click: beside the button of the form, or above it when the row has no room, and beside the email of the newsletter wherever the footer leaves room for it (shrunk to 80% where the room is just short of it, through `--captcha-scale`, which shrinks the box of Cloudflare and never the message), or below it, aligned with it, where there is none.
- When Cloudflare does not answer (a failed connection or a server error), the form is refused, never let through, with its own message (`captcha.unavailable`) so the person knows to try again later; the widget shows the same message when its script cannot load. The rule catches only `ConnectionException`, so any other failure, such as a test that forgets to fake Cloudflare, is never hidden as a refused captcha.
- `.env.example` and `.env.testing` carry Cloudflare's test keys, which always pass on any domain; production uses the keys of its own widget.

## Configuration

- Nothing read back from storage rebuilds a PHP object an attacker could have shaped if the `APP_KEY` leaked: the session is stored as JSON (`'serialization' => 'json'` in `config/session.php`), and the cache unserializes only the classes of a cached listing (`'serializable_classes'` in `config/cache.php`: the paginator and its Eloquent collection of arrays). A resource is cached as the array it sends, which the cache macros do on their own; a model or any other object is never cached.
- The `array` cache store of the tests serializes (`'serialize' => true`), so a test that reads from the cache fails as production would when something that cannot come back is cached.
- The session cookie is sent only over HTTPS in production (`'secure'` defaults to `APP_ENV === 'production'`).
- The `local` disk is private and is not served (`'serve' => false`): Laravel opens no `storage/{path}` route. The public files are served through the `public/storage` link.
