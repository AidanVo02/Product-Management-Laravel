# 01. Trang quan ly danh muc san pham

## Trang thai
Da co. Chuc nang quan ly danh muc nam trong trang `products.index` va duoc giu trong role `editor`.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/CategoryController.php`
- Request validate: `app/Http/Requests/StoreCategoryRequest.php`
- Model: `app/Models/Category.php`
- View: `resources/views/products/index.blade.php`

## Flow
1. User co quyen `editor` hoac `admin` vao route `GET /products`.
2. `ProductController@index` load danh sach san pham va danh muc.
3. Ben trai giao dien co form them/sua danh muc.
4. Khi submit:
   - Them moi goi `CategoryController@store`
   - Sua goi `CategoryController@update`
   - Xoa goi `CategoryController@destroy`
5. `StoreCategoryRequest` kiem tra `name`, `description`, `is_active`, va `slug` unique.
6. `CategoryController` tu tao `slug` bang `Str::slug(name)`.

## Muon thay doi thi sua khuc nao
- Doi field validate: `app/Http/Requests/StoreCategoryRequest.php`
- Doi cach tao slug: `app/Http/Controllers/CategoryController.php`
- Doi giao dien form/danh sach: `resources/views/products/index.blade.php`
- Doi rule quyen truy cap: `routes/web.php` va `app/Http/Middleware/CheckRole.php`

## Cach sua theo tung truong hop

- Neu muon them field moi cho danh muc, vi du `icon`:
  - them cot trong migration va `Category::$fillable`
  - them rule validate trong `StoreCategoryRequest`
  - them gan gia tri trong `CategoryController@store` va `update`
  - them input trong `resources/views/products/index.blade.php`
- Neu muon doi cach tao `slug`:
  - sua dong `Str::slug($validated['name'])` trong `CategoryController`
  - neu muon slug khong tu dong doi theo ten, bo phan gan `slug` trong `update`
- Neu muon doi logic xoa danh muc:
  - sua dieu kien `if ($category->products()->exists())` trong `CategoryController@destroy`
  - neu muon van xoa duoc san pham, can them xu ly cap nhat san pham lien ket truoc khi xoa

## Luu y
- Xoa danh muc co san pham lien ket se bi chan trong `CategoryController@destroy`.
