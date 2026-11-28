(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        const dismissButton = event.target.closest('.swm-welcome__dismiss');

        if (!dismissButton) {
            return;
        }

        const messagediv = dismissButton.closest('.swm-message');

        if (messagediv) {
            messagediv.remove();
        }
    });
})();