# TODO

## Public website: browse by category/brand + discounted products

- [ ] Backend: extend `GET /api/products` with `brand_id` filter and `discounted` filter.
- [ ] Frontend: add new public pages
  - [ ] `resources/js/pages/PublicCategory.vue`
  - [ ] `resources/js/pages/PublicBrand.vue`
  - [ ] `resources/js/pages/PublicDiscountedProducts.vue`
- [ ] Frontend: register routes in `resources/js/router/index.js`.
- [ ] Frontend: update `resources/js/pages/PublicProducts.vue`
  - [ ] apply `brand_id` query to API
  - [ ] show discount UI (strike original_price, show discount % badge)
- [ ] (Optional) update navigation to link to new pages.
- [ ] Test: open pages and verify filters work.

