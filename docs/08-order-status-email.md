# 08. Gui mail cho khach hang khi cap nhat trang thai don hang

## Trang thai
Chua co luong hoan chinh.

## Code lien quan hien co
- Mail config: `config/mail.php`
- Auth email co san tu Laravel: `routes/auth.php`
- Controller cap nhat trang thai: `app/Http/Controllers/OrderController.php`
- Request: `app/Http/Requests/UpdateOrderStatusRequest.php`

## Phan da co
He thong da co cau hinh mail va co cac email flow mac dinh cua Laravel:
- xac minh email
- quen mat khau

## Phan con thieu
Chua thay:
- `Mailable` rieng cho don hang
- `Notification` gui mail khi order status thay doi
- hook sau khi `updateStatus()` chay thanh cong

## Neu muon implement thi sua o dau

- Tao file moi, vi du:
  - `app/Notifications/OrderStatusUpdated.php`
  - hoac `app/Mail/OrderStatusUpdatedMail.php`
- Sau do goi o `app/Http/Controllers/OrderController.php`:
  - ngay sau `$order->update($request->validated())`
  - gui mail toi `$order->customer_email`
- Neu muon email co noi dung dep hon:
  - tao view email rieng trong `resources/views/emails/...`
  - truyen `order`, `oldStatus`, `newStatus`
- Neu muon gui khong lam cham response:
  - dua sang queue/job thay vi gui truc tiep

## Muon lam dung yeu cau thi can them gi
1. Tao `Mailable` hoac `Notification`.
2. Goi gui mail trong `OrderController@updateStatus`.
3. Truyen du lieu don hang, trang thai cu, trang thai moi vao mail.
4. Cai dat `MAIL_*` trong `.env`.

## Ghi ro cho bao cao
Day la mot trong cac yeu cau ma project hien tai moi o muc "co san mail config", chua co tinh nang gui mail khi doi trang thai don hang.
