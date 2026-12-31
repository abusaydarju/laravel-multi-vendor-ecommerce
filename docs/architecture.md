# Architecture — Order Split, Commission and Payout

## Order flow

1. A guest or customer checks out with cash on delivery. Delivery charge
   depends on zone: Dhaka ৳80, outside Dhaka ৳120 (`config/shop.php`).
2. `CheckoutService` runs inside a database transaction, locks product rows,
   validates stock, and creates one `orders` record.
3. Cart items are grouped by vendor. Each group becomes a `sub_orders`
   record with its own subtotal, commission rate, commission amount and
   vendor earning. `order_items` rows link back to both the order and the
   sub-order, and product stock is decremented.
4. A `Purchase` tracking event is pushed to the data layer.

## Commission

- Default rate is 5% (`SHOP_COMMISSION_RATE`), stored per vendor so admin
  can set a different rate for any shop.
- Commission is calculated per sub-order:
  `commission = round(subtotal × rate / 100)`, amounts are integer BDT.
- The rate used is copied onto the sub-order, so later rate changes never
  rewrite history.

## Vendor balance and payout

- Balance becomes available only after the parent order is **delivered**:
  `available = Σ vendor_earning (delivered) − Σ payout requests (pending/approved/paid)`.
- Vendors request payout by bKash or bank (minimum ৳100); admin approves,
  marks paid, or rejects. Over-balance requests are rejected.

## Roles and approvals

- `customer`, `vendor`, `admin` roles enforced by middleware.
- New vendors start `pending`; their products stay hidden until both the
  vendor and the product are approved by admin.
- Catalog visibility is a single query scope (`Product::visible()`):
  approved product + active + approved vendor.

## Tracking hooks

`TrackingService` pushes ViewContent, AddToCart, InitiateCheckout and
Purchase events to `window.dataLayer`. Meta Pixel / GTM / GA4 IDs come from
`.env` (placeholders in `.env.example`); the same payloads can feed
server-side Conversions API in production with event deduplication.
