<style>
.system-action-overlay {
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

.system-action-overlay__panel {
    width: min(520px, 100%);
    background: #fff;
    border-radius: 18px;
    padding: 28px 24px;
    box-shadow: 0 28px 80px rgba(15, 23, 42, 0.25);
    text-align: center;
}

.system-action-spinner {
    display: inline-block;
    width: 2rem;
    height: 2rem;
    margin-bottom: 1rem;
    border: .25em solid #206bc4;
    border-right-color: transparent;
    border-radius: 50%;
    animation: system-overlay-spin .75s linear infinite;
}

@keyframes system-overlay-spin {
    to { transform: rotate(360deg); }
}

@media (prefers-reduced-motion: reduce) {
    .system-action-spinner {
        animation: system-overlay-spin .75s linear infinite !important;
    }
}
</style>