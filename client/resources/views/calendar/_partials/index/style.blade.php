<style>
    .cal-dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; }
    .cal-event {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 2px 6px;
        margin-bottom: 2px;
        border-radius: 4px;
        font-size: 12px;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: background 0.15s;
    }
    .cal-event:hover { filter: brightness(0.92); }
    .cal-event-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
    .cal-event-blue { background: #e7f1fd; color: #1a56a0; }
    .cal-event-blue .cal-event-dot { background: #206bc4; }
    .cal-event-green { background: #e6f7ed; color: #1a7a32; }
    .cal-event-green .cal-event-dot { background: #2fb344; }
    .cal-event-red { background: #fce8e8; color: #b42525; }
    .cal-event-red .cal-event-dot { background: #d63939; }
    .cal-event-purple { background: #f3e8f9; color: #7c2d9e; }
    .cal-event-purple .cal-event-dot { background: #ae3ec9; }
    .cal-event-cyan { background: #e5f6f1; color: #0a7d5d; }
    .cal-event-cyan .cal-event-dot { background: #0ca678; }
    .cal-event-orange { background: #fff4e6; color: #d9480f; }
    .cal-event-orange .cal-event-dot { background: #f76707; }
    .cal-event-teal { background: #e3fafc; color: #0b7285; }
    .cal-event-teal .cal-event-dot { background: #3bc9db; }
    .cal-event-line-through { text-decoration: line-through; opacity: 0.7; }
    #cal-table td { padding: 4px 6px; }
    #cal-table .cal-day-num { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: var(--tblr-heading-color); }
    #cal-table .cal-day-today { color: var(--tblr-primary, #206bc4); }
    #cal-table .cal-day-muted { color: var(--tblr-secondary-color, #a0a5aa); opacity: 0.6; }
    .cal-more { font-size: 11px; color: var(--tblr-secondary-color, #666); cursor: pointer; padding-left: 6px; }
    .cal-more:hover { color: var(--tblr-link-color, #206bc4); }
    .cal-day-focused { outline: 2px solid var(--tblr-primary, #206bc4); outline-offset: -2px; }
    [data-bs-theme="dark"] .cal-event-blue { background: rgb(32 107 196 / 22%); color: #a9cdf8; }
    [data-bs-theme="dark"] .cal-event-green { background: rgb(47 179 68 / 20%); color: #8ee09c; }
    [data-bs-theme="dark"] .cal-event-red { background: rgb(214 57 57 / 22%); color: #f6a1a1; }
    [data-bs-theme="dark"] .cal-event-purple { background: rgb(174 62 201 / 22%); color: #dfa8ef; }
    [data-bs-theme="dark"] .cal-event-cyan { background: rgb(12 166 120 / 22%); color: #7ee3c5; }
    [data-bs-theme="dark"] .cal-event-orange { background: rgb(247 103 7 / 22%); color: #f8b482; }
    [data-bs-theme="dark"] .cal-event-teal { background: rgb(59 201 219 / 20%); color: #8de6f0; }
</style>