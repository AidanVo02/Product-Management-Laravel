# 03. Trang quan ly san pham

## Trang thai
Da co. CRUD san pham da duoc xay dung trong nhom route `editor,admin`.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/ProductController.php`
- Request validate: `app/Http/Requests/StoreProductRequest.php`
- Model: `app/Models/Product.php`
- Model lien quan: `app/Models/Category.php`
- View: `resources/views/products/create.blade.php`, `resources/views/products/edit.blade.php`, `resources/views/products/_form.blade.php`, `resources/views/products/index.blade.php`

## Flow
1. Editor/admin vao `GET /products` de xem danh sach.
2. `ProductController@index` load san pham kem category.
3. `create` va `edit` dung chung form partial `_form`.
4. Khi submit:
   - `store` tao san pham moi
   - `update` cap nhat san pham
   - `destroy` xoa san pham
5. `StoreProductRequest` validate:
   - category ton tai
   - sku unique
   - price, stock hop le
   - image la file anh
6. `ProductController` tu tao `slug` va luu anh vao storage.

## Muon thay doi thi sua khuc nao
- Doi logic validate: `app/Http/Requests/StoreProductRequest.php`
- Doi cach xu ly anh/slug: `app/Http/Controllers/ProductController.php`
- Doi layout form: `resources/views/products/_form.blade.php`
- Doi list/table va filter: `resources/views/products/index.blade.php`

## Cach sua theo tung truong hop

- Neu muon them truong mo ta ngan cho san pham:
  - them cot database va fillable trong `app/Models/Product.php`
  - them rule trong `StoreProductRequest`
  - them input vao `_form.blade.php`
  - bo sung value vao `store()` va `update()` trong `ProductController`
- Neu muon doi cach up anh:
  - sua dieu kien `hasFile('image')` trong `ProductController`
  - doi thu muc luu trong `store('products', 'public')`
  - neu muon xoa anh cu khi cap nhat, can them doan xoa file cu truoc khi gan anh moi
- Neu muon loc san pham theo category:
  - dieu chinh query trong `ProductController@index`
  - giao dien dropdown loc nam trong `resources/views/products/index.blade.php`
- Neu muon doi ma SKU:
  - sua rule `sku` unique trong `StoreProductRequest`
  - neu muon SKU sinh tu dong, chuyen phan tao SKU sang controller thay vi nhap tay

## Luu y
- Neu khong upload anh, project dung anh mac dinh `images/logo/logo-icon.svg`.
- `Product::imageUrl()` quyet dinh cach render anh tren UI.
