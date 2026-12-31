<script>
function calculateMAO() {
    const arv = parseFloat(document.getElementById('after_repair_value').value) || 0;
    const repair = parseFloat(document.getElementById('repair_estimate').value) || 0;
    const maoEl = document.getElementById('mao-display');

    if (arv && repair) {
        const mao = (arv * 0.70) - repair;
        maoEl.textContent = '{{ Fmt::currencySymbol() }}' + mao.toLocaleString('{{ Fmt::jsLocale() }}', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        maoEl.className = mao >= 0 ? 'h4 text-green' : 'h4 text-red';
    } else {
        maoEl.textContent = '{{ Fmt::currencySymbol() }}0.00';
        maoEl.className = 'h4';
    }
}

function calculateAssignmentFee() {
    const ourOffer = parseFloat(document.getElementById('our_offer').value) || 0;
    const arv = parseFloat(document.getElementById('after_repair_value').value) || 0;
    const repair = parseFloat(document.getElementById('repair_estimate').value) || 0;

    if (ourOffer && arv && repair) {
        const mao = (arv * 0.70) - repair;
        const fee = mao - ourOffer;
        const feeEl = document.getElementById('assignment-fee');
        feeEl.textContent = '{{ Fmt::currencySymbol() }}' + fee.toLocaleString('{{ Fmt::jsLocale() }}', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        feeEl.className = fee >= 0 ? 'h4 text-green' : 'h4 text-red';
    } else {
        document.getElementById('assignment-fee').textContent = '{{ Fmt::currencySymbol() }}0.00';
        document.getElementById('assignment-fee').className = 'h4';
    }
}

document.querySelectorAll('.calc-field').forEach(function(input) {
    input.addEventListener('input', function() {
        calculateMAO();
        calculateAssignmentFee();
    });
});

calculateMAO();
calculateAssignmentFee();
</script>