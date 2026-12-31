<?php

return ['name' => __('Letter of Intent'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_LOI, 'content' => '<div style="font-family: Georgia, serif; max-width: 800px; margin: 0 auto; padding: 40px;">
<div style="text-align: center; margin-bottom: 40px;">
<h1 style="font-size: 24px; margin-bottom: 5px;">{{company.name}}</h1>
<p style="color: #666; margin: 0;">{{company.email}} | {{company.phone}}</p>
</div>

<p style="text-align: right;">{{today_long}}</p>

<h2 style="text-align: center; margin: 30px 0;">LETTER OF INTENT</h2>

<p>Dear {{lead.full_name}},</p>

<p>This Letter of Intent ("LOI") outlines the proposed terms for the purchase of the property located at:</p>

<div style="background: #f8f9fa; padding: 15px; margin: 20px 0; border-left: 4px solid #2563eb;">
<strong>{{property.full_address}}</strong><br>
Property Type: {{property.property_type}} | Sq. Ft.: {{property.square_footage}} | Year Built: {{property.year_built}}
</div>

<table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
<tr style="border-bottom: 1px solid #ddd;">
<td style="padding: 10px;"><strong>Buyer:</strong></td>
<td style="padding: 10px;">{{company.name}}</td>
</tr>
<tr style="border-bottom: 1px solid #ddd;">
<td style="padding: 10px;"><strong>Seller:</strong></td>
<td style="padding: 10px;">{{lead.full_name}}</td>
</tr>
<tr style="border-bottom: 1px solid #ddd;">
<td style="padding: 10px;"><strong>Purchase Price:</strong></td>
<td style="padding: 10px;">{{deal.contract_price}}</td>
</tr>
<tr style="border-bottom: 1px solid #ddd;">
<td style="padding: 10px;"><strong>Earnest Money Deposit:</strong></td>
<td style="padding: 10px;">{{deal.earnest_money}}</td>
</tr>
<tr style="border-bottom: 1px solid #ddd;">
<td style="padding: 10px;"><strong>Estimated Closing Date:</strong></td>
<td style="padding: 10px;">{{deal.closing_date}}</td>
</tr>
</table>

<p>This LOI is non-binding and is intended to outline the general terms of the proposed transaction. A formal Purchase Agreement will follow upon mutual agreement.</p>

<p>This offer is valid for a period of five (5) business days from the date above.</p>

<div style="margin-top: 50px;">
<p>Sincerely,</p>
<br><br>
<p>_______________________________<br>{{company.name}}<br>{{company.email}}</p>
</div>

<div style="margin-top: 40px;">
<p><strong>Acknowledged and Agreed:</strong></p>
<br><br>
<p>_______________________________<br>{{lead.full_name}} (Seller)<br>Date: _______________</p>
</div>
</div>'];
