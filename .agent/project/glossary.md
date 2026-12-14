# Glossary

Use these terms in code, UI, and docs. The code name is what appears in tables, classes, and routes.

| English | Khmer | Code name | Meaning |
| --- | --- | --- | --- |
| Point of sale | ចំណុចលក់ | `pos` | The counter screen where sales happen |
| Product | ផលិតផល | `product` | An item the shop sells |
| Variant | ប្រភេទរង | `product_variant` | A sellable version of a product, such as size or color; holds SKU, barcode, price |
| Category | ប្រភេទ | `category` | Group of products |
| Branch | សាខា | `branch` | One physical shop location |
| Sale | ការលក់ | `sale` | A completed transaction |
| Sale item | ទំនិញក្នុងការលក់ | `sale_item` | One line in a sale |
| Cart | កន្ត្រក | `cart` | Items selected before payment; not stored as a sale |
| Payment | ការទូទាត់ | `payment` | Money received for a sale; one sale can have several |
| Change | ប្រាក់អាប់ | `change_amount` | Money returned to the customer |
| Exchange rate | អត្រាប្តូរប្រាក់ | `exchange_rate` | KHR per 1 USD, set per branch per day |
| Riel | រៀល | `KHR` | Cambodian currency, no decimals |
| Dollar | ដុល្លារ | `USD` | US dollar, 2 decimals |
| KHQR | KHQR | `khqr` | Cambodia's national QR payment standard (Bakong) |
| Discount | បញ្ចុះតម្លៃ | `discount` | Price reduction on a line or a whole sale |
| Tax (VAT) | អាករលើតម្លៃបន្ថែម | `tax` | Value added tax, 10% in Cambodia when applied |
| Receipt | វិក្កយបត្រ | `receipt` | Printed or digital proof of a sale |
| Refund | ការសងប្រាក់វិញ | `refund` | Money returned for items brought back |
| Void | លុបចោល | `void` | Cancel a sale before the shift closes |
| Shift | វេនការងារ | `shift` | A cashier's working session with an opening and closing cash count |
| Float | ប្រាក់តាំងដើម | `opening_float` | Cash in the drawer at shift start |
| Stock | ស្តុក | `stock` | Quantity on hand per variant per branch |
| Stock movement | ចលនាស្តុក | `stock_movement` | Every change to stock, with a reason |
| Purchase receiving | ការទទួលទំនិញ | `purchase_receipt` | Goods arriving from a supplier |
| Supplier | អ្នកផ្គត់ផ្គង់ | `supplier` | Company that sells goods to the shop |
| Stock adjustment | ការកែតម្រូវស្តុក | `stock_adjustment` | Manual correction after a count, damage, or loss |
| Dining area | តំបន់ | `dining_area` | A zone of the floor plan, such as indoor, terrace, or VIP room |
| Table | តុ | `dining_table` | A table guests sit at; free or occupied by one open order |
| Order | ការកុម្ម៉ង់ | `order` | Dishes requested by a table or a takeaway guest; stays open until paid |
| Order type | ប្រភេទការកុម្ម៉ង់ | `order_type` | `dine_in` or `takeaway` |
| Modifier | ជម្រើសបន្ថែម | `modifier` | A change to a dish, such as "no ice" or "extra egg", with an optional price |
| Kitchen station | ផ្នែកចម្អិន | `kitchen_station` | Where a dish is prepared, such as kitchen, grill, or bar |
| Kitchen ticket | សំបុត្រផ្ទះបាយ | `kitchen_ticket` | Items from one send, for one station, printed or shown on the kitchen display |
| Send to kitchen | បញ្ជូនទៅផ្ទះបាយ | `send` | Turn pending items into kitchen tickets |
| Bill | វិក្កយបត្រគិតលុយ | `bill` | The priced list of an order handed to the guest before payment |
| Service charge | ថ្លៃសេវា | `service_charge` | Percentage added to dine-in bills, set per branch |
| Waiter | អ្នករត់តុ | `waiter` | Staff who take orders at the table |
