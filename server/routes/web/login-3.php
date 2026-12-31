<?php

// ── Open to ALL authenticated roles ──────────────────────────────
\Illuminate\Support\Facades\Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
\Illuminate\Support\Facades\Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
\Illuminate\Support\Facades\Route::post('/dashboard/widgets', [\App\Http\Controllers\DashboardController::class, 'updateWidgets'])->name('dashboard.updateWidgets');
// Dashboard data API (field scouts have no charts, so exclude them)
\Illuminate\Support\Facades\Route::get('/api/dashboard-data', [\App\Http\Controllers\ReportController::class, 'dashboardData'])->middleware('role:admin,agent,acquisition_agent,disposition_agent,listing_agent,buyers_agent')->name('dashboard.data');
// ── Profile & 2FA (all roles) ────────────────────────
\Illuminate\Support\Facades\Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
\Illuminate\Support\Facades\Route::put('/profile', [\App\Http\Controllers\ProfileController::class, \App\Support\Constants::ENUM_UPDATE])->name('profile.update');
\Illuminate\Support\Facades\Route::get('/two-factor/setup', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('two-factor.setup');
\Illuminate\Support\Facades\Route::post('/two-factor/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->name('two-factor.enable');
\Illuminate\Support\Facades\Route::delete('/two-factor/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('two-factor.disable');
// ── Theme Toggle (all roles) ────────────────────────
\Illuminate\Support\Facades\Route::post('/theme/toggle', [\App\Http\Controllers\ThemeController::class, 'toggle'])->name('theme.toggle');
// ── Onboarding Wizard (all roles) ────────────────────────
\Illuminate\Support\Facades\Route::get('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'index'])->middleware('role:admin')->name('onboarding.index');
\Illuminate\Support\Facades\Route::put('/onboarding/company', [\App\Http\Controllers\OnboardingController::class, 'saveCompany'])->middleware('role:admin')->name('onboarding.company');
\Illuminate\Support\Facades\Route::post('/onboarding/team', [\App\Http\Controllers\SettingsController::class, 'inviteAgent'])->middleware('role:admin')->name('onboarding.invite');
\Illuminate\Support\Facades\Route::post('/onboarding/remove-demo', [\App\Http\Controllers\OnboardingController::class, 'removeDemoData'])->middleware(['role:admin', 'throttle:5,1'])->name('onboarding.removeDemo');
\Illuminate\Support\Facades\Route::post('/onboarding/complete', [\App\Http\Controllers\OnboardingController::class, 'complete'])->name('onboarding.complete');
\Illuminate\Support\Facades\Route::post('/onboarding/skip', [\App\Http\Controllers\OnboardingController::class, \App\Support\Constants::ENUM_SKIP])->name('onboarding.skip');
// ── Calendar (all roles except field scouts) ────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,disposition_agent,listing_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    \Illuminate\Support\Facades\Route::get('/calendar/events', [\App\Http\Controllers\CalendarController::class, 'events'])->name('calendar.events');
    \Illuminate\Support\Facades\Route::get('/calendar/sync', [\App\Http\Controllers\CalendarSyncController::class, 'settings'])->name('calendar.sync');
    \Illuminate\Support\Facades\Route::post('/calendar/sync/generate', [\App\Http\Controllers\CalendarSyncController::class, 'generateFeed'])->name('calendar.sync.generate');
    \Illuminate\Support\Facades\Route::post('/calendar/sync/import', [\App\Http\Controllers\CalendarSyncController::class, 'importFromUrl'])->name('calendar.sync.import');
    \Illuminate\Support\Facades\Route::delete('/calendar/sync/disconnect', [\App\Http\Controllers\CalendarSyncController::class, 'disconnect'])->name('calendar.sync.disconnect');
});
// ── Activity Inbox (all roles except field scouts) ────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,disposition_agent,listing_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/activities', [\App\Http\Controllers\ActivityInboxController::class, 'index'])->name('activities.index');
});
// ── Showings (real estate agent mode) ────────────────────────
\Illuminate\Support\Facades\Route::middleware(['role:admin,agent,listing_agent,buyers_agent', 'mode:realestate'])->group(function () {
    \Illuminate\Support\Facades\Route::resource(\App\Support\Constants::ENUM_SHOWINGS, \App\Http\Controllers\ShowingController::class);
});
// ── Open Houses (real estate agent mode) ──────────────────────
\Illuminate\Support\Facades\Route::middleware(['role:admin,agent,listing_agent,buyers_agent', 'mode:realestate'])->group(function () {
    \Illuminate\Support\Facades\Route::resource('open-houses', \App\Http\Controllers\OpenHouseController::class);
    \Illuminate\Support\Facades\Route::post('/open-houses/{openHouse}/attendees', [\App\Http\Controllers\OpenHouseController::class, 'addAttendee'])->name('open-houses.addAttendee');
    \Illuminate\Support\Facades\Route::delete('/open-house-attendees/{attendee}', [\App\Http\Controllers\OpenHouseController::class, 'removeAttendee'])->name('open-houses.removeAttendee');
});
// ── Listings Dashboard (real estate agent mode) ───────────────
\Illuminate\Support\Facades\Route::middleware(['role:admin,agent,listing_agent,buyers_agent', 'mode:realestate'])->group(function () {
    \Illuminate\Support\Facades\Route::get('/listings', [\App\Http\Controllers\ListingDashboardController::class, 'index'])->name('listings.index');
});
// ── Global Search (all roles) ────────────────────────
\Illuminate\Support\Facades\Route::get('/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('search');
// ── Notifications (all roles) ────────────────────────
\Illuminate\Support\Facades\Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
\Illuminate\Support\Facades\Route::get('/notifications/recent', [\App\Http\Controllers\NotificationController::class, 'recent'])->name('notifications.recent');
\Illuminate\Support\Facades\Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
\Illuminate\Support\Facades\Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
// ── Saved Views (all authenticated roles) ────────────────────────
\Illuminate\Support\Facades\Route::prefix('saved-views')->group(function () {
    \Illuminate\Support\Facades\Route::get('/', [\App\Http\Controllers\SavedViewController::class, 'index'])->name('saved-views.index');
    \Illuminate\Support\Facades\Route::post('/', [\App\Http\Controllers\SavedViewController::class, 'store'])->name('saved-views.store');
    \Illuminate\Support\Facades\Route::put('/{savedView}', [\App\Http\Controllers\SavedViewController::class, \App\Support\Constants::ENUM_UPDATE])->name('saved-views.update');
    \Illuminate\Support\Facades\Route::delete('/{savedView}', [\App\Http\Controllers\SavedViewController::class, 'destroy'])->name('saved-views.destroy');
    \Illuminate\Support\Facades\Route::post('/{savedView}/default', [\App\Http\Controllers\SavedViewController::class, 'setDefault'])->name('saved-views.setDefault');
});
// ── AI endpoints (AJAX) ────────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,disposition_agent,listing_agent,buyers_agent')->prefix('ai')->group(function () {
    \Illuminate\Support\Facades\Route::post('/draft-followup', [\App\Http\Controllers\AiController::class, 'draftFollowUp'])->name('ai.draftFollowUp');
    \Illuminate\Support\Facades\Route::post('/summarize-notes', [\App\Http\Controllers\AiController::class, 'summarizeNotes'])->name('ai.summarizeNotes');
    \Illuminate\Support\Facades\Route::post('/analyze-deal', [\App\Http\Controllers\AiController::class, 'analyzeDeal'])->name('ai.analyzeDeal');
    \Illuminate\Support\Facades\Route::post('/draft-buyer-message', [\App\Http\Controllers\AiController::class, 'draftBuyerMessage'])->name('ai.draftBuyerMessage');
    \Illuminate\Support\Facades\Route::post('/score-lead', [\App\Http\Controllers\AiController::class, 'scoreLead'])->name('ai.scoreLead');
    \Illuminate\Support\Facades\Route::post('/draft-sequence-step', [\App\Http\Controllers\AiController::class, 'draftSequenceStep'])->name('ai.draftSequenceStep');
    \Illuminate\Support\Facades\Route::post('/offer-strategy', [\App\Http\Controllers\AiController::class, 'offerStrategy'])->name('ai.offerStrategy');
    \Illuminate\Support\Facades\Route::post('/property-description', [\App\Http\Controllers\AiController::class, 'propertyDescription'])->name('ai.propertyDescription');
    \Illuminate\Support\Facades\Route::post('/deal-stage-advice', [\App\Http\Controllers\AiController::class, 'dealStageAdvice'])->name('ai.dealStageAdvice');
    \Illuminate\Support\Facades\Route::post('/suggest-csv-mapping', [\App\Http\Controllers\AiController::class, 'suggestCsvMapping'])->name('ai.suggestCsvMapping');
    \Illuminate\Support\Facades\Route::post('/generate-all-sequence-steps', [\App\Http\Controllers\AiController::class, 'generateAllSequenceSteps'])->name('ai.generateAllSequenceSteps');
    \Illuminate\Support\Facades\Route::post('/explain-buyer-match', [\App\Http\Controllers\AiController::class, 'explainBuyerMatch'])->name('ai.explainBuyerMatch');
    \Illuminate\Support\Facades\Route::post('/weekly-digest', [\App\Http\Controllers\AiController::class, 'weeklyDigest'])->name('ai.weeklyDigest');
    \Illuminate\Support\Facades\Route::post('/dnc-risk-check', [\App\Http\Controllers\AiController::class, 'dncRiskCheck'])->name('ai.dncRiskCheck');
    \Illuminate\Support\Facades\Route::post('/objection-responses', [\App\Http\Controllers\AiController::class, 'objectionResponses'])->name('ai.objectionResponses');
    \Illuminate\Support\Facades\Route::post('/suggest-tasks', [\App\Http\Controllers\AiController::class, 'suggestTasks'])->name('ai.suggestTasks');
    \Illuminate\Support\Facades\Route::post('/apply-score', [\App\Http\Controllers\AiController::class, 'applyScore'])->name('ai.applyScore');
    \Illuminate\Support\Facades\Route::post('/test-connection', [\App\Http\Controllers\AiController::class, 'testConnection'])->name('ai.testConnection');
    \Illuminate\Support\Facades\Route::post('/list-models', [\App\Http\Controllers\AiController::class, 'listModels'])->name('ai.listModels');
    \Illuminate\Support\Facades\Route::post('/lead-summary', [\App\Http\Controllers\AiController::class, 'leadSummary'])->name('ai.leadSummary');
    \Illuminate\Support\Facades\Route::post('/comparable-sales', [\App\Http\Controllers\AiController::class, 'comparableSales'])->name('ai.comparableSales');
    \Illuminate\Support\Facades\Route::post('/email-subject-lines', [\App\Http\Controllers\AiController::class, 'emailSubjectLines'])->name('ai.emailSubjectLines');
    \Illuminate\Support\Facades\Route::post('/draft-email', [\App\Http\Controllers\AiController::class, 'draftEmail'])->name('ai.draftEmail');
    \Illuminate\Support\Facades\Route::post('/pipeline-health', [\App\Http\Controllers\AiController::class, 'pipelineHealth'])->name('ai.pipelineHealth');
    \Illuminate\Support\Facades\Route::post('/arv-analysis', [\App\Http\Controllers\AiController::class, 'arvAnalysis'])->name('ai.arvAnalysis');
    \Illuminate\Support\Facades\Route::post('/draft-document', [\App\Http\Controllers\AiController::class, 'draftDocument'])->name('ai.draftDocument');
    \Illuminate\Support\Facades\Route::post('/campaign-insights', [\App\Http\Controllers\AiController::class, 'campaignInsights'])->name('ai.campaignInsights');
    \Illuminate\Support\Facades\Route::post('/buyer-risk', [\App\Http\Controllers\AiController::class, 'buyerRiskAssessment'])->name('ai.buyerRisk');
    \Illuminate\Support\Facades\Route::post('/goal-recommendations', [\App\Http\Controllers\AiController::class, 'goalRecommendations'])->name('ai.goalRecommendations');
    \Illuminate\Support\Facades\Route::post('/portal-description', [\App\Http\Controllers\AiController::class, 'portalDescription'])->name('ai.portalDescription');
    \Illuminate\Support\Facades\Route::post('/apply-property-field', [\App\Http\Controllers\AiController::class, 'applyPropertyField'])->name('ai.applyPropertyField');
    \Illuminate\Support\Facades\Route::post('/apply-lead-dnc', [\App\Http\Controllers\AiController::class, 'applyLeadDnc'])->name('ai.applyLeadDnc');
    \Illuminate\Support\Facades\Route::post('/apply-buyer-notes', [\App\Http\Controllers\AiController::class, 'applyBuyerNotes'])->name('ai.applyBuyerNotes');
    \Illuminate\Support\Facades\Route::post('/apply-campaign-notes', [\App\Http\Controllers\AiController::class, 'applyCampaignNotes'])->name('ai.applyCampaignNotes');
    \Illuminate\Support\Facades\Route::post('/generate-buyer-notes', [\App\Http\Controllers\AiController::class, 'generateBuyerNotes'])->name('ai.generateBuyerNotes');
    \Illuminate\Support\Facades\Route::post('/generate-campaign-notes', [\App\Http\Controllers\AiController::class, 'generateCampaignNotes'])->name('ai.generateCampaignNotes');
    \Illuminate\Support\Facades\Route::post('/lead-briefing', [\App\Http\Controllers\AiController::class, 'leadBriefing'])->name('ai.leadBriefing');
    \Illuminate\Support\Facades\Route::post('/deal-briefing', [\App\Http\Controllers\AiController::class, 'dealBriefing'])->name('ai.dealBriefing');
    \Illuminate\Support\Facades\Route::post('/buyer-briefing', [\App\Http\Controllers\AiController::class, 'buyerBriefing'])->name('ai.buyerBriefing');
    \Illuminate\Support\Facades\Route::post('/marketing-kit', [\App\Http\Controllers\AiController::class, 'marketingKit'])->name('ai.marketingKit');
});
