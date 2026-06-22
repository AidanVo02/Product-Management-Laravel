# 08. Gui mail cho khach hang khi cap nhat trang thai don hang

## Trang thai
Da co.

## Tong quan
Khi editor cap nhat trang thai don hang trong trang chi tiet don hang, he thong se gui email thong bao toi `customer_email` cua don hang do. Email bao gom:
- so don hang
- trang thai cu
- trang thai moi
- ngay dat hang
- tong tien

## Code lien quan
- Controller xu ly cap nhat trang thai: `app/Http/Controllers/OrderController.php`
- Mailable: `app/Mail/OrderStatusUpdatedMail.php`
- Email view: `resources/views/emails/order-status-updated.blade.php`
- Trang chi tiet don hang: `resources/views/orders/show.blade.php`
- Request validate trang thai: `app/Http/Requests/UpdateOrderStatusRequest.php`
- Cau hinh mail: `config/mail.php`

## Cach luong hoat dong
1. Editor mo trang chi tiet don hang.
2. Chon trang thai moi va bam luu.
3. `OrderController@updateStatus()` lay trang thai cu va trang thai moi.
4. Neu trang thai thay doi that su, he thong update don hang.
5. Sau khi update, he thong gui mail toi dia chi `customer_email` cua don hang.
6. Mail duoc render tu view rieng de noi dung ro rang va de chiem diem de doc bao cao.

## Decisions da chon
Day la phan minh lam them ngoai yeu cau co ban, nhung co y de lam code on dinh va de bao cao hon:

- Chi gui mail khi trang thai thay doi that su.
  - Neu editor bam save nhung khong doi status, he thong khong gui mail de tranh spam.
- Dung `Mailable` thay vi `Notification`.
  - `Mailable` phu hop hon voi mot email thong bao don le va de kiem soat layout noi dung.
- Dung view HTML rieng thay vi markdown email.
  - De to mau, nhan manh trang thai don hang va canh bao co the dep hon trong demo.
- Khong dua vao queue trong ban nay.
  - Ly do: project co yeu cau co ban, gui truc tiep de de test va de demo hon.
- Chi check `customer_email` truoc khi gui.
  - Tranh loi neu du lieu don hang thieu email khach hang.

## Du lieu email
Email hien tai truyen cac bien sau vao view:
- `$order`
- `$oldStatus`
- `$newStatus`

## Format noi dung mail
Noi dung mail duoc set de:
- co tieu de ro rang
- co bang thong tin don hang
- co status cu va status moi de khach hang doi chieu nhanh
- co so tien tong de khach hang nhan biet don hang nao

## Luu y ve cau hinh
- Hien tai project dang co mailer mac dinh la `log` trong `config/mail.php`, nen trong moi truong dev email co the se duoc log ra file thay vi gui ngoai that.
- Muon gui email that, can cai `.env` voi cac bien nhu:
  - `MAIL_MAILER=smtp`
  - `MAIL_HOST=...`
  - `MAIL_PORT=...`
  - `MAIL_USERNAME=...`
  - `MAIL_PASSWORD=...`
  - `MAIL_FROM_ADDRESS=...`
  - `MAIL_FROM_NAME=...`

## Neu can demo nhanh
Ban co the:
1. Mo 1 don hang co `customer_email` hop le.
2. Doi status sang gia tri khac.
3. Kiem tra mail log hoac inbox tuy theo cau hinh mail.

## Pham vi da lam
Phan nay da du de bao cao la co chuc nang gui mail khi cap nhat trang thai don hang.
Neu muon nang cap them co the bo sung queue, template phan loai theo status, hoac notification log trong database.
