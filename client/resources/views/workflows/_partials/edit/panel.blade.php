<style>
.wf-step-list { position: relative; padding-left: 24px; }
.wf-step-card { position: relative; margin-bottom: 0; cursor: grab; }
.wf-step-card.dragging { opacity: 0.5; }
.wf-step-card.drag-over { border-top: 3px solid var(--tblr-primary); }
.wf-connector { width: 2px; height: 24px; background: var(--tblr-border-color); margin-left: 20px; }
.wf-step-number {
    position: absolute; left: -24px; top: 14px;
    width: 24px; height: 24px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.7rem; font-weight: 700; color: #fff;
}
.wf-step-number.action { background: var(--tblr-primary); }
.wf-step-number.condition { background: var(--tblr-warning); }
.wf-step-number.delay { background: var(--tblr-info); }
.wf-type-icon { width: 20px; height: 20px; vertical-align: middle; }
.wf-condition-branches { display: flex; gap: 1rem; margin-top: 0.5rem; }
.wf-condition-branches .badge { font-size: 0.7rem; }
</style>