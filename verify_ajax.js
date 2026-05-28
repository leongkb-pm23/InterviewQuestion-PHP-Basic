/**
 * This file checks the input first.
 * Then it sends the username to info.php.
 */

$(document).ready(function () {
    // Run the code only after the page is fully loaded.

    /**
     * This function shows a message under the button.
     *
     * @param {string} text - Message to display.
     * @param {string} type - hint, success, or error.
     */
    function showMessage(text, type) {
        var $msg = $('#message');

        $msg
            .removeClass('hint success error')
            .addClass(type)
            .text(text)
            .stop(true, true)
            .hide()
            .fadeIn(200);
    }

    // When the button is clicked, check the input first.
    $('#btn-submit').on('click', function () {
        var username = $.trim($('#username').val());

        // If the input is empty, show error and stop.
        if (username === '') {
            showMessage('Error', 'error');
            return;
        }

        // Send the username to PHP for checking.
        $.ajax({
            url: 'info.php',
            type: 'POST',
            data: { username: username },
            success: function (response) {
                var result = $.trim(response);

                // Show message based on the result from PHP.
                if (result === 'Verified') {
                    showMessage('Verified', 'success');
                } else {
                    showMessage('Error', 'error');
                }
            },
            error: function () {
                // Show error if the request cannot be completed.
                showMessage('Error', 'error');
            }
        });
    });

    // Press Enter to do the same thing as clicking the button.
    $('#username').on('keypress', function (e) {
        if (e.which === 13) {
            $('#btn-submit').trigger('click');
        }
    });
});
