# Zones and Delivery Fees

Zones decide where you deliver, and delivery rates decide what the customer pays and what the courier earns. This chapter explains zones, sub-areas, delivery fees, surge fees, free delivery, service fees and store delivery.

## Purpose

You should be able to start in one district, grow area by area, and price delivery fairly by distance, without touching code.

## Zones

- A zone is drawn on a map in the admin panel.
- A zone is shown to customers only when you launch it. You can prepare a zone and open it later.
- **Sub-areas** inside a zone can add a fee (for example, a far compound) or pause delivery (for example, during roadworks).
- Some settings can be set per zone, such as the courier search radius and the offer time.
- The city name and the default map point are set in the admin settings, so one build serves any city.

## Delivery fee for the platform's couriers

Each zone has delivery rates per business type:

| Part of the rate | Meaning |
|---|---|
| Base fee | Paid on every order |
| Free km | Distance covered by the base fee |
| Fee per km | Added for each km after the free km |
| Minimum and maximum | The fee never goes below or above these |

The fee is: base fee plus the fee per km for every km after the free km, then kept between the minimum and the maximum.

When a zone has no active rate, a default rate is used (by default: 15 EGP base, 3 free km, 5 EGP per km, minimum 15 EGP and maximum 50 EGP).

The distance is measured by road with a routing service, not as a straight line.

## Surge fees

- Timed surge rules add a fee in busy hours, per zone.
- The courier can get a share of the surge fee when the distance pay formula is used.

## Free delivery

- Free delivery over an amount, per business type, paid by the platform.
- Free-delivery coupons, paid by the platform or the store.
- Optional rules for orders that stores deliver themselves.

## Service fee

A fixed service fee per order, per business type (by default 5 EGP for food and grocery, 3 EGP for pharmacy, nothing for parcels). It is platform income.

## Parcel pricing

Parcels are priced by a base fee, a price per km and a price per kg, times a speed factor (standard ×1, same day ×1.25, express ×1.5). Default limits are 30 kg and 200 cm per side.

## Stores that deliver themselves

- A store can deliver with its own couriers **(optional per store)**.
- With "store delivery areas" on, each store draws its own areas and fees, within limits you set (default: up to 15 km and up to 100 EGP). With it off, the store covers its zone within a maximum radius.
- The platform can take a commission on the store's delivery fee (default 10%).

## Delivery time estimate

The customer sees an estimated time made from the store's preparation time, the distance, an average city speed (default 20 km/h) and a handover time (default 5 minutes).

## Main workflow

1. Draw the first zone on the map.
2. Set the delivery rates for each business type in that zone.
3. Add sub-areas for far places or paused areas.
4. Add surge rules for busy hours if needed.
5. Launch the zone. Customers inside it now see the stores that deliver to them.

## Limits

- Distances and routes use free OpenStreetMap services by default. For heavy traffic, you can run your own routing and address servers, or add a Google Maps key.

## Status

| Part | Status |
|---|---|
| Zones, sub-areas, rates per zone and business type, surge, free delivery, service fees, parcel pricing, store delivery areas, time estimate | In the demo build |
