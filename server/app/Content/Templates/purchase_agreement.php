<?php

return ['name' => __('Purchase Agreement'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_PURCHASE_AGREEMENT, 'content' => '<div style="font-family: Georgia, serif; max-width: 800px; margin: 0 auto; padding: 40px;">
<div style="text-align: center; margin-bottom: 30px;">
<h1 style="font-size: 24px; margin-bottom: 5px;">REAL ESTATE PURCHASE AGREEMENT</h1>
<p style="color: #666;">{{today_long}}</p>
</div>

<p>This Real Estate Purchase Agreement ("Agreement") is entered into on <strong>{{today_long}}</strong>, by and between:</p>

<div style="display: flex; margin: 20px 0;">
<div style="flex: 1; padding: 15px; background: #f8f9fa; margin-right: 10px;">
<h3 style="margin-top: 0;">SELLER</h3>
<p>{{lead.full_name}}<br>
Phone: {{lead.phone}}<br>
Email: {{lead.email}}</p>
</div>
<div style="flex: 1; padding: 15px; background: #f8f9fa;">
<h3 style="margin-top: 0;">BUYER</h3>
<p>{{company.name}}<br>
Phone: {{company.phone}}<br>
Email: {{company.email}}</p>
</div>
</div>

<h3>1. PROPERTY</h3>
<p>The property that is the subject of this Agreement is located at:</p>
<p style="padding: 10px; background: #f8f9fa; border-left: 4px solid #2563eb;">
<strong>{{property.full_address}}</strong><br>
Type: {{property.property_type}} | Beds: {{property.bedrooms}} | Baths: {{property.bathrooms}} | Sq Ft: {{property.square_footage}} | Lot: {{property.lot_size}} | Year Built: {{property.year_built}}
</p>

<h3>2. PURCHASE PRICE</h3>
<p>The total purchase price shall be <strong>{{deal.contract_price}}</strong> (the "Purchase Price").</p>

<h3>3. EARNEST MONEY DEPOSIT</h3>
<p>Within three (3) business days of the execution of this Agreement, Buyer shall deposit <strong>{{deal.earnest_money}}</strong> as earnest money with the designated title company or escrow agent.</p>

<h3>4. CLOSING</h3>
<p>Closing shall take place on or before <strong>{{deal.closing_date}}</strong> at a mutually agreed-upon title company.</p>

<h3>5. INSPECTION PERIOD</h3>
<p>Buyer shall have a period of fifteen (15) days from the date of this Agreement to conduct inspections of the Property at Buyer\'s expense.</p>

<h3>6. TITLE AND SURVEY</h3>
<p>Seller shall provide Buyer with a commitment for title insurance within ten (10) days of the execution of this Agreement. Seller shall convey marketable title to the Property by general warranty deed.</p>

<h3>7. CONDITION OF PROPERTY</h3>
<p>The Property is being sold in its current "AS-IS" condition. Estimated property value: {{property.estimated_value}}.</p>

<h3>8. DEFAULT</h3>
<p>If Buyer defaults, Seller shall retain the earnest money deposit as liquidated damages. If Seller defaults, Buyer may pursue specific performance or seek a return of the earnest money deposit.</p>

<h3>9. ADDITIONAL TERMS</h3>
<p>{{deal.notes}}</p>

<h3>10. ENTIRE AGREEMENT</h3>
<p>This Agreement constitutes the entire agreement between the parties and supersedes all prior negotiations and agreements.</p>

<div style="margin-top: 50px; display: flex;">
<div style="flex: 1; margin-right: 20px;">
<p><strong>SELLER:</strong></p>
<br><br>
<p>_______________________________<br>{{lead.full_name}}<br>Date: _______________</p>
</div>
<div style="flex: 1;">
<p><strong>BUYER:</strong></p>
<br><br>
<p>_______________________________<br>{{company.name}}<br>Date: _______________</p>
</div>
</div>
</div>'];
