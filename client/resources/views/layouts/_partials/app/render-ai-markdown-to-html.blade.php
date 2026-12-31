<script>
    // Render AI markdown to HTML — shared across all AI output areas
    window.renderAiMarkdown = function(text) {
        if (!text) return '';
        // Escape HTML entities first
        var div = document.createElement('div');
        div.textContent = text;
        var s = div.innerHTML;
        // Headers: **Header:** at line start → bold header
        s = s.replace(/^(\*\*[^*]+\*\*:?)\s*$/gm, function(m, h) {
            var inner = h.replace(/^\*\*|\*\*:?$/g, '');
            return '<strong class="d-block mt-3 mb-1" style="font-size:1.05em;">' + inner + '</strong>';
        });
        // Bold: **text**
        s = s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        // Italic: *text*
        s = s.replace(/(?<!\*)\*([^*]+)\*(?!\*)/g, '<em>$1</em>');
        // Bullet list items: lines starting with - or *
        s = s.replace(/^[\s]*[-*]\s+(.+)$/gm, '<li style="margin-left:1rem;margin-bottom:0.25rem;">$1</li>');
        // Numbered list items: 1. text
        s = s.replace(/^[\s]*\d+\.\s+(.+)$/gm, '<li style="margin-left:1rem;margin-bottom:0.25rem;">$1</li>');
        // Wrap consecutive <li> in <ul>
        s = s.replace(/((?:<li[^>]*>.*?<\/li>\s*)+)/g, '<ul style="list-style:none;padding-left:0;margin:0.25rem 0;">$1</ul>');
        // Line breaks for remaining newlines (but not inside tags)
        s = s.replace(/\n/g, '<br>');
        // Clean up excessive <br> next to block elements
        s = s.replace(/<br>\s*(<strong class="d-block)/g, '$1');
        s = s.replace(/<br>\s*(<ul)/g, '$1');
        s = s.replace(/(<\/ul>)\s*<br>/g, '$1');
        return s;
    };

    // Recently viewed — defined in <head> so it's available to all page scripts
    window.trackRecentlyViewed = function(type, id, name, url) {
        var KEY = 'rrrgroupcrm_recently_viewed';
        var items = [];
        try { items = JSON.parse(localStorage.getItem(KEY)) || []; } catch(e) {}
        items = items.filter(function(i) { return !(i.type === type && i.id === id); });
        items.unshift({ type: type, id: id, name: name, url: url, time: Date.now() });
        if (items.length > 8) items = items.slice(0, 8);
        localStorage.setItem(KEY, JSON.stringify(items));
        // Live-update the dropdown if already rendered
        window._refreshRecentlyViewed && window._refreshRecentlyViewed();
    };
    </script>