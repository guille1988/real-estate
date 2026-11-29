# Laravel Attributes Over Class Properties

- When Laravel has an attribute for something a class would otherwise declare as a property or a method, the attribute is used, so the body of the class keeps only its own logic.
- Commands: `#[Signature('format:images {--format=} {--path=}')]` and `#[Description('...')]`, never `protected $signature` and `protected $description`.
- Models: `#[Table]`, `#[Unguarded]`, `#[Hidden]`, `#[Visible]`, `#[Appends]`, `#[RouteKey]`, `#[UseFactory]`, `#[UsePolicy]`, `#[UseEloquentBuilder]`, `#[CollectedBy]`, `#[ObservedBy]`, `#[ScopedBy]`, `#[WithoutTimestamps]`, `#[WithoutIncrementing]`, instead of the matching properties and methods.
- Form requests (`#[StopOnFirstFailure]`, `#[ErrorBag]`, `#[RedirectTo]`), resources (`#[Collects]`, `#[PreserveKeys]`), jobs (`#[Queue]`, `#[Tries]`, `#[Timeout]`, `#[Backoff]`) and factories (`#[UseModel]`) follow the same rule.
- Controllers receive the signed-in user as `#[CurrentUser] User $user` and are authorized with `#[Authorize]`. Middleware stays in the routes, never in `#[Middleware]` on a controller.
- Container attributes that inject a dependency (`#[Storage('images')]`, `#[Config('...')]`) are not used: a disk or a configuration value is read with its helper or facade where it is needed.
