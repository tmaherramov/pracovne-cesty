(function () {
    const IBAN_SELECTOR = 'input[name="iban"], input[name="organiser_iban"]';

    function stripWhitespace(input) {
        const value = input.value;
        if (!/\s/.test(value)) {
            return;
        }

        const start = input.selectionStart;
        const removedBeforeCursor = start !== null
            ? (value.slice(0, start).match(/\s/g) || []).length
            : 0;

        input.value = value.replace(/\s+/g, '');

        if (start !== null) {
            const newPos = Math.max(0, start - removedBeforeCursor);
            input.setSelectionRange(newPos, newPos);
        }
    }

    document.addEventListener('input', function (event) {
        if (event.target.matches && event.target.matches(IBAN_SELECTOR)) {
            stripWhitespace(event.target);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll(IBAN_SELECTOR).forEach(stripWhitespace);
    });
})();
