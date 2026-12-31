<?php

// ── Tags: admin ────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/tags', [\App\Http\Controllers\TagController::class, 'index'])->name('tags.index');
    \Illuminate\Support\Facades\Route::post('/tags', [\App\Http\Controllers\TagController::class, 'store'])->name('tags.store');
    \Illuminate\Support\Facades\Route::delete('/tags/{tag}', [\App\Http\Controllers\TagController::class, 'destroy'])->name('tags.destroy');
    \Illuminate\Support\Facades\Route::post('/tags/attach', [\App\Http\Controllers\TagController::class, 'attach'])->name('tags.attach');
    \Illuminate\Support\Facades\Route::post('/tags/detach', [\App\Http\Controllers\TagController::class, 'detach'])->name('tags.detach');
});
// ── Leads: admin, agent, acquisition_agent, listing_agent, buyers_agent ──────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,listing_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/leads/export', [\App\Http\Controllers\LeadController::class, 'export'])->name('leads.export');
    \Illuminate\Support\Facades\Route::get('/leads/kanban', [\App\Http\Controllers\LeadKanbanController::class, 'index'])->name('leads.kanban');
    \Illuminate\Support\Facades\Route::post('/leads/bulk-action', [\App\Http\Controllers\LeadController::class, 'bulkAction'])->name('leads.bulkAction');
    \Illuminate\Support\Facades\Route::resource(\App\Support\Constants::ENUM_LEADS, \App\Http\Controllers\LeadController::class);
    \Illuminate\Support\Facades\Route::patch('/leads/{lead}/status', [\App\Http\Controllers\LeadController::class, 'updateStatus'])->name('leads.updateStatus');
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/claim', [\App\Http\Controllers\LeadController::class, 'claim'])->name('leads.claim');
    // Activities on leads
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/activities', [\App\Http\Controllers\ActivityController::class, 'store'])->name('leads.activities.store');
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/send-email', [\App\Http\Controllers\ActivityController::class, 'sendEmail'])->name('leads.sendEmail');
    \Illuminate\Support\Facades\Route::put('/activities/{activity}', [\App\Http\Controllers\ActivityController::class, \App\Support\Constants::ENUM_UPDATE])->name('activities.update');
    \Illuminate\Support\Facades\Route::delete('/activities/{activity}', [\App\Http\Controllers\ActivityController::class, 'destroy'])->name('activities.destroy');
    // Tasks on leads
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/tasks', [\App\Http\Controllers\TaskController::class, 'store'])->name('leads.tasks.store');
    \Illuminate\Support\Facades\Route::patch('/tasks/{task}/toggle', [\App\Http\Controllers\TaskController::class, 'toggleComplete'])->name('tasks.toggle');
    \Illuminate\Support\Facades\Route::delete('/tasks/{task}', [\App\Http\Controllers\TaskController::class, 'destroy'])->name('tasks.destroy');
    // Property for a lead (create/update from lead detail)
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/property', [\App\Http\Controllers\PropertyController::class, 'store'])->name('leads.property.store');
    // Lead photos
    \Illuminate\Support\Facades\Route::post('/leads/{lead}/photos', [\App\Http\Controllers\LeadController::class, 'uploadPhoto'])->name('leads.photos.upload');
    \Illuminate\Support\Facades\Route::delete('/leads/{lead}/photos/{photo}', [\App\Http\Controllers\LeadController::class, 'deletePhoto'])->name('leads.photos.delete');
});
// ── Properties: admin, agent, acquisition_agent, field_scout, listing_agent, buyers_agent ──
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,field_scout,listing_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/properties', [\App\Http\Controllers\PropertyController::class, 'index'])->name('properties.index');
    \Illuminate\Support\Facades\Route::get('/properties/{property}', [\App\Http\Controllers\PropertyController::class, 'show'])->name('properties.show');
});
// ── Field scout property submission: field_scout + admin ─────────
\Illuminate\Support\Facades\Route::post('/properties', [\App\Http\Controllers\PropertyController::class, 'fieldScoutStore'])->middleware('role:admin,field_scout')->name('properties.store');
// ── Pipeline / Deals: all except field_scout ─────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,disposition_agent,listing_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/pipeline/export', [\App\Http\Controllers\DealController::class, 'export'])->name('deals.export');
    \Illuminate\Support\Facades\Route::get('/pipeline', [\App\Http\Controllers\DealController::class, 'pipeline'])->name('pipeline');
    \Illuminate\Support\Facades\Route::get('/pipeline/{deal}', [\App\Http\Controllers\DealController::class, 'show'])->name('deals.show');
    \Illuminate\Support\Facades\Route::put('/pipeline/{deal}', [\App\Http\Controllers\DealController::class, \App\Support\Constants::ENUM_UPDATE])->name('deals.update');
    \Illuminate\Support\Facades\Route::patch('/pipeline/{deal}', [\App\Http\Controllers\DealController::class, \App\Support\Constants::ENUM_UPDATE])->name('deals.quickUpdate');
    \Illuminate\Support\Facades\Route::patch('/pipeline/{deal}/stage', [\App\Http\Controllers\DealController::class, 'updateStage'])->name('deals.updateStage');
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/documents', [\App\Http\Controllers\DealController::class, 'uploadDocument'])->name('deals.uploadDocument');
    \Illuminate\Support\Facades\Route::get('/pipeline/documents/{document}/download', [\App\Http\Controllers\DealController::class, 'downloadDocument'])->name('deals.downloadDocument');
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/notify-buyer/{match}', [\App\Http\Controllers\DealController::class, 'notifyBuyer'])->name('deals.notifyBuyer');
    // Transaction Checklist
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/checklist', [\App\Http\Controllers\DealController::class, 'storeChecklist'])->name('deals.storeChecklist');
    \Illuminate\Support\Facades\Route::patch('/checklist/{item}', [\App\Http\Controllers\DealController::class, 'updateChecklistItem'])->name('deals.updateChecklistItem');
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/checklist/add', [\App\Http\Controllers\DealController::class, 'addChecklistItem'])->name('deals.addChecklistItem');
    \Illuminate\Support\Facades\Route::delete('/checklist/{item}', [\App\Http\Controllers\DealController::class, 'removeChecklistItem'])->name('deals.removeChecklistItem');
    // Offer Management
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/offers', [\App\Http\Controllers\DealController::class, 'storeOffer'])->name('deals.storeOffer');
    \Illuminate\Support\Facades\Route::patch('/offers/{offer}', [\App\Http\Controllers\DealController::class, 'updateOffer'])->name('deals.updateOffer');
    \Illuminate\Support\Facades\Route::delete('/offers/{offer}', [\App\Http\Controllers\DealController::class, 'destroyOffer'])->name('deals.destroyOffer');
    // Activities on deals
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/activities', [\App\Http\Controllers\ActivityController::class, 'storeDealActivity'])->name('deals.activities.store');
    // Document Generation (from deals)
    \Illuminate\Support\Facades\Route::get('/pipeline/{deal}/documents/generate', [\App\Http\Controllers\DocumentGeneratorController::class, 'create'])->name('documents.generate');
    \Illuminate\Support\Facades\Route::post('/pipeline/{deal}/documents/generate', [\App\Http\Controllers\DocumentGeneratorController::class, 'store'])->name('documents.store');
    \Illuminate\Support\Facades\Route::post('/documents/preview-deal/{deal}', [\App\Http\Controllers\DocumentGeneratorController::class, 'previewWithDeal'])->name('documents.previewWithDeal');
    \Illuminate\Support\Facades\Route::get('/documents/{document}', [\App\Http\Controllers\DocumentGeneratorController::class, 'show'])->name('documents.show');
    \Illuminate\Support\Facades\Route::get('/documents/{document}/print', [\App\Http\Controllers\DocumentGeneratorController::class, 'print'])->name('documents.print');
    \Illuminate\Support\Facades\Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentGeneratorController::class, 'destroy'])->name('documents.destroy');
    // Disposition Room (WS mode)
    \Illuminate\Support\Facades\Route::get('/disposition/{deal}', [\App\Http\Controllers\DispositionRoomController::class, 'show'])->name('disposition.show');
    \Illuminate\Support\Facades\Route::put('/disposition/{match}/status', [\App\Http\Controllers\DispositionRoomController::class, 'updateStatus'])->name('disposition.updateStatus');
    \Illuminate\Support\Facades\Route::post('/disposition/{deal}/mass-outreach', [\App\Http\Controllers\DispositionRoomController::class, 'massOutreach'])->name('disposition.massOutreach');
    // Investor Packet
    \Illuminate\Support\Facades\Route::get('/pipeline/{deal}/investor-packet', [\App\Http\Controllers\DocumentGeneratorController::class, 'investorPacket'])->name('documents.investorPacket');
});
// ── Buyers: admin, disposition_agent, buyers_agent ────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,disposition_agent,buyers_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/buyers/export', [\App\Http\Controllers\BuyerController::class, 'export'])->name('buyers.export');
    \Illuminate\Support\Facades\Route::post('/buyers/import', [\App\Http\Controllers\BuyerController::class, 'import'])->name('buyers.import');
    \Illuminate\Support\Facades\Route::post('/buyers/bulk-action', [\App\Http\Controllers\BuyerController::class, 'bulkAction'])->name('buyers.bulkAction');
    \Illuminate\Support\Facades\Route::resource(\App\Support\Constants::ENUM_BUYERS, \App\Http\Controllers\BuyerController::class);
    // Buyer POF & Verification
    \Illuminate\Support\Facades\Route::post('/buyers/{buyer}/upload-pof', [\App\Http\Controllers\BuyerVerificationController::class, 'uploadPof'])->name('buyers.uploadPof');
    \Illuminate\Support\Facades\Route::delete('/buyers/{buyer}/remove-pof', [\App\Http\Controllers\BuyerVerificationController::class, 'removePof'])->name('buyers.removePof');
    \Illuminate\Support\Facades\Route::get('/buyers/{buyer}/download-pof', [\App\Http\Controllers\BuyerVerificationController::class, 'downloadPof'])->name('buyers.downloadPof');
    \Illuminate\Support\Facades\Route::post('/buyers/{buyer}/recalculate-score', [\App\Http\Controllers\BuyerVerificationController::class, 'recalculateScore'])->name('buyers.recalculateScore');
    // Buyer Transactions
    \Illuminate\Support\Facades\Route::post('/buyers/{buyer}/transactions', [\App\Http\Controllers\BuyerTransactionController::class, 'store'])->name('buyers.transactions.store');
    \Illuminate\Support\Facades\Route::delete('/buyer-transactions/{transaction}', [\App\Http\Controllers\BuyerTransactionController::class, 'destroy'])->name('buyer-transactions.destroy');
});
// ── Goals: all except field_scout ────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,disposition_agent')->group(function () {
    \Illuminate\Support\Facades\Route::get('/goals', [\App\Http\Controllers\GoalController::class, 'index'])->name('goals.index');
    \Illuminate\Support\Facades\Route::post('/goals/forecast', [\App\Http\Controllers\GoalController::class, 'forecast'])->name('goals.forecast');
});
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/goals/create', [\App\Http\Controllers\GoalController::class, 'create'])->name('goals.create');
    \Illuminate\Support\Facades\Route::post('/goals', [\App\Http\Controllers\GoalController::class, 'store'])->name('goals.store');
    \Illuminate\Support\Facades\Route::get('/goals/{goal}/edit', [\App\Http\Controllers\GoalController::class, 'edit'])->name('goals.edit');
    \Illuminate\Support\Facades\Route::put('/goals/{goal}', [\App\Http\Controllers\GoalController::class, \App\Support\Constants::ENUM_UPDATE])->name('goals.update');
    \Illuminate\Support\Facades\Route::delete('/goals/{goal}', [\App\Http\Controllers\GoalController::class, 'destroy'])->name('goals.destroy');
    \Illuminate\Support\Facades\Route::post('/goals/store-from-ai', [\App\Http\Controllers\GoalController::class, 'storeFromAi'])->name('goals.storeFromAi');
});
// ── Comparable Sales / ARV Worksheet ─────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin,agent,acquisition_agent,field_scout')->group(function () {
    \Illuminate\Support\Facades\Route::post('/properties/{property}/comps', [\App\Http\Controllers\ComparableSaleController::class, 'store'])->name('comps.store');
    \Illuminate\Support\Facades\Route::put('/comps/{comp}', [\App\Http\Controllers\ComparableSaleController::class, \App\Support\Constants::ENUM_UPDATE])->name('comps.update');
    \Illuminate\Support\Facades\Route::delete('/comps/{comp}', [\App\Http\Controllers\ComparableSaleController::class, 'destroy'])->name('comps.destroy');
    \Illuminate\Support\Facades\Route::get('/properties/{property}/arv-summary', [\App\Http\Controllers\ComparableSaleController::class, 'arvSummary'])->name('comps.arvSummary');
});
