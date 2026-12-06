# Manufacturing

The manufacturing module turns raw materials into finished goods with bills of materials, work orders, simple material planning, by-products and scrap, and calculates the real cost of each unit produced.

## Purpose

A workshop or factory needs to know three things: what to make, what materials it needs, and what each unit really cost. ProERP answers all three from the same stock and purchasing data, so production cost lands in the accounts without extra work.

## Features

### Bills of materials

- One bill of materials (BOM) per finished item, or several versions with one default.
- Output quantity and unit (for example one BOM makes 100 bottles).
- Component lines: item, quantity, unit, expected scrap percent.
- **By-products** with a share of the cost (for example bran when milling flour).
- Overhead rate per BOM.
- **Consumption rule**: strict (must use exactly the BOM), warn (default), or free.
- Kit BOMs for simple assembly at sale time (kits belong to stock; see the stock chapter).

### Work centers and operations

- Work centers with cost per hour and capacity.
- Operations with sequence, minutes per unit and setup minutes.
- Off by default. Turn them on when you want labour cost per operation.

### Work orders

- Item, BOM, planned quantity, produced quantity.
- Source warehouse (raw materials) and destination warehouse (finished goods).
- Planned start date and the source document (for example a sales order).
- Batch number for the output, for batch-tracked items.
- Material issue: ProERP proposes the components from the BOM; the storekeeper confirms actual quantities.
- Partial production: produce part of the quantity and close later.
- Material availability check: the order is "ready" when all components are in stock, "waiting" when not.

### Scrap

- Scrap notes with a reason.
- **Normal scrap** goes into the work order cost.
- **Abnormal scrap** goes to an expense account, so it shows in the income statement.

### Simple material planning (MRP)

- Inputs: open sales orders, reorder rules, stock on hand, open purchase and work orders.
- Results: draft work orders and draft purchase requests.
- You review the drafts and confirm what you want.

### Production cost

- **Actual cost per unit** = (components + labour + overhead + normal scrap - by-product share) / good output.
- Posted on completion: raw materials out of stock, finished goods into stock at actual cost, differences to the right accounts.

## Main workflow

1. Define the BOM for each finished item.
2. A sales order or the planning run creates a work order.
3. ProERP checks material availability. Missing materials become purchase requests.
4. When materials are ready, start the work order and issue materials.
5. Record produced quantity, scrap and by-products.
6. Complete the work order. Finished goods enter stock at actual cost.
7. Review the cost report: planned against actual per work order.

## Documents and their states

| Document | States |
|---|---|
| Bill of materials | Draft, active (default or not), archived version |
| Work order | Confirmed, ready or waiting, in progress, done |
| Scrap note | Posted |
| Planning run | Draft results, confirmed |

## Key reports

| Report | Use |
|---|---|
| Work order cost: planned against actual | Find waste and price changes |
| Material consumption against BOM | Control |
| Scrap by reason and item | Reduce loss |
| Production by item and period | Output |
| Work in progress value | Month-end |

## Settings

- Consumption rule per BOM.
- Overhead rates.
- Work centers and operations (on or off).
- Warehouses for raw materials, work in progress, finished goods and scrap.
- Accounts for work in progress, overhead and abnormal scrap.

## Limits

- No finite capacity scheduling in the first release.
- Routings with capacity planning come in a later release.
- No product lifecycle (PLM) module, and no quality module in the first release.
- The Manufacturing business template comes in a later release; the module itself is in the first release and can be turned on with any template.

## Status

| Part | Status |
|---|---|
| BOMs, work orders, material issue, by-products, scrap, simple MRP, actual costing | First release (v1) |
| Routings and capacity scheduling, quality module, Manufacturing template | Later release |
