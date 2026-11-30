# Project Model Rules

- Every model declares its table with `#[Table('amenities')]`, even when it is the name Laravel would guess from the class: what a model reads is written on it, never left to the convention. `Faq` and `Team` read `faq` and `team`, which Laravel would not guess.
- Every model hides its `id` and every foreign key with `#[Hidden]` (`#[Hidden(['id', 'property_id'])]`, `#[Hidden('id')]` when it has none), so a model that is turned into an array or JSON without its resource never shows them; the frontend knows a record only by its `uuid`.
- `casts()` lists every column of the table, in the order of the table, each with its type: `id` and the numbers `integer`, the texts `string`, the timestamps `datetime`, and the booleans, enums and JSON with their own cast. No column is left uncast and no cast names a column that does not exist.
- The docblock of a model lists every column and every relation as `@property-read`, never `@property`: a model changes only through `create()` or `update()`. A relation is listed with what it returns (`@property-read Property $property`, `@property-read Collection<int, Image> $images`, `@property-read PricingDetailCollection $pricingDetails` when the model has its own collection).
- Behaviour shared by the three messages of the panel (`ContactMessage`, `Inquiry`, `PropertyMessage`) lives in the trait `App\Models\Traits\CanBeRead`: `getMessage()`, `unread()` and `markAsRead()`.
- Every Eloquent call that starts from the model class goes through `query()`: `Property::query()->create([...])`, `Property::query()->where(...)`, `Property::query()->updateOrCreate([...], [...])`. Never call the builder method statically on the model (`Property::create()`, `Property::where()`, `Property::find()`), because the IDE cannot resolve it. When more calls follow, `Property::query()` stays on the line of the variable and the rest go below it, one per line:

```php
$property = Property::query()
    ->create([
        'title' => $data->title,
    ]);
```

- A model is never built with `new` and saved with `->save()`, and a record is never created by assigning its attributes one by one: every value goes in the array given to `create()`, `updateOrCreate()` or `firstOrCreate()` on the query.
- `tests/Architecture/ModelsTest.php` checks every model in `app/Models` on its own and fails when one of these rules breaks, naming the model and the column.
