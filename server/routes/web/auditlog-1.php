<?php

// Audit Log
\Illuminate\Support\Facades\Route::get('/audit-log/export', [\App\Http\Controllers\AuditLogController::class, 'export'])->name('audit-log.export');
\Illuminate\Support\Facades\Route::get('/audit-log', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-log.index');
// AI History
\Illuminate\Support\Facades\Route::get('/ai-history', [\App\Http\Controllers\AiLogController::class, 'index'])->name('ai-log.index');
\Illuminate\Support\Facades\Route::get('/ai-history/{aiLog}', [\App\Http\Controllers\AiLogController::class, 'show'])->name('ai-log.show');
\Illuminate\Support\Facades\Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
\Illuminate\Support\Facades\Route::put('/settings/general', [\App\Http\Controllers\SettingsController::class, 'updateGeneral'])->name('settings.updateGeneral');
\Illuminate\Support\Facades\Route::post('/settings/invite-agent', [\App\Http\Controllers\SettingsController::class, 'inviteAgent'])->name('settings.inviteAgent');
\Illuminate\Support\Facades\Route::patch('/settings/agents/{user}/toggle', [\App\Http\Controllers\SettingsController::class, 'toggleAgent'])->name('settings.toggleAgent');
\Illuminate\Support\Facades\Route::delete('/settings/agents/{user}/reset-2fa', [\App\Http\Controllers\SettingsController::class, 'reset2fa'])->name('settings.reset2fa');
\Illuminate\Support\Facades\Route::delete('/settings/agents/{user}', [\App\Http\Controllers\SettingsController::class, 'destroyAgent'])->name('settings.destroyAgent');
\Illuminate\Support\Facades\Route::put('/settings/business-mode', [\App\Http\Controllers\SettingsController::class, 'updateBusinessMode'])->name('settings.updateBusinessMode');
\Illuminate\Support\Facades\Route::put('/settings/distribution', [\App\Http\Controllers\SettingsController::class, 'updateDistribution'])->name('settings.updateDistribution');
// DNC Management
\Illuminate\Support\Facades\Route::get('/settings/dnc', [\App\Http\Controllers\DncController::class, 'index'])->name('dnc.index');
\Illuminate\Support\Facades\Route::post('/settings/dnc', [\App\Http\Controllers\DncController::class, 'store'])->name('dnc.store');
\Illuminate\Support\Facades\Route::post('/settings/dnc/import', [\App\Http\Controllers\DncController::class, 'import'])->name('dnc.import');
\Illuminate\Support\Facades\Route::delete('/settings/dnc/{doNotContact}', [\App\Http\Controllers\DncController::class, 'destroy'])->name('dnc.destroy');
// Lead Source Costs
\Illuminate\Support\Facades\Route::put('/settings/lead-source-costs', [\App\Http\Controllers\SettingsController::class, 'updateLeadSourceCosts'])->name('settings.updateLeadSourceCosts');
// Lead Sources Management (legacy, redirects to custom options)
\Illuminate\Support\Facades\Route::post('/settings/lead-sources', [\App\Http\Controllers\SettingsController::class, 'addLeadSource'])->name('settings.addLeadSource');
\Illuminate\Support\Facades\Route::delete('/settings/lead-sources', [\App\Http\Controllers\SettingsController::class, 'removeLeadSource'])->name('settings.removeLeadSource');
// Custom Field Options
\Illuminate\Support\Facades\Route::post('/settings/custom-options', [\App\Http\Controllers\SettingsController::class, 'addCustomOption'])->name('settings.addCustomOption');
\Illuminate\Support\Facades\Route::delete('/settings/custom-options', [\App\Http\Controllers\SettingsController::class, 'removeCustomOption'])->name('settings.removeCustomOption');
// Custom Field Definitions
\Illuminate\Support\Facades\Route::post('/settings/custom-fields', [\App\Http\Controllers\SettingsController::class, 'storeCustomField'])->name('settings.storeCustomField');
\Illuminate\Support\Facades\Route::delete('/settings/custom-fields/{customField}', [\App\Http\Controllers\SettingsController::class, 'destroyCustomField'])->name('settings.destroyCustomField');
// Plugin Management
\Illuminate\Support\Facades\Route::get('/settings/plugins', [\App\Http\Controllers\PluginController::class, 'index'])->name('plugins.index');
\Illuminate\Support\Facades\Route::post('/settings/plugins/upload', [\App\Http\Controllers\PluginController::class, 'upload'])->name('plugins.upload');
\Illuminate\Support\Facades\Route::patch('/settings/plugins/{plugin}/toggle', [\App\Http\Controllers\PluginController::class, 'toggle'])->name('plugins.toggle');
\Illuminate\Support\Facades\Route::delete('/settings/plugins/{plugin}', [\App\Http\Controllers\PluginController::class, 'uninstall'])->name('plugins.uninstall');
// Roles & Permissions
\Illuminate\Support\Facades\Route::get('/settings/roles', [\App\Http\Controllers\SettingsController::class, \App\Support\Constants::ENUM_ROLES])->name('settings.roles');
\Illuminate\Support\Facades\Route::post('/settings/roles', [\App\Http\Controllers\SettingsController::class, 'createRole'])->name('settings.createRole');
\Illuminate\Support\Facades\Route::put('/settings/roles/{role}/permissions', [\App\Http\Controllers\SettingsController::class, 'updateRolePermissions'])->name('settings.updateRolePermissions');
\Illuminate\Support\Facades\Route::delete('/settings/roles/{role}', [\App\Http\Controllers\SettingsController::class, 'deleteRole'])->name('settings.deleteRole');
// Impersonation
\Illuminate\Support\Facades\Route::post('/settings/impersonate/{user}', [\App\Http\Controllers\SettingsController::class, 'impersonate'])->name('settings.impersonate');
\Illuminate\Support\Facades\Route::get('/stop-impersonation', [\App\Http\Controllers\SettingsController::class, 'stopImpersonation'])->name('settings.stopImpersonation');
// System Health
\Illuminate\Support\Facades\Route::post('/settings/api/generate-key', [\App\Http\Controllers\SettingsController::class, 'generateApiKey'])->name('settings.generateApiKey');
\Illuminate\Support\Facades\Route::post('/settings/api/toggle', [\App\Http\Controllers\SettingsController::class, 'toggleApi'])->name('settings.toggleApi');
// Email / SMTP Settings
\Illuminate\Support\Facades\Route::put('/settings/email', [\App\Http\Controllers\SettingsController::class, 'updateMail'])->name('settings.updateMail');
\Illuminate\Support\Facades\Route::post('/settings/email/test', [\App\Http\Controllers\SettingsController::class, 'testEmail'])->name('settings.testEmail');
// Notification Preferences
\Illuminate\Support\Facades\Route::put('/settings/notifications', [\App\Http\Controllers\SettingsController::class, 'updateNotifications'])->name('settings.updateNotifications');
// Dashboard Defaults
\Illuminate\Support\Facades\Route::put('/settings/dashboard-defaults', [\App\Http\Controllers\SettingsController::class, 'updateDashboardDefaults'])->name('settings.updateDashboardDefaults');
// AI Settings
\Illuminate\Support\Facades\Route::put('/settings/ai', [\App\Http\Controllers\SettingsController::class, 'updateAiSettings'])->name('settings.updateAiSettings');
\Illuminate\Support\Facades\Route::post('/settings/ai/toggle', [\App\Http\Controllers\SettingsController::class, 'toggleAi'])->name('settings.toggleAi');
\Illuminate\Support\Facades\Route::post('/settings/ai/toggle-briefings', [\App\Http\Controllers\SettingsController::class, 'toggleAiBriefings'])->name('settings.toggleAiBriefings');
\Illuminate\Support\Facades\Route::get('/settings/health', [\App\Http\Controllers\SettingsController::class, 'health'])->name('settings.health');
// Webhooks
\Illuminate\Support\Facades\Route::post('/settings/webhooks', [\App\Http\Controllers\SettingsController::class, 'storeWebhook'])->name('settings.storeWebhook');
\Illuminate\Support\Facades\Route::patch('/settings/webhooks/{webhook}/toggle', [\App\Http\Controllers\SettingsController::class, 'toggleWebhook'])->name('settings.toggleWebhook');
\Illuminate\Support\Facades\Route::delete('/settings/webhooks/{webhook}', [\App\Http\Controllers\SettingsController::class, 'destroyWebhook'])->name('settings.destroyWebhook');
// Integrations & Security
\Illuminate\Support\Facades\Route::put('/settings/security', [\App\Http\Controllers\IntegrationController::class, 'updateSecurity'])->name('settings.updateSecurity');
\Illuminate\Support\Facades\Route::post('/settings/integrations', [\App\Http\Controllers\IntegrationController::class, 'store'])->name('integrations.store');
\Illuminate\Support\Facades\Route::patch('/settings/integrations/{integration}/toggle', [\App\Http\Controllers\IntegrationController::class, 'toggle'])->name('integrations.toggle');
\Illuminate\Support\Facades\Route::delete('/settings/integrations/{integration}', [\App\Http\Controllers\IntegrationController::class, 'destroy'])->name('integrations.destroy');
// Document Templates (admin manages templates)
\Illuminate\Support\Facades\Route::get('/document-templates', [\App\Http\Controllers\DocumentTemplateController::class, 'index'])->name('document-templates.index');
\Illuminate\Support\Facades\Route::get('/document-templates/create', [\App\Http\Controllers\DocumentTemplateController::class, 'create'])->name('document-templates.create');
\Illuminate\Support\Facades\Route::post('/document-templates', [\App\Http\Controllers\DocumentTemplateController::class, 'store'])->name('document-templates.store');
\Illuminate\Support\Facades\Route::post('/document-templates/preview-content', [\App\Http\Controllers\DocumentTemplateController::class, 'previewContent'])->name('document-templates.previewContent');
\Illuminate\Support\Facades\Route::get('/document-templates/{documentTemplate}/edit', [\App\Http\Controllers\DocumentTemplateController::class, 'edit'])->name('document-templates.edit');
\Illuminate\Support\Facades\Route::put('/document-templates/{documentTemplate}', [\App\Http\Controllers\DocumentTemplateController::class, \App\Support\Constants::ENUM_UPDATE])->name('document-templates.update');
\Illuminate\Support\Facades\Route::delete('/document-templates/{documentTemplate}', [\App\Http\Controllers\DocumentTemplateController::class, 'destroy'])->name('document-templates.destroy');
\Illuminate\Support\Facades\Route::post('/document-templates/{documentTemplate}/preview', [\App\Http\Controllers\DocumentTemplateController::class, 'preview'])->name('document-templates.preview');
// Email Templates
\Illuminate\Support\Facades\Route::get('/settings/email-templates', [\App\Http\Controllers\EmailTemplateController::class, 'index'])->name('email-templates.index');
\Illuminate\Support\Facades\Route::post('/settings/email-templates', [\App\Http\Controllers\EmailTemplateController::class, 'store'])->name('email-templates.store');
\Illuminate\Support\Facades\Route::get('/settings/email-templates/{id}/edit', [\App\Http\Controllers\EmailTemplateController::class, 'edit'])->name('email-templates.edit');
\Illuminate\Support\Facades\Route::put('/settings/email-templates/{id}', [\App\Http\Controllers\EmailTemplateController::class, \App\Support\Constants::ENUM_UPDATE])->name('email-templates.update');
\Illuminate\Support\Facades\Route::delete('/settings/email-templates/{id}', [\App\Http\Controllers\EmailTemplateController::class, 'destroy'])->name('email-templates.destroy');
\Illuminate\Support\Facades\Route::get('/settings/email-templates/{id}/preview', [\App\Http\Controllers\EmailTemplateController::class, 'preview'])->name('email-templates.preview');
// API Documentation
\Illuminate\Support\Facades\Route::get('/api-docs', [\App\Http\Controllers\ApiDocsController::class, 'index'])->name('api-docs.index');
\Illuminate\Support\Facades\Route::get('/api-docs/openapi.json', [\App\Http\Controllers\ApiDocsController::class, 'json'])->name('api-docs.json');
// PDF Report Export
\Illuminate\Support\Facades\Route::get('/reports/pdf/leads', [\App\Http\Controllers\PdfExportController::class, 'exportLeadReport'])->name('reports.pdf.leads');
\Illuminate\Support\Facades\Route::get('/reports/pdf/pipeline', [\App\Http\Controllers\PdfExportController::class, 'exportPipelineReport'])->name('reports.pdf.pipeline');
\Illuminate\Support\Facades\Route::get('/reports/pdf/team', [\App\Http\Controllers\PdfExportController::class, 'exportTeamReport'])->name('reports.pdf.team');
// GDPR Data Export/Deletion
\Illuminate\Support\Facades\Route::post('/settings/gdpr/export-user', [\App\Http\Controllers\GdprController::class, 'exportData'])->name('gdpr.exportUser');
\Illuminate\Support\Facades\Route::post('/settings/gdpr/delete-user', [\App\Http\Controllers\GdprController::class, 'deleteData'])->name('gdpr.deleteUser');
\Illuminate\Support\Facades\Route::post('/settings/gdpr/export-contact', [\App\Http\Controllers\GdprController::class, 'exportContactData'])->name('gdpr.exportContact');
\Illuminate\Support\Facades\Route::post('/settings/gdpr/delete-contact', [\App\Http\Controllers\GdprController::class, 'deleteContactData'])->name('gdpr.deleteContact');
// Storage Settings
\Illuminate\Support\Facades\Route::put('/settings/storage', [\App\Http\Controllers\SettingsController::class, 'updateStorage'])->name('settings.updateStorage');
\Illuminate\Support\Facades\Route::post('/settings/storage/test', [\App\Http\Controllers\SettingsController::class, 'testS3Connection'])->name('settings.testS3');
// SMS Test
\Illuminate\Support\Facades\Route::post('/settings/sms/test', [\App\Http\Controllers\SettingsController::class, 'testSms'])->name('settings.testSms');
// Backups
\Illuminate\Support\Facades\Route::get('/settings/backups/list', [\App\Http\Controllers\SettingsController::class, 'backupList'])->name('settings.backupList');
\Illuminate\Support\Facades\Route::post('/settings/backups/create', [\App\Http\Controllers\SettingsController::class, 'backupCreate'])->name('settings.backupCreate');
\Illuminate\Support\Facades\Route::get('/settings/backups/download/{filename}', [\App\Http\Controllers\SettingsController::class, 'backupDownload'])->name('settings.backupDownload');
\Illuminate\Support\Facades\Route::delete('/settings/backups/{filename}', [\App\Http\Controllers\SettingsController::class, 'backupDelete'])->name('settings.backupDelete');
// In-app updates
\Illuminate\Support\Facades\Route::post('/settings/updates/upload', [\App\Http\Controllers\UpdateController::class, 'upload'])->name('settings.updates.upload');
\Illuminate\Support\Facades\Route::post('/settings/updates/{update}/apply', [\App\Http\Controllers\UpdateController::class, 'apply'])->name('settings.updates.apply');
\Illuminate\Support\Facades\Route::post('/settings/updates/{update}/restore', [\App\Http\Controllers\UpdateController::class, 'restore'])->name('settings.updates.restore');
\Illuminate\Support\Facades\Route::delete('/settings/updates/{update}', [\App\Http\Controllers\UpdateController::class, 'discard'])->name('settings.updates.discard');
