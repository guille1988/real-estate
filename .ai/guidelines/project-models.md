# Project Model Rules

- Every model hides its `id` and every foreign key with `#[Hidden]` (`#[Hidden(['id', 'property_id'])]`, `#[Hidden('id')]` when it has none), so a model that is turned into an array or JSON without its resource never shows them; the frontend knows a record only by its `uuid`.
- `casts()` lists every column of the table, in the order of the table, each with its type: `id` and the numbers `integer`, the texts `string`, the timestamps `datetime`, and the booleans, enums and JSON with their own cast. No column is left uncast and no cast names a column that does not exist.
- The docblock of a model lists every column and every relation as `@property-read`, never `@property`: a model changes only through `create()` or `update()`. A relation is listed with what it returns (`@property-read Property $property`, `@property-read Collection<int, Image> $images`, `@property-read PricingDetailCollection $pricingDetails` when the model has its own collection).
- `tests/Architecture/ModelsTest.php` checks every model in `app/Models` on its own and fails when one of these rules breaks, naming the model and the column.
