$(document).ready(function () {
    $('#rechargeBadge').on('click', function () {
        const isEnabled = $(this).hasClass('bg-success');

        if (!isEnabled) {
            $(this).removeClass('bg-danger').addClass('bg-success').text('Auto Recharge Enabled');
        }
    });

    $('#usageDate').on('change', function () {
        // Ideally trigger AJAX to re-fetch usage stats
        alert("Date changed to " + $(this).val());
    });
});
