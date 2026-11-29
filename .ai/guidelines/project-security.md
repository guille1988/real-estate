# Project Security Rules

- A parameter whose job is to carry a secret is marked `#[SensitiveParameter]` (with `use SensitiveParameter;`), so a stack trace never shows its value: a password, a token, a key, or an array of credentials (`#[SensitiveParameter] public string $password` in `LoginData`). This is the convention Laravel follows in its own code (`Hasher::make()`, `SessionGuard::attempt(array $credentials)`, `Http::withToken()`).
- A generic entry point for data is not marked, even when a secret sometimes travels through it: `AbstractData::from(array $attributes)` stays unmarked, as Laravel leaves `Model::fill(array $attributes)`.
- This is a judgement made while writing the code, not a test: decide by what the parameter is for, not by its name.
