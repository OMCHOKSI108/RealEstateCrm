<style>
    #map-container {
        position: relative;
        height: 640px;
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--tblr-border-color, #e6e8e9);
    }
    #cluster-map {
        height: 100%;
        width: 100%;
        z-index: 1;
    }
    .map-spinner-overlay {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.9);
        padding: 6px 14px;
        border-radius: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        display: none;
        align-items: center;
        gap: 8px;
        font-size: 0.825rem;
        font-weight: 500;
    }
    .cluster-marker-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #ffffff;
        font-weight: 700;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        border: 2px solid #ffffff;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .cluster-marker-icon:hover {
        transform: scale(1.12);
        box-shadow: 0 6px 16px rgba(0,0,0,0.35);
        z-index: 1000 !important;
    }
    .cluster-sm {
        background: linear-gradient(135deg, #206bc4, #4299e1);
        font-size: 11px;
    }
    .cluster-md {
        background: linear-gradient(135deg, #0ca678, #2fb344);
        font-size: 13px;
    }
    .cluster-lg {
        background: linear-gradient(135deg, #f59f00, #ff922b);
        font-size: 14px;
    }
    .cluster-xl {
        background: linear-gradient(135deg, #d63939, #f03e3e);
        font-size: 15px;
    }
    .client-single-marker {
        background: linear-gradient(135deg, #7952b3, #ae3ec9);
        border: 2px solid #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
        cursor: pointer;
    }
    .map-legend {
        background: rgba(255, 255, 255, 0.95);
        padding: 10px 14px;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        font-size: 0.75rem;
        line-height: 1.5;
    }
    .map-legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }
    .map-legend-color {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1px solid #fff;
    }
</style>