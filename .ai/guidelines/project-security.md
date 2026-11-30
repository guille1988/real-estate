# Project Security Rules

- A parameter whose job is to carry a secret is marked `#[SensitiveParameter]` (with `use SensitiveParameter;`), so a stack trace never shows its value: a password, a token, a key, or an array of credentials (`#[SensitiveParameter] public string $password` in `LoginData`). This is the convention Laravel follows in its own code (`Hasher::make()`, `SessionGuard::attempt(array $credentials)`, `Http::withToken()`).
- A generic entry point for data is not marked, even when a secret sometimes travels through it: `AbstractData::from(array $attributes)` stays unmarked, as Laravel leaves `Model::fill(array $attributes)`.
- This is a judgement made while writing the code, not a test: decide by what the parameter is for, not by its name.

## Configuration

- Nothing read back from storage rebuilds a PHP object an attacker could have shaped if the `APP_KEY` leaked: the session is stored as JSON (`'serialization' => 'json'` in `config/session.php`), and the cache unserializes only the classes of a cached listing (`'serializable_classes'` in `config/cache.php`: the paginator and its Eloquent collection of arrays). A resource is cached as the array it sends, which the cache macros do on their own; a model or any other object is never cached.
- The `array` cache store of the tests serializes (`'serialize' => true`), so a test that reads from the cache fails as production would when something that cannot come back is cached.
- The session cookie is sent only over HTTPS in production (`'secure'` defaults to `APP_ENV === 'production'`).
- The `local` disk is private and is not served (`'serve' => false`): Laravel opens no `storage/{path}` route. The public files are served through the `public/storage` link.
