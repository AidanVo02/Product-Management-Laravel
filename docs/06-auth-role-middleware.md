# 06. Dang nhap su dung middleware va role

## Trang thai
Da co.

## Code nam o dau
- Route auth: `routes/auth.php`
- Route bao ve role: `routes/web.php`
- Middleware: `app/Http/Middleware/CheckRole.php`
- Middleware alias: `bootstrap/app.php`
- User model: `app/Models/User.php`

## Flow
1. User dang nhap bang route auth mac dinh cua Laravel.
2. Sau khi dang nhap, cac route trong `routes/web.php` duoc bao ve boi `auth`.
3. Cac route quan trong tiep tuc duoc bao ve boi middleware `role:editor,admin` hoac `role:admin`.
4. `CheckRole` kiem tra:
   - user phai ton tai
   - `is_active` phai true
   - `role` phai nam trong danh sach duoc phep

## Muon thay doi thi sua khuc nao
- Doi logic chan/moi quyen: `app/Http/Middleware/CheckRole.php`
- Doi vi tri gan middleware vao route: `routes/web.php`
- Doi alias middleware: `bootstrap/app.php`
- Doi role mac dinh trong user: `database/migrations/0001_01_01_000000_create_users_table.php` va `app/Http/Requests/UpdateUserRequest.php`

## Cach sua theo tung truong hop

- Neu muon them trang nao chi admin moi xem:
  - bo route vao group `Route::middleware(['role:admin'])`
  - neu can cho editor xem, doi thanh `role:editor,admin`
- Neu muon active/inactive khong chan truy cap nua:
  - bo dieu kien `if (! $user || ! $user->is_active)` trong `CheckRole`
  - hoac doi thanh warning thay vi abort 403
- Neu muon day nguoi dung ve dashboard khac nhau theo role:
  - sua logic sau login trong `LoginController`
  - hoac tao middleware moi de redirect theo role
- Neu muon cho 1 user co nhieu role:
  - phai thay doi schema `users.role` sang mo hinh khac, vi hien tai chi luu 1 chuoi role

## Luu y
- Dung gui role ngay trong form login; role hien tai duoc danh theo user sau khi da co tai khoan.
- Neu muon chuyen huong theo role sau login, can bo sung logic trong login controller hoac dashboard redirect.
