# Vue 3 Frontend Standard

Use the storefront in this project as the default standard for any new customer-facing page.

## Core direction

- Build new pages in Vue 3 with Inertia pages and shared Vue components.
- Use the teal and amber palette from the reference UI, not the old Bootstrap storefront theme.
- Prefer glassy surfaces, large rounded corners, soft gradients, and clean spacing.
- Keep pages responsive by default with Tailwind utilities and shared `store-*` classes from [resources/css/app.css](D:/00_iti_course/laravel/demo/multiVendorApp/resources/css/app.css).

## Required building blocks

- Wrap storefront pages with [StoreLayout.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Layouts/StoreLayout.vue).
- Use [StoreButton.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Components/store/StoreButton.vue) for primary, secondary, and ghost actions.
- Use [StoreSection.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Components/store/StoreSection.vue) for page sections with consistent heading rhythm.
- Reuse [Header.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Components/store/Header.vue), [Footer.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Components/store/Footer.vue), and [ProductCard.vue](D:/00_iti_course/laravel/demo/multiVendorApp/resources/js/Components/store/ProductCard.vue) instead of creating new variants unless the page truly needs one.

## Design rules

- One strong primary CTA per section. Supporting actions should use secondary or ghost treatment.
- Use `store-surface`, `store-surface-strong`, or `store-glass` for cards and panels.
- Use `store-eyebrow`, `store-title`, and `store-copy` for headings and body text.
- Avoid mixing legacy `container`, `row`, `col-*`, `btn`, and similar Bootstrap storefront classes in new pages.
- Favor clear sections with breathing room over dense dashboards.

## Implementation note

The visual reference has now been translated into the Vue 3 structure inside `resources/js`. Future customer-facing pages should extend this system instead of reintroducing the older Bootstrap storefront markup.
