<style>
.mode-card {
    transition: border-color 0.15s, box-shadow 0.15s;
    border: 2px solid transparent;
}
.mode-card.active {
    border-color: var(--tblr-primary);
    box-shadow: 0 0 0 1px var(--tblr-primary);
}
.mode-card:hover:not(.active) {
    border-color: #c8d3e0;
}
.install-action-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(2px);
    z-index: 2500;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}
.install-action-overlay__panel {
    width: min(520px, 100%);
    background: #fff;
    border-radius: 18px;
    padding: 28px 24px;
    box-shadow: 0 28px 80px rgba(15, 23, 42, 0.25);
    text-align: center;
}
</style>