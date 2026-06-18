# 09. Thanh toan truc tuyen

## Trang thai
Chua co.

## Kiem tra code hien tai
Khong tim thay route, controller, package, hoac luong checkout/payment nao trong:
- `routes`
- `app/Http/Controllers`
- `composer.json`
- `package.json`

## Danh dau trong bao cao
Day la phan chua implement, nen khong the doc thanh "da co" duoc.

## Muon them tinh nang nay thi can lam gi
1. Chon cong thanh toan, vi du Stripe, PayPal, VNPay, MoMo.
2. Tao flow:
   - tao don hang tam
   - chuyen sang trang thanh toan
   - nhan webhook/return URL
   - cap nhat trang thai don hang
3. Tao route, controller va view rieng.
4. Luu transaction id, payment status, amount.

## Goi y vi tri de bat dau
- `routes/web.php`
- `app/Http/Controllers/OrderController.php` hoac controller moi
- `app/Models/Order.php`
- `database/migrations` de them cot thanh toan

## Neu muon implement nhanh hon

- Neu dung Stripe:
  - can route tao checkout session
  - can webhook de cap nhat don hang thanh cong
- Neu dung VNPay/MoMo:
  - can redirect sang trang nha cung cap
  - can return URL va IPN/webhook
- Trong moi truong hop, nen co them:
  - `payment_status`
  - `payment_method`
  - `transaction_id`
  - `paid_at`

## Ket luan
Phan nay hien chua co trong code, nen neu nop bao cao thi nen ghi "chua implement" thay vi mo ta nhu da lam xong.
