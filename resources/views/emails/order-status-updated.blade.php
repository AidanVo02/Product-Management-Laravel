<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Updated</title>
</head>
<body style="margin:0;padding:0;background:#f6f7fb;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <div style="max-width:640px;margin:0 auto;padding:32px 16px;">
        <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,.06);">
            <div style="background:linear-gradient(135deg,#f97316,#ef4444);color:#fff;padding:28px 32px;">
                <p style="margin:0 0 8px;font-size:12px;letter-spacing:.16em;text-transform:uppercase;opacity:.8;">Order update</p>
                <h1 style="margin:0;font-size:24px;line-height:1.3;">Your order status has changed</h1>
            </div>

            <div style="padding:32px;">
                <p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Hello {{ $order->customer_name }},</p>
                <p style="margin:0 0 24px;font-size:15px;line-height:1.7;">We wanted to let you know that your order has been updated in our system.</p>

                <table style="width:100%;border-collapse:collapse;margin:0 0 24px;">
                    <tr>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;width:40%;">Order number</td>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;font-weight:600;">{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;">Previous status</td>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;font-weight:600;text-transform:capitalize;">{{ $oldStatus }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;">New status</td>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;font-weight:700;color:#ea580c;text-transform:capitalize;">{{ $newStatus }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;color:#6b7280;">Order date</td>
                        <td style="padding:12px 0;border-bottom:1px solid #e5e7eb;font-weight:600;">{{ $order->ordered_at?->format('Y-m-d H:i') }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0;color:#6b7280;">Total amount</td>
                        <td style="padding:12px 0;font-weight:700;">${{ number_format((float) $order->total_amount, 2) }}</td>
                    </tr>
                </table>

                <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:16px 18px;margin-bottom:24px;">
                    <p style="margin:0;font-size:14px;line-height:1.7;color:#9a3412;">If you have any questions about this update, please reply to this email with your order number.</p>
                </div>

                <p style="margin:0;font-size:14px;line-height:1.7;color:#6b7280;">Thank you for shopping with us.</p>
            </div>
        </div>
    </div>
</body>
</html>
