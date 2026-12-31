<?php

// ── Lists / CSV Import: admin ───────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/lists', [\App\Http\Controllers\ListController::class, 'index'])->name('lists.index');
    \Illuminate\Support\Facades\Route::get('/lists/import', [\App\Http\Controllers\ListController::class, 'create'])->name('lists.create');
    \Illuminate\Support\Facades\Route::post('/lists/import', [\App\Http\Controllers\ListController::class, 'import'])->name('lists.import');
    \Illuminate\Support\Facades\Route::get('/lists/import-status/{importLog}', [\App\Http\Controllers\ListController::class, 'importStatus'])->name('lists.importStatus');
    \Illuminate\Support\Facades\Route::post('/lists/preview', [\App\Http\Controllers\ListController::class, 'preview'])->name('lists.preview');
    \Illuminate\Support\Facades\Route::get('/lists/saved-mappings', [\App\Http\Controllers\ListController::class, 'savedMappings'])->name('lists.savedMappings');
    \Illuminate\Support\Facades\Route::post('/lists/save-mapping', [\App\Http\Controllers\ListController::class, 'saveMappingAction'])->name('lists.saveMapping');
    \Illuminate\Support\Facades\Route::delete('/lists/saved-mappings/{mapping}', [\App\Http\Controllers\ListController::class, 'deleteMappingAction'])->name('lists.deleteMapping');
    \Illuminate\Support\Facades\Route::get('/lists/{leadList}', [\App\Http\Controllers\ListController::class, 'show'])->name('lists.show');
    \Illuminate\Support\Facades\Route::delete('/lists/{leadList}', [\App\Http\Controllers\ListController::class, 'destroy'])->name('lists.destroy');
});
// ── Sequences: admin ────────────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::resource('sequences', \App\Http\Controllers\SequenceController::class);
    \Illuminate\Support\Facades\Route::post('/sequences/{sequence}/enroll', [\App\Http\Controllers\SequenceController::class, 'enroll'])->name('sequences.enroll');
    \Illuminate\Support\Facades\Route::delete('/sequences/{sequence}/unenroll/{lead}', [\App\Http\Controllers\SequenceController::class, 'unenroll'])->name('sequences.unenroll');
});
// ── Workflows: admin ────────────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/workflows', [\App\Http\Controllers\WorkflowController::class, 'index'])->name('workflows.index');
    \Illuminate\Support\Facades\Route::get('/workflows/create', [\App\Http\Controllers\WorkflowController::class, 'create'])->name('workflows.create');
    \Illuminate\Support\Facades\Route::post('/workflows', [\App\Http\Controllers\WorkflowController::class, 'store'])->name('workflows.store');
    \Illuminate\Support\Facades\Route::get('/workflows/templates', [\App\Http\Controllers\WorkflowController::class, 'templates'])->name('workflows.templates');
    \Illuminate\Support\Facades\Route::post('/workflows/create-from-template', [\App\Http\Controllers\WorkflowController::class, 'createFromTemplate'])->name('workflows.createFromTemplate');
    \Illuminate\Support\Facades\Route::get('/workflows/{workflow}/edit', [\App\Http\Controllers\WorkflowController::class, 'edit'])->name('workflows.edit');
    \Illuminate\Support\Facades\Route::put('/workflows/{workflow}', [\App\Http\Controllers\WorkflowController::class, \App\Support\Constants::ENUM_UPDATE])->name('workflows.update');
    \Illuminate\Support\Facades\Route::delete('/workflows/{workflow}', [\App\Http\Controllers\WorkflowController::class, 'destroy'])->name('workflows.destroy');
    \Illuminate\Support\Facades\Route::post('/workflows/{workflow}/toggle', [\App\Http\Controllers\WorkflowController::class, 'toggle'])->name('workflows.toggle');
    \Illuminate\Support\Facades\Route::post('/workflows/{workflow}/steps', [\App\Http\Controllers\WorkflowController::class, 'storeStep'])->name('workflows.steps.store');
    \Illuminate\Support\Facades\Route::put('/workflows/steps/{step}', [\App\Http\Controllers\WorkflowController::class, 'updateStep'])->name('workflows.steps.update');
    \Illuminate\Support\Facades\Route::delete('/workflows/steps/{step}', [\App\Http\Controllers\WorkflowController::class, 'destroyStep'])->name('workflows.steps.destroy');
    \Illuminate\Support\Facades\Route::post('/workflows/{workflow}/reorder', [\App\Http\Controllers\WorkflowController::class, 'reorderSteps'])->name('workflows.reorder');
    \Illuminate\Support\Facades\Route::get('/workflows/{workflow}/logs', [\App\Http\Controllers\WorkflowController::class, 'logs'])->name('workflows.logs');
    \Illuminate\Support\Facades\Route::post('/workflows/{workflow}/trigger', [\App\Http\Controllers\WorkflowController::class, 'triggerManual'])->name('workflows.trigger');
});
// ── Campaigns: admin ─────────────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::resource('campaigns', \App\Http\Controllers\CampaignController::class);
});
// ── Reports: admin ──────────────────────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    \Illuminate\Support\Facades\Route::get('/reports/export/leads-by-source', [\App\Http\Controllers\ReportController::class, 'exportLeadsBySource'])->name('reports.exportLeadsBySource');
    \Illuminate\Support\Facades\Route::get('/reports/export/top-agents', [\App\Http\Controllers\ReportController::class, 'exportTopAgents'])->name('reports.exportTopAgents');
    \Illuminate\Support\Facades\Route::get('/reports/export/funnel', [\App\Http\Controllers\ReportController::class, 'exportFunnel'])->name('reports.exportFunnel');
    \Illuminate\Support\Facades\Route::get('/reports/export/team-performance', [\App\Http\Controllers\ReportController::class, 'exportTeamPerformance'])->name('reports.exportTeamPerformance');
    \Illuminate\Support\Facades\Route::get('/reports/export/list-stacking', [\App\Http\Controllers\ReportController::class, 'exportListStacking'])->name('reports.exportListStacking');
});
// ── Admin Client Cluster Map: admin ─────────────────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    \Illuminate\Support\Facades\Route::get('/admin/client-map', [\App\Http\Controllers\ClientMapController::class, 'index'])->name('admin.client-map.index');
    \Illuminate\Support\Facades\Route::get('/api/v1/admin/analytics/client-map/clusters', [\App\Http\Controllers\ClientMapController::class, 'clusters'])->name('admin.analytics.client-map.clusters');
});
// ── Settings / Plugins / DNC: admin ─────
\Illuminate\Support\Facades\Route::middleware('role:admin')->group(function () {
    require base_path('routes/web/auditlog-1.php');
    require base_path('routes/web/update-2.php');
});
// ── Knowledge Base (all roles) ──────────────────────────
\Illuminate\Support\Facades\Route::get('/help', [\App\Http\Controllers\KnowledgeBaseController::class, 'index'])->name('help.index');
\Illuminate\Support\Facades\Route::get('/help/{slug}', [\App\Http\Controllers\KnowledgeBaseController::class, 'show'])->name('help.show');
