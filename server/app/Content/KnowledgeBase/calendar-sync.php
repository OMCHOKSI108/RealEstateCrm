<?php

return ['slug' => 'calendar-sync', 'title' => __('Calendar Sync with Google & Outlook'), 'summary' => __('Export your CRM calendar to Google Calendar, Outlook, or Apple Calendar.'), 'tags' => ['calendar', 'sync', 'Google', 'Outlook', 'iCal', 'Apple'], 'body' => '<h3>Overview</h3>
<p>Sync your RRRGroupCRM tasks and activities with external calendar apps using the standard iCal feed format.</p>

<h3>Generating Your Feed URL</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Calendar</strong> and click the <strong>Sync</strong> button</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Click <strong>Generate Feed URL</strong> to create your private iCal feed</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Copy the feed URL (it contains a unique token &mdash; don\'t share it)</div></div>

<h3>Google Calendar</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Open Google Calendar</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Click the <strong>+</strong> next to "Other calendars" on the left sidebar</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Select <strong>From URL</strong></div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Paste your feed URL and click <strong>Add calendar</strong></div></div>

<h3>Microsoft Outlook</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Open Outlook Calendar</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Click <strong>Add calendar</strong> &rarr; <strong>Subscribe from web</strong></div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Paste your feed URL and click <strong>Import</strong></div></div>

<h3>Apple Calendar (macOS/iOS)</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Open Calendar app</div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">File &rarr; <strong>New Calendar Subscription</strong></div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Paste your feed URL and configure refresh interval</div></div>

<h3>Importing External Calendars</h3>
<p>You can also import events from an external calendar into RRRGroupCRM. On the Sync settings page, enter an external iCal URL and click <strong>Import</strong>. Each event is created as a task in your CRM.</p>

<h3>Disconnecting</h3>
<p>Click <strong>Disconnect</strong> on the Sync settings page to revoke your feed URL. External calendar apps will no longer receive updates. You can generate a new URL at any time.</p>

<div class="kb-callout">
<strong>Note:</strong> External calendar apps typically refresh subscribed feeds every 12-24 hours. Changes may not appear immediately.
</div>'];
