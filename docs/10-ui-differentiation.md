# 10. Giao dien sau thiet ke co khac biet

## Trang thai
Da co mot giao dien dashboard rieng, nhung day khong phai mot module code don le.

## Code nam o dau
- Layout chinh: `resources/views/layouts/app.blade.php`
- Sidebar: `resources/views/layouts/sidebar.blade.php`
- Header: `resources/views/layouts/app-header.blade.php`
- Dashboard page: `resources/views/dashboard.blade.php`
- Thanh phan UI: `resources/views/components/*`
- CSS: `resources/css/app.css`

## Flow
1. Toan bo trang admin dung chung layout `layouts.app`.
2. Sidebar va header tao cam giac dashboard rieng.
3. Cac page use chung component card, alert, breadcrumb, table.
4. Mau sac, spacing, border, shadow va dark mode duoc render tu bo class TailAdmin.

## Muon thay doi thi sua khuc nao
- Doi bo cuc tong the: `resources/views/layouts/app.blade.php`
- Doi sidebar/menu: `resources/views/layouts/sidebar.blade.php`, `app/Helpers/MenuHelper.php`
- Doi style chung: `resources/css/app.css`
- Doi tung page rieng: `resources/views/products/*`, `resources/views/orders/*`, `resources/views/users/*`

## Cach sua theo tung truong hop

- Neu muon doi tone mau toan app:
  - sua variables/layer chung trong `resources/css/app.css`
  - sau do check lai cac component dang dung class Tailwind co dinh
- Neu muon giao dien san pham chu dong hon:
  - sua `resources/views/products/index.blade.php`
  - tang khoang cach, doi card, doi layout grid
- Neu muon sidebar it "starter kit" hon:
  - rut bot item trong `app/Helpers/MenuHelper.php`
  - bo cac item khong dung den trong `resources/views/layouts/sidebar.blade.php`
- Neu muon trang doc lap hon:
  - tach component tu layout chung thanh component rieng cho page do

## Luu y
- Neu muon giao dien "khac biet hon" theo huong so voi trang tham khao, can thay doi deep cac page dang dung layout chung, khong chi doi mau.
