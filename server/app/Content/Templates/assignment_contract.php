<?php

return ['name' => __('Assignment of Contract'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_ASSIGNMENT_CONTRACT, 'content' => '<div style="font-family: Georgia, serif; max-width: 800px; margin: 0 auto; padding: 40px;">
<div style="text-align: center; margin-bottom: 30px;">
<h1 style="font-size: 24px; margin-bottom: 5px;">ASSIGNMENT OF REAL ESTATE PURCHASE CONTRACT</h1>
<p style="color: #666;">{{today_long}}</p>
</div>

<p>This Assignment of Contract ("Assignment") is entered into on <strong>{{today_long}}</strong>, by and between:</p>

<div style="display: flex; margin: 20px 0;">
<div style="flex: 1; padding: 15px; background: #f8f9fa; margin-right: 10px;">
<h3 style="margin-top: 0;">ASSIGNOR</h3>
<p>{{company.name}}<br>
Phone: {{company.phone}}<br>
Email: {{company.email}}</p>
</div>
<div style="flex: 1; padding: 15px; background: #f8f9fa;">
<h3 style="margin-top: 0;">ASSIGNEE (End Buyer)</h3>
<p>{{buyer.first_name}} {{buyer.last_name}}<br>
Company: {{buyer.company}}<br>
Phone: {{buyer.phone}}<br>
Email: {{buyer.email}}</p>
</div>
</div>

<h3>1. ORIGINAL CONTRACT</h3>
<p>Assignor holds a Purchase Agreement dated <strong>{{deal.contract_date}}</strong> ("Original Contract") for the property located at:</p>
<p style="padding: 10px; background: #f8f9fa; border-left: 4px solid #2563eb;">
<strong>{{property.full_address}}</strong><br>
Type: {{property.property_type}} | Sq Ft: {{property.square_footage}} | Year Built: {{property.year_built}}
</p>

<p>Between <strong>{{lead.full_name}}</strong> (Seller) and <strong>{{company.name}}</strong> (Buyer/Assignor) at a purchase price of <strong>{{deal.contract_price}}</strong>.</p>

<h3>2. ASSIGNMENT</h3>
<p>Assignor hereby assigns, transfers, and conveys to Assignee all of Assignor\'s right, title, and interest in and to the Original Contract, subject to the terms and conditions set forth herein.</p>

<h3>3. ASSIGNMENT FEE</h3>
<p>Assignee shall pay Assignor an assignment fee of <strong>{{deal.assignment_fee}}</strong> (the "Assignment Fee"), payable at or before closing.</p>

<h3>4. CLOSING DATE</h3>
<p>Closing shall occur on or before <strong>{{deal.closing_date}}</strong>, in accordance with the Original Contract.</p>

<h3>5. EARNEST MONEY</h3>
<p>The earnest money deposit of <strong>{{deal.earnest_money}}</strong> under the Original Contract shall remain on deposit and shall be credited toward the purchase price at closing.</p>

<h3>6. ASSIGNEE OBLIGATIONS</h3>
<p>Assignee agrees to assume all obligations and responsibilities of Assignor under the Original Contract, including but not limited to the obligation to close and to comply with all terms and conditions therein.</p>

<h3>7. INDEMNIFICATION</h3>
<p>Assignee shall indemnify and hold Assignor harmless from any and all claims, damages, or expenses arising from the Assignee\'s failure to perform under the Original Contract after the date of this Assignment.</p>

<h3>8. ADDITIONAL TERMS</h3>
<p>{{deal.notes}}</p>

<div style="margin-top: 50px; display: flex;">
<div style="flex: 1; margin-right: 20px;">
<p><strong>ASSIGNOR:</strong></p>
<br><br>
<p>_______________________________<br>{{company.name}}<br>Date: _______________</p>
</div>
<div style="flex: 1;">
<p><strong>ASSIGNEE:</strong></p>
<br><br>
<p>_______________________________<br>{{buyer.first_name}} {{buyer.last_name}}<br>Company: {{buyer.company}}<br>Date: _______________</p>
</div>
</div>
</div>'];
