    });

    stepList.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        var card = e.target.closest('.wf-step-card');
        if (card && card !== dragItem) {
            document.querySelectorAll('.wf-step-card').forEach(function(c) { c.classList.remove('drag-over'); });
            card.classList.add('drag-over');
        }
    });

    stepList.addEventListener('dragleave', function(e) {
        var card = e.target.closest('.wf-step-card');
        if (card) card.classList.remove('drag-over');
    });

    stepList.addEventListener('drop', function(e) {
        e.preventDefault();
        var targetCard = e.target.closest('.wf-step-card');
        if (!targetCard || !dragItem || targetCard === dragItem) return;

        // Reorder in DOM
        var cards = Array.from(stepList.querySelectorAll('.wf-step-card'));
        var dragIndex = cards.indexOf(dragItem);
        var targetIndex = cards.indexOf(targetCard);

        if (dragIndex < targetIndex) {
            targetCard.parentNode.insertBefore(dragItem, targetCard.nextSibling);
        } else {
            targetCard.parentNode.insertBefore(dragItem, targetCard);
        }

        // Build new order array
        var newOrder = [];
        stepList.querySelectorAll('.wf-step-card').forEach(function(card) {
            newOrder.push(parseInt(card.dataset.stepId));
        });

        // Update step numbers visually
        stepList.querySelectorAll('.wf-step-card').forEach(function(card, i) {
            var numEl = card.querySelector('.wf-step-number');
            if (numEl) numEl.textContent = i + 1;
        });

        // Rebuild connectors
        var connectors = stepList.querySelectorAll('.wf-connector');
        connectors.forEach(function(c) { c.remove(); });
        var allCards = stepList.querySelectorAll('.wf-step-card');
        allCards.forEach(function(card, i) {
            if (i < allCards.length - 1) {
                var connector = document.createElement('div');
                connector.className = 'wf-connector';
                card.after(connector);
            }
        });

        // Send reorder to server
        fetch(baseUrl + '/' + workflowId + '/reorder', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ order: newOrder })
        });
    });
})();
