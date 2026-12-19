<div class="">
    <!-- <strong>© Copyright {{date('Y')}}</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 3.2.0
    </div> -->
</div>


<!-- /Forms -->
<div class="row" style="">
    <div id="modal_content"></div>
</div>

<!-- /forms -->


<script>
function modalOpenAjax(url) {
    $(".loader").show();
    $.ajax({
        url: url,
        method: "GET",
        success: function(response) {
            $('#modal_content').html(response.formContent);



            // Show the modal after loading content and initializing Select2
            $('.mymodal').modal({
                backdrop: 'static',
            })
            $(".loader").hide();
        },
        error: function(error) {
            $(".loader").hide();
            console.error("Error fetching form data: ", error);
        }
    });
}
</script>

<script src="{{ asset('assets/js/custom.js') }}"></script>