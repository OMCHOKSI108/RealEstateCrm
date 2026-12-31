<?php

return ['slug' => 'buyer-matching', 'title' => __(\App\Services\BusinessModeService::isRealEstate() ? 'Client Database & Deal Matching' : 'Buyer Database & Deal Matching'), 'summary' => __(\App\Services\BusinessModeService::isRealEstate() ? 'Manage clients, auto-match them to listings, and send notifications.' : 'Manage buyers, auto-match them to deals, and send notifications.'), 'tags' => \App\Services\BusinessModeService::isRealEstate() ? ['clients', 'matching', 'notifications', 'import'] : [\App\Support\Constants::ENUM_BUYERS, 'matching', 'disposition', 'notifications', 'import'], 'body' => '<h3>' . (\App\Services\BusinessModeService::isRealEstate() ? 'The Client Database' : 'The Buyer Database') . '</h3>
<p>Access <strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</strong> from the sidebar' . (\App\Services\BusinessModeService::isRealEstate() ? '.' : ' (available to admins and disposition agents).') . ' Each ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' record includes:</p>
<ul>
<li><strong>Contact Info</strong> &mdash; Name, company, phone, email</li>
<li><strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Preferences' : 'Buying Criteria') . '</strong> &mdash; Preferred property types, locations (cities/zip codes), price range (min/max), and any special requirements</li>
<li><strong>Status</strong> &mdash; Active, Inactive, VIP</li>
<li><strong>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Transaction History' : 'Purchase History') . '</strong> &mdash; Track of past ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transactions' : 'purchases') . '</li>
</ul>

<h3>Adding ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</h3>
<p>Click <strong>Add ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer') . '</strong> and fill in their details. The more specific the ' . (\App\Services\BusinessModeService::isRealEstate() ? 'preferences' : 'buying criteria') . ', the better the automatic matching will work.</p>

<h3>Importing ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</h3>
<p>Click <strong>Import</strong> on the ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . ' page to bulk-import from a CSV file. Map columns to ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' fields just like lead import.</p>

<h3>Automatic Matching</h3>
<p>' . (\App\Services\BusinessModeService::isRealEstate() ? 'When a listing is active, the system automatically matches it against your client database based on:' : 'When a deal reaches disposition stages, the system automatically matches it against your buyer database based on:') . '</p>
<ul>
<li><strong>Location</strong> &mdash; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client\'s' : 'Buyer\'s') . ' preferred cities/zip codes vs. property location</li>
<li><strong>Property Type</strong> &mdash; ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client\'s' : 'Buyer\'s') . ' preferred types vs. actual property type</li>
<li><strong>Price Range</strong> &mdash; Deal price falls within ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client\'s' : 'buyer\'s') . ' min/max budget</li>
</ul>
<p>Matched ' . (\App\Services\BusinessModeService::isRealEstate() ? 'clients' : \App\Support\Constants::ENUM_BUYERS) . ' appear in the deal detail panel sorted by match relevance.</p>

<h3>Notifying ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers') . '</h3>
<p>From the deal detail panel, click <strong>Notify</strong> next to any matched ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' to send them a ' . (\App\Services\BusinessModeService::isRealEstate() ? 'listing' : \App\Support\Constants::ENUM_DEAL) . ' notification. If AI is enabled, click <strong>AI Draft Message</strong> to generate a personalized outreach email tailored to that ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client\'s' : 'buyer\'s') . ' preferences.</p>

<h3>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer') . ' Export</h3>
<p>Export your entire ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' database as CSV using the <strong>Export</strong> button.</p>'];
