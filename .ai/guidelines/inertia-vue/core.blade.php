@scoped(['resources/js/**'])
# Inertia + Vue

- A Vue component may have more than one root element. When a parent has to pass attributes to one of them, bind them explicitly with `v-bind="$attrs"` on that element or declare a prop.
- Every folder of `resources/js` is written in lowercase, with a hyphen between words (`components/featured-properties`); a component is a file in PascalCase (`PropertyCard.vue`), a helper of `lib` or a composable in camelCase (`chartColors.ts`, `useCarousel.ts`), and a type in PascalCase (`IndexPropertyInterface.ts`). An import names them with that same case, also inside a path built with a variable (``import(`../components/icons/${icon}.vue`)``): macOS finds a file under the wrong case, Linux (CI and production) does not. `tests/Architecture/FrontendFilesTest.php` fails when a name or an import breaks it.
- IMPORTANT: Activate `inertia-vue-development` when working with Inertia Vue client-side patterns.
@endscoped
