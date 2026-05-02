<script src="<?=base_url()?>assets/js/sidebar-menu.js"></script>
    <script src="<?=base_url()?>assets/js/feather.min.js"></script>
    <script src="<?=base_url()?>assets/js/simplebar.min.js"></script>
    <script src="<?=base_url()?>assets/js/custom/custom.js"></script>


<style>
    .cls{
    position: absolute;
    background: white;
    border-radius: 40px;
    margin: -10px -10px;
    }
</style>

</body>




<link rel="stylesheet" href="https://behzadi.github.io/persianDatepicker/css/persianDatepicker-default.css" />
    <script src="https://behzadi.github.io/persianDatepicker/js/persianDatepicker.js"></script>
    <script>
        $('input[name="date_start"]').persianDatepicker();
        $('#field-insurance_expiry_date').persianDatepicker();



        // Check if from_date and to_date are set in the URL
        const urlParams = new URLSearchParams(window.location.search);
        const fromDate = urlParams.get('from_date');
        const toDate = urlParams.get('to_date');

        // Find <a class="gc-export"> and update its data-url
        if (fromDate && toDate) {
            document.querySelectorAll('a.gc-export').forEach(function(el) {
                let baseUrl = el.getAttribute('data-url') || '/Transaction';
                // Remove existing query params
                baseUrl = baseUrl.split('?')[0];
                // Add from_date and to_date to the URL
                const newUrl = `${baseUrl}?from_date=${encodeURIComponent(fromDate)}&to_date=${encodeURIComponent(toDate)}`;
                el.setAttribute('data-url', newUrl);
            });
        }


        document.querySelectorAll('a#ShowFeedback').forEach(function(el) {
            el.addEventListener('click', function(e) {
            e.preventDefault();
            const url = el.getAttribute('href');
            window.open(url, '_blank', 'width=450,height=900');
            });
        });

    </script>


</html>
