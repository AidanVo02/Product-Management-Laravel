# 04. Gop quan ly danh muc vao cung trang quan ly san pham

## Trang thai
Da co. Yeu cau nay duoc gop chung tren mot trang thay vi tach thanh 2 module rieng.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/ProductController.php`, `app/Http/Controllers/CategoryController.php`
- View: `resources/views/products/index.blade.php`

## Flow
1. Trang `products.index` load ca 2 khoi:
   - ben trai: form them/sua danh muc
   - ben phai: danh sach san pham + filter
2. `ProductController@index` truyen sang:
   - `$products`
   - `$categories`
   - `$categoryToEdit`
   - `$selectedCategory`
3. Form danh muc submit sang `CategoryController@store` hoac `CategoryController@update`.
4. Danh sach san pham van dung filter theo `category_id`.

## Muon thay doi thi sua khuc nao
- Doi bo cuc 2 cot: `resources/views/products/index.blade.php`
- Doi du lieu duoc gui sang view: `app/Http/Controllers/ProductController.php`
- Doi action form danh muc: `resources/views/products/index.blade.php`

## Cach sua theo tung truong hop

- Neu muon tach danh muc ra trang rieng:
  - tao `CategoryController` day du CRUD
  - tao route rieng cho `categories.index`, `categories.create`, `categories.edit`
  - tach phan form danh muc ra view rieng
- Neu muon doi vi tri form danh muc:
  - di chuyen block form trong `resources/views/products/index.blade.php`
  - neu bo cot trai, can chinh lai grid class `xl:grid-cols-[380px_minmax(0,1fr)]`
- Neu muon danh muc co san pham duoc chon san:
  - sua bien `$categoryToEdit` trong `ProductController@index`
  - sua `?category=` tren link edit trong list category

## Luu y
- Day la cach implement phu hop voi rubric "co the ket hop quan ly danh muc vao chung voi trang quan ly san pham".
- Neu muon tach rieng, can tao them route + view rieng cho category.
