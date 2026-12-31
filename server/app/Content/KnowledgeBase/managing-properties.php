<?php

return ['slug' => 'managing-properties', 'title' => __('Managing Properties'), 'summary' => __(\App\Services\BusinessModeService::isRealEstate() ? 'Property records, listing details, and property management.' : 'Property records, field scout submissions, and property details.'), 'tags' => \App\Services\BusinessModeService::isRealEstate() ? [\App\Support\Constants::ENUM_PROPERTIES, 'listings', 'address', 'photos'] : [\App\Support\Constants::ENUM_PROPERTIES, 'field scout', 'address', 'photos'], 'body' => '<h3>Overview</h3>
<p>Properties in RRRGroupCRM represent physical real estate assets. ' . (\App\Services\BusinessModeService::isRealEstate() ? 'They are linked to leads and track listing details, pricing, and transaction history.' : 'They can be linked to leads (seller properties) or submitted independently by field scouts who find properties while driving for dollars.') . '</p>

<h3>Property Fields</h3>
<table>
<thead><tr><th>Field</th><th>Description</th></tr></thead>
<tbody>
<tr><td>Address</td><td>Full street address, city, state, zip</td></tr>
<tr><td>Property Type</td><td>Single Family, Multi-Family, Land, Commercial, Townhouse, Condo, Mobile Home</td></tr>
<tr><td>Bedrooms / Bathrooms</td><td>Number of beds and baths</td></tr>
<tr><td>Square Footage</td><td>Total living area</td></tr>
<tr><td>Year Built</td><td>Construction year</td></tr>
<tr><td>Lot Size</td><td>Lot area in acres or sqft</td></tr>
<tr><td>Condition</td><td>Excellent, Good, Fair, Poor, Distressed</td></tr>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'List Price / Estimated Value' : 'Estimated Value / ARV') . '</td><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Listing price and estimated market value' : 'Current value and after-repair value') . '</td></tr>
<tr><td>Notes</td><td>Additional observations</td></tr>
</tbody>
</table>

' . (\App\Services\BusinessModeService::isRealEstate() ? '' : '<h3>Field Scout Submissions</h3>
<p>Field Scouts have a simplified property submission form on their dashboard. They can:</p>
<ul>
<li>Enter the property address</li>
<li>Select property type and condition</li>
<li>Add notes about what they observed</li>
<li>Upload photos from their phone</li>
</ul>
<p>Submitted properties appear in the Properties list for admins and agents to review and potentially convert into leads.</p>

') . '<h3>AI Property Description</h3>
<p>If AI is enabled, you can click <strong>Generate Description</strong> on any property to create a professional property description based on its attributes. Useful for marketing materials and ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' notifications.</p>'];
