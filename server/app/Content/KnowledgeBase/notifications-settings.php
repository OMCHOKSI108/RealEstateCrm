<?php

return ['slug' => 'notifications-settings', 'title' => __('Notification & Language Settings'), 'summary' => __('Configure notification preferences and manage translation files.'), 'tags' => ['notifications', 'language', 'localization', 'translation', 'i18n'], 'body' => '<h3>Notification Preferences</h3>
<p>Configure which events trigger notifications in <strong>Settings &gt; Notifications</strong>. Toggle notifications on/off for:</p>
<ul>
<li>New lead assignments</li>
<li>Deal stage changes</li>
<li>Task due date reminders</li>
<li>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client match alerts' : 'Buyer match alerts') . '</li>
<li>Sequence completions</li>
</ul>

<h3>Language & Localization</h3>
<p>RRRGroupCRM supports multiple languages. Manage translations in <strong>Settings &gt; Languages</strong>:</p>

<h4>Viewing Available Languages</h4>
<p>The language manager lists all installed language files with their completion percentage.</p>

<h4>Editing Translations</h4>
<p>Click any language to open the translation editor. You\'ll see all translatable strings with their current translations. Edit inline and save.</p>

<h4>Uploading Language Files</h4>
<p>Upload a complete language JSON file to add a new language or replace an existing one. The file format follows Laravel\'s JSON translation convention:</p>
<pre style="background: rgba(98,105,118,.08); padding: 0.75rem; border-radius: 4px; font-size: 0.85rem;"><code>{
    "Dashboard": "Tableau de bord",
    "Leads": "Prospects",
    "Settings": "Param&egrave;tres"
}</code></pre>

<h4>Setting the Default Language</h4>
<p>The system language is set in General Settings. Individual users can override it from their Profile page.</p>'];
