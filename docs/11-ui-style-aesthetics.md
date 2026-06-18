# 11. Giao dien hai hoa mau sac, thuan tien, co tinh tham my

## Trang thai
Da co co so, nhung muc nay phu thuoc vao toan bo layout va component.

## Code nam o dau
- Layout va components: `resources/views/layouts/*`, `resources/views/components/*`
- Trang chinh: `resources/views/products/index.blade.php`, `resources/views/orders/index.blade.php`, `resources/views/users/index.blade.php`
- CSS chung: `resources/css/app.css`

## Flow
1. UI dung mau nen trang sang, border nhe, bo cong va shadow.
2. Table/list/form duoc chia khoa hoc theo tung khoi.
3. Alert, button, breadcrumb, pagination lam UI de su dung hon.
4. Dark mode va responsive da co trong layout/component.

## Muon thay doi thi sua khuc nao
- Doi tone mau chung: `resources/css/app.css`
- Doi nut/badge/card: `resources/views/components/ui/*`, `resources/views/components/common/*`
- Doi bo cuc cua tung trang: cac file trong `resources/views/products`, `resources/views/orders`, `resources/views/users`

## Cach sua theo tung truong hop

- Neu muon giao dien dep hon ngay trang san pham:
  - bo sung them hero block, card thong ke, table co icon
  - sua class trong `resources/views/products/index.blade.php`
- Neu muon form de dung hon:
  - gom label + input thanh form group ro rang
  - dung `resources/views/components/forms/input.blade.php` de dong bo style
- Neu muon giao dien co tinh "khac biet" hon:
  - thay doi cach dung spacing, border radius, shadow, mau nhan
  - khong nen chi doi 1-2 class mau, ma nen doi ca bo cuc
- Neu muon dark mode sang hon:
  - sua cac class `dark:*` trong layout/component

## Luu y
- Neu muon tang diem phan giao dien, nen sua nhieu hon o level component va layout, thay vi chi sua text hoac mau rieng le.
