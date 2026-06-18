# 02. Quan ly danh sach nguoi dung

## Trang thai
Da co. Chuc nang nay chi mo cho role `admin`.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/UserController.php`
- Request validate: `app/Http/Requests/UpdateUserRequest.php`
- Model: `app/Models/User.php`
- View: `resources/views/users/index.blade.php`
- View chi tiet/sua: `resources/views/users/show.blade.php`, `resources/views/users/edit.blade.php`

## Flow
1. Admin vao route `GET /users`.
2. `UserController@index` lay danh sach user theo phan trang.
3. Trang list hien thi ten, email, role, status, ngay tao/cap nhat.
4. Admin co the:
   - Xem chi tiet user bang `show`
   - Sua thong tin bang `edit`
   - Luu thay doi bang `update`
5. `UpdateUserRequest` kiem tra `name`, `email`, `role`, `is_active`.

## Muon thay doi thi sua khuc nao
- Doi field duoc cap nhat: `app/Http/Requests/UpdateUserRequest.php`
- Doi layout danh sach: `resources/views/users/index.blade.php`
- Doi form sua: `resources/views/users/edit.blade.php`
- Doi quyen admin: `routes/web.php`

## Luu y
- `role` hien tai gioi han trong 3 gia tri: `admin`, `editor`, `user`.
- `is_active = false` se bi middleware chan khi vao cac route bao ve.

