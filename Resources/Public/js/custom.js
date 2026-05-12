document.addEventListener('DOMContentLoaded', function () {
    var submitButton = document.getElementById('submitButton');
    if (!submitButton) return;

    var urlPattern = /^https?:\/\/[\w\-.]+/;

    function setError(id, msg) {
        var el = document.getElementById(id);
        if (el) el.textContent = msg;
    }

    submitButton.addEventListener('click', function () {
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

        if (valid) {
            var form = document.getElementById('consentmanagerForm')
                || submitButton.closest('form');
            if (form) form.submit();
        }
    });
});
