# TODO - Brand Logo Upload Changes

## Task:
- In module brand in modal on upload logo: convert to base64 for frontend
- When click create brand: process upload logo to public/logo (not in storage)
- If no have this folder, create it

## Plan:

- [ ] 1. Update Frontend (Brands.vue):
  - [ ] Add base64 conversion method for logo preview
  - [ ] Update UI of upload logo section in modal

- [ ] 2. Update Backend (BrandController.php):
  - [ ] Modify store method to save to public/logo folder
  - [ ] Modify update method to save to public/logo folder
  - [ ] Create folder if not exists

- [ ] 3. Test the changes
