# Laravel Over Native PHP

- When Laravel has its own version of something, use it instead of native PHP, because a test can fake it. The order is always: Laravel's global helper first (`str()`, `now()`, `collect()`, `e()`, `logger()`, `fake()`, `base_path()`), then its facade or class when no helper exists (`File::get()`, `Process::run()`, `Http`, `Sleep::for()`, `Js::encode()`, `Number::format()`), and native PHP only when Laravel has nothing.
- `NoNativeFunctionRule` (PHPStan) reports the native functions that have a Laravel version and names the one to use. Array functions are not covered: they follow the collections and arrays convention below.
- A string is built by interpolation, never with `sprintf()`, and a variable inside a string has no braces unless what follows it would be read as part of it (`"$name - $site"`, but `"{$name}s"`). `NoNeedlessInterpolationBracesRule` reports the needless ones.
- To change a string, `str()` starts from it: `str($key)->snake()->toString()`, never `str()->snake($key)`, because the IDE cannot follow the object `str()` returns without a value. `str()` without one is only for what Laravel generates from nothing (`str()->uuid()`, `str()->ulid()`, `str()->random(40)`, `str()->password()`) and for the methods that control those generators in tests (`str()->freezeUuids()`, `str()->createRandomStringsUsing()`). `NoStrWithoutValueRule` reports any other method.
- A value built with `str()` goes on with `append()` and `prepend()`, never with a dot glued to the chain (`str($name)->upper().'!'`), which mixes two ways of building one string; a fixed text with a variable is written with interpolation (`"$randomName{$format->getExtension()}"`). `NoStrConcatenationRule` reports it.

## Building objects

- A Laravel object is never built by hand when a helper or a facade gives it. Look first for the facade method that already does the job: `Image::fromPath($path)->dimensions()`, not `new Illuminate\Http\File($path)`; `rescue()` turns its failure into a value.
- When no helper or facade gives the object, resolve it through the container (`app(SomeClass::class)`, `app()->make(SomeClass::class, [...])`), so a test can swap it.
- `new` stays only where it is essential: a data object building itself in `from()`, a thrown exception, a value object, a test double, Reflection, PHPStan's own types. This is a judgement call, not a PHPStan rule.

## Collections and arrays

- Data that arrives as a collection stays a collection until the end; never switch back and forth between collection and array.
- A list is taken from its source in the shape the code that follows needs: as a collection from the source itself when collection methods come next (`$validated->collect('images')`, where `$validated` is `$this->safe()` in `toData()` and `$validator->safe()` in an `after()` hook, which reads what the rules already validated and never the request, `config()->collection('queue.connections')`), as an array when an array is enough (`->array('uuids')` for `whereIn()`). It is never taken as an array to be wrapped in `collect()` (`collect($validated->array('images'))`).
- Data that is already an array and needs one simple step uses the native function (`in_array()`, one `array_filter()`); work of several steps (filter, map, group) becomes a collection.
- `toArray()` and `all()`: when both give the same result (a request, a collection of strings or numbers) use the shorter `all()`; when they differ use the one the place needs. `toArray()` turns the objects inside into arrays and is the one for a paginator, a model, and a collection of data objects or resources that must arrive as arrays; `all()` keeps the objects inside as they are. Rector changes a `toArray()` that gives the same result into `all()` when it is sure of the type, and `NoToArrayWhereAllRule` (PHPStan) reports the ones it leaves: a `toArray()` on a collection whose items can never be objects.
