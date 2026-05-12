(function () {
    function init() {
        var form = document.getElementById('consentmanagerForm');
        if (!form) return;

        var urlPattern = /^https?:\/\/[\w\-.]+/;

        function setError(id, msg) {
            var el = document.getElementById(id);
            if (el) el.textContent = msg;
        }

        form.addEventListener('submit', function (e) {
            var cmpId = (document.getElementById('cmpId').value || '').trim();
            var cdnUrl = (document.getElementById('cdnUrl').value || '').trim();
            var deliveryUrl = (document.getElementById('deliveryUrl').value || '').trim();
            var typeInputs = document.querySelectorAll('input[name$="[type]"]');
            var typeChecked = Array.from(typeInputs).some(function (el) { return el.checked; });

            var valid = true;

            if (!typeChecked) {
                setError('typeError', 'Please select a blocking mode');
                valid = false;
            } else {
                setError('typeError', '');
            }

            if (cmpId === '') {
                setError('cmpIdError', 'Please fill out this field');
                valid = false;
            } else {
                setError('cmpIdError', '');
            }

            if (cdnUrl && !urlPattern.test(cdnUrl)) {
                setError('cdnUrlError', 'Please enter a valid URL (e.g. https://cdn.consentmanager.net)');
                valid = false;
            } else {
                setError('cdnUrlError', '');
            }

            if (deliveryUrl && !urlPattern.test(deliveryUrl)) {
                setError('deliveryUrlError', 'Please enter a valid URL (e.g. https://delivery.consentmanager.net)');
                valid = false;
            } else {
                setError('deliveryUrlError', '');
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
