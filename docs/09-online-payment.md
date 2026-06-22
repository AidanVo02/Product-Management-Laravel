# 09. Online Payment

## Status
Implemented.

## What was added
This project now has a complete demo payment flow that can be tested end to end:
- cart page
- add to cart from product catalog
- cart item update/remove/clear
- checkout form
- order creation
- payment page
- payment confirmation
- payment metadata stored in the order record

## Main files
- Cart controller: `app/Http/Controllers/CartController.php`
- Payment controller: `app/Http/Controllers/PaymentController.php`
- Orders controller: `app/Http/Controllers/OrderController.php`
- Cart view: `resources/views/cart/index.blade.php`
- Payment view: `resources/views/payments/show.blade.php`
- Product catalog entry point: `resources/views/products/index.blade.php`
- Routes: `routes/web.php`
- Order model: `app/Models/Order.php`
- Migration for payment fields: `database/migrations/2026_06_22_000001_add_payment_fields_to_orders_table.php`

## Data model decisions
I added these order columns so the payment flow can be tracked clearly:
- `payment_status`
- `payment_method`
- `transaction_id`
- `paid_at`

The default workflow is:
1. Customer adds products to cart.
2. Customer opens the cart page and fills out checkout details.
3. The app creates an order with `payment_status = pending`.
4. The app redirects to a payment page.
5. The user confirms the payment in the demo gateway.
6. The app marks the order as paid and stores `paid_at`.
7. The app moves the order status to `processing`.

## Why this approach
These were the practical choices I made for this project:

- Session cart instead of database cart.
  - Faster to implement.
  - No extra cart tables needed.
  - Easy to reset and demo during presentation.

- Mock payment confirmation instead of a third-party provider.
  - The repo does not include Stripe, VNPay, or MoMo yet.
  - This keeps the feature runnable without extra credentials or package install.
  - The flow still demonstrates a real checkout lifecycle: cart -> order -> payment -> paid order.

- Order is created before payment confirmation.
  - This matches a normal checkout lifecycle.
  - It also makes the payment page have a real order reference to show.

- Stock is reduced when the order is created.
  - This keeps inventory in sync with checkout.
  - It is simpler than maintaining a reservation timeout in a demo project.

- The payment page is separate from the cart page.
  - The cart page is for shopping and checkout input.
  - The payment page is for confirming the simulated online payment.

- A simple HTML page is used for the payment UI.
  - It is easy to demo.
  - It avoids depending on an external checkout widget.

## How the cart works
The cart is stored in the session as a product id => quantity map.
This means:
- the cart is per browser session
- no login-specific cart table is required
- cart state is lost if the session is cleared

## How the payment page works
The payment page shows:
- order number
- payment method
- transaction id
- customer information
- order line items
- total amount

A confirm button simulates a successful online payment and updates the order:
- `payment_status` becomes `paid`
- `paid_at` is filled
- `status` becomes `processing` when the order is still `pending`

## Route structure
Added routes under authenticated editor/admin access:
- `GET /cart`
- `POST /cart/items`
- `PUT /cart/items/{product}`
- `DELETE /cart/items/{product}`
- `DELETE /cart`
- `POST /cart/checkout`
- `GET /payments/{order}`
- `POST /payments/{order}/confirm`

## Test flow
Use this flow to demo the feature:
1. Open the catalog page.
2. Click `Add to cart` on any product.
3. Open `Cart` from the menu.
4. Adjust quantities if needed.
5. Fill in checkout details.
6. Choose a payment method.
7. Submit checkout.
8. Confirm payment on the payment page.
9. Check the updated order in the order detail page.

## Notes for reporting
If you present this in a report, the safest wording is:
- the project includes a working online payment demo flow
- the payment process is sandboxed for testing
- the architecture is ready to be swapped to a real gateway later

## Future upgrades
If you want a real gateway later, this structure can be extended with:
- Stripe Checkout
- VNPay redirect + IPN
- MoMo return URL / webhook
- queue jobs for payment or email notifications
- payment log tables for audit history