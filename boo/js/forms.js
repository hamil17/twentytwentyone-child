(function ($) {
    $(document).ready(function () {

        // PREFIJO
        $('select[name="pais"]').change(function() {
            var selectedOption = $(this).find('option:selected');
            if (selectedOption.length && selectedOption.data('prefijo') !== undefined) {
                var prefijo = selectedOption.data('prefijo');
                
                $('input[name="prefijo"]').val(prefijo); // Update the visible, disabled input for user reference
                $('input[name="prefijo_hidden"]').val(prefijo); // Update the hidden input which will be sent in the POST request
            }
        });

        $('p.return-link-container').on('click', function(event) {
            window.history.back();
        });

        // Event listener for form submission
        $('.wpcf7-form').on('submit', function() {
            // Disable the submit button immediately when the form is submitted
            $(this).find('.wpcf7-submit').prop('disabled', true);
        });

        document.addEventListener('wpcf7submit', function(event){
            setTimeout(function() {
                $(event.target).find('.wpcf7-submit').prop('disabled', false);
            }, 5000);
            
            var status = event.detail.status;

            if(status == 'mail_sent'){
                window.location.href="/gracias/";
            }
            
        }, false );
    });    
})(jQuery);


// ----- GCLID SCRIPT (fuera del document ready) -----
function getParam(p) {
    var match = RegExp('[?&]' + p + '=([^&]*)').exec(window.location.search);
    return match && decodeURIComponent(match[1].replace(/\+/g, ' '));
}

function getExpiryRecord(value) {
    var expiryPeriod = 90 * 24 * 60 * 60 * 1000; // 90 días
    var expiryDate = new Date().getTime() + expiryPeriod;
    return {
        value: value,
        expiryDate: expiryDate
    };
}

function addGclid() {
    var gclidParam = getParam('gclid');
    var gclidFormFields = ['gclid_field', 'foobar'];
    var gclidRecord = null;
    var currGclidFormField;
    var gclsrcParam = getParam('gclsrc');
    var isGclsrcValid = !gclsrcParam || gclsrcParam.indexOf('aw') !== -1;

    gclidFormFields.forEach(function (field) {
        var el = document.getElementById(field);
        if (el) {
            currGclidFormField = el;
        }
    });

    if (gclidParam && isGclsrcValid) {
        gclidRecord = getExpiryRecord(gclidParam);
        localStorage.setItem('gclid', JSON.stringify(gclidRecord));
    }

    var gclid = gclidRecord || JSON.parse(localStorage.getItem('gclid'));
    var isGclidValid = gclid && new Date().getTime() < gclid.expiryDate;

    if (currGclidFormField && isGclidValid) {
        currGclidFormField.value = gclid.value;
    }
}

window.addEventListener('load', addGclid);
// ----- END GCLID SCRIPT -----