# 05. Quan ly don hang

## Trang thai
Da co nhieu phan chinh, nhung chua co mail sau cap nhat trang thai.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/OrderController.php`
- Request validate: `app/Http/Requests/UpdateOrderStatusRequest.php`
- Model: `app/Models/Order.php`, `app/Models/OrderItem.php`
- View list: `resources/views/orders/index.blade.php`
- View detail: `resources/views/orders/show.blade.php`

## Flow
1. Editor/admin vao `GET /orders`.
2. `OrderController@index`:
   - loc theo `customer_phone`
   - loc theo `from_date`
   - loc theo `to_date`
   - loc theo `status`
   - sap xep theo trang thai va ngay moi nhat
3. Click `View detail` vao `GET /orders/{order}`.
4. `OrderController@show` load `items.product`.
5. O trang detail, admin/editors co the doi `status` bang form `PUT /orders/{order}/status`.
6. `UpdateOrderStatusRequest` chi cho phep status nam trong `Order::STATUSES`.

## Muon thay doi thi sua khuc nao
- Doi cach loc/sap xep don: `app/Http/Controllers/OrderController.php`
- Doi danh sach trang thai hop le: `app/Models/Order.php`
- Doi form cap nhat trang thai: `resources/views/orders/show.blade.php`
- Doi rule hop le status: `app/Http/Requests/UpdateOrderStatusRequest.php`

## Cach sua theo tung truong hop

- Neu muon them trang thai moi, vi du `returned`:
  - them vao `Order::STATUSES`
  - them nhan hien thi neu muon mau khac trong `orders/index.blade.php` va `orders/show.blade.php`
  - cap nhat nhung noi dang mapping status sang thu tu sap xep trong `OrderController@index`
- Neu muon doi logic sap xep:
  - sua khoi `orderByRaw(...)` trong `OrderController@index`
  - `pending` dang duoc dua len dau neu qua 2 ngay, neu khong con can thi bo rule nay
- Neu muon tim kiem theo email thay vi phone:
  - doi phan `customer_phone` sang `customer_email` trong query filter
  - sua input form tim kiem trong `resources/views/orders/index.blade.php`
- Neu muon hien them thong tin don hang:
  - them cot trong `resources/views/orders/show.blade.php`
  - dam bao model `Order` co fillable/cast neu la du lieu moi

## Luu y
- Thong tin khach hang hien ngay trong trang detail: ten, email, phone, dia chi giao hang.
- Phan sap xep hien tai duoc viet trong query `orderByRaw(...)` va `orderByDesc(...)`.
