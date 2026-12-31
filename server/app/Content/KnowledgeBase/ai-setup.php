<?php

return ['slug' => 'ai-setup', 'title' => __('AI Assistant Setup'), 'summary' => __('Connect OpenAI, Claude, Gemini, or Ollama to unlock smart CRM features.'), 'tags' => ['AI', 'OpenAI', 'Claude', 'Gemini', 'Ollama', 'machine learning'], 'body' => '<h3>Supported Providers</h3>
<table>
<thead><tr><th>Provider</th><th>API Key Required</th><th>Notes</th></tr></thead>
<tbody>
<tr><td><strong>OpenAI</strong></td><td>Yes</td><td>GPT-4o, GPT-4, GPT-3.5-Turbo</td></tr>
<tr><td><strong>Anthropic Claude</strong></td><td>Yes</td><td>Claude Sonnet 4, Claude Haiku, etc.</td></tr>
<tr><td><strong>Google Gemini</strong></td><td>Yes</td><td>Gemini Pro, Gemini Flash</td></tr>
<tr><td><strong>Ollama</strong></td><td>No</td><td>Self-hosted local models (Llama, Mistral, etc.)</td></tr>
<tr><td><strong>Custom OpenAI-Compatible</strong></td><td>Varies</td><td>Any server with an OpenAI-compatible API (LM Studio, vLLM, etc.)</td></tr>
</tbody>
</table>

<h3>Setup Steps</h3>
<div class="kb-step"><span class="kb-step-num">1</span><div class="kb-step-content">Go to <strong>Settings &gt; AI</strong></div></div>
<div class="kb-step"><span class="kb-step-num">2</span><div class="kb-step-content">Select your <strong>provider</strong> from the dropdown</div></div>
<div class="kb-step"><span class="kb-step-num">3</span><div class="kb-step-content">Enter your <strong>API key</strong> (not needed for Ollama)</div></div>
<div class="kb-step"><span class="kb-step-num">4</span><div class="kb-step-content">Optionally enter a <strong>custom endpoint URL</strong> (for Ollama or custom servers)</div></div>
<div class="kb-step"><span class="kb-step-num">5</span><div class="kb-step-content">Choose a <strong>model</strong> or click <strong>List Models</strong> to see available models from your provider</div></div>
<div class="kb-step"><span class="kb-step-num">6</span><div class="kb-step-content">Click <strong>Test Connection</strong> to verify everything works</div></div>
<div class="kb-step"><span class="kb-step-num">7</span><div class="kb-step-content">Click <strong>Save</strong> then toggle <strong>Enable AI</strong></div></div>

<h3>AI Features Reference</h3>
<table>
<thead><tr><th>Feature</th><th>Location</th><th>Description</th></tr></thead>
<tbody>
<tr><td>Draft Follow-Up</td><td>Lead detail</td><td>Generate personalized SMS, email, or voicemail scripts</td></tr>
<tr><td>Summarize Notes</td><td>Lead detail</td><td>AI summary of all activities and notes</td></tr>
<tr><td>AI Lead Scoring</td><td>Lead detail</td><td>Motivation scoring with reasoning</td></tr>
<tr><td>Objection Responses</td><td>Lead detail</td><td>Suggested responses to ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : 'seller') . ' objections</td></tr>
<tr><td>Suggest Tasks</td><td>Lead detail</td><td>AI-recommended next actions</td></tr>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Analyze Transaction' : 'Analyze Deal') . '</td><td>Pipeline ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction' : \App\Support\Constants::ENUM_DEAL) . ' panel</td><td>Risk assessment, opportunity scoring, recommendations</td></tr>
<tr><td>' . (\App\Services\BusinessModeService::isRealEstate() ? 'Stage Advice' : 'Deal Stage Advice') . '</td><td>Pipeline ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction' : \App\Support\Constants::ENUM_DEAL) . ' panel</td><td>Guidance for the current ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction' : \App\Support\Constants::ENUM_DEAL) . ' stage</td></tr>
<tr><td>Draft ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer') . ' Message</td><td>Pipeline ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction' : \App\Support\Constants::ENUM_DEAL) . ' panel</td><td>Personalized ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' outreach emails</td></tr>
<tr><td>Explain ' . (\App\Services\BusinessModeService::isRealEstate() ? 'Client' : 'Buyer') . ' Match</td><td>Pipeline ' . (\App\Services\BusinessModeService::isRealEstate() ? 'transaction' : \App\Support\Constants::ENUM_DEAL) . ' panel</td><td>Why a specific ' . (\App\Services\BusinessModeService::isRealEstate() ? 'client' : \App\Support\Constants::ENUM_BUYER) . ' is a good match</td></tr>
<tr><td>Offer Strategy</td><td>Lead/' . (\App\Services\BusinessModeService::isRealEstate() ? 'Transaction' : 'Deal') . '</td><td>AI-generated offer strategy and pricing</td></tr>
<tr><td>Property Description</td><td>Property detail</td><td>Professional property marketing copy</td></tr>
<tr><td>CSV Mapping</td><td>List import</td><td>Auto-detect column mappings for imports</td></tr>
<tr><td>Generate Sequence</td><td>Sequence builder</td><td>Auto-create all sequence steps with content</td></tr>
<tr><td>Weekly Digest</td><td>Dashboard</td><td>AI summary of your week\'s performance</td></tr>
<tr><td>DNC Risk Check</td><td>Lead detail</td><td>Flag potential compliance risks</td></tr>
</tbody>
</table>

<div class="kb-callout">
<strong>Privacy:</strong> AI requests send only the necessary data (lead notes, property details) to the AI provider. No data is stored by the AI provider beyond processing the request. Sensitive fields (SSN, bank details) are never sent.
</div>'];
