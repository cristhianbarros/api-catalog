@php
    /** @var \App\Models\Order $order */
    $items = $order->items ?? collect();
    $currency = $order->currency ?? 'USD';
    $fmtTotal = number_format($order->total_cents / 100, 2);
@endphp
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order {{ $order->number }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* Estilos simples inline-friendly para email */
    body { font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Arial, sans-serif; color:#111; }
    .container { max-width: 640px; margin: 0 auto; padding: 24px; }
    .card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
    h1 { font-size: 20px; margin: 0 0 12px; }
    p { margin: 0 0 8px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { text-align: left; padding: 8px; border-bottom: 1px solid #f1f5f9; }
    tfoot td { font-weight: bold; }
    .muted { color: #64748b; font-size: 12px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Thanks for your order!</h1>
      <p>Order number: <strong>{{ $order->number }}</strong></p>
      <p class="muted">We’ll send you updates as soon as it ships.</p>

      <table role="presentation" aria-label="Order items">
        <thead>
          <tr>
            <th>Product</th>
            <th style="text-align:right;">Qty</th>
            <th style="text-align:right;">Unit</th>
            <th style="text-align:right;">Subtotal</th>
          </tr>
        </thead>
        <tbody>
        @foreach($items as $i)
          @php
            $unit = number_format($i->unit_price_cents / 100, 2);
            $sub  = number_format(($i->unit_price_cents * $i->qty) / 100, 2);
          @endphp
          <tr>
            <td>#{{ $i->product_id }}</td>
            <td style="text-align:right;">{{ $i->qty }}</td>
            <td style="text-align:right;">{{ $currency }} {{ $unit }}</td>
            <td style="text-align:right;">{{ $currency }} {{ $sub }}</td>
          </tr>
        @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" style="text-align:right;">Total</td>
            <td style="text-align:right;">{{ $currency }} {{ $fmtTotal }}</td>
          </tr>
        </tfoot>
      </table>

      <p class="muted">If you have questions, just reply to this email.</p>
    </div>
  </div>
</body>
</html>
