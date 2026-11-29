# Project Controller Rules

- In the props given to `inertia()->render()`, and in any other `key => value` array of a controller, every entry fits on one line, so the array reads straight through as a list of keys and their values.
- A value that needs more than one line goes into a variable above the array, named after its key in camelCase (`'pricing_details'` becomes `$pricingDetails`), and the array uses the variable.
- A lazy value stays lazy: the variable holds the closure, not its result (`$stats = fn (): array => ...;`, then `'stats' => $stats`), so Inertia still runs it only when the page asks for that prop.
- What goes into the variable is the plain function that gets the data, never Inertia's wrapper: `inertia()->scroll()`, `defer()`, `optional()`, `merge()`, `once()` and the like describe the response, so they stay inline at their key (`$properties = fn (): LengthAwarePaginator => ...;`, then `'properties' => inertia()->scroll($properties)`).
- A value that fits on one line stays in the array: `'types' => PropertyTypeEnum::toResponse(...)`, `'last_seven_days_messages' => $action->execute(...)`.
- A prop is handed to Inertia as it comes: a paginator, a collection, a resource or a data object is not turned into an array first, because Inertia calls `toArray()` on whatever is `Arrayable` and resolves resources itself. An array is built before only when something else needs it, such as the cache.
