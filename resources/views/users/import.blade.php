@extends('layouts.master')

@section('content')

<div class="bg-light p-4 rounded">
    <h1>Add/Update Users</h1>
    <div class="lead">
       Upload Excel/CSV
    </div>
    <div class="container mt-4">
        <form id="importForm" action="{{ route('data.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <div class="row">
                    <div class="col-sm-6">
                        <input type="file" name="file" id="file" class="form-control" required>
                    </div>
                    <div class="col-sm-6 text-right">
                        <button type="submit" class="btn btn-secondary btn-sm">Import File</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        // When the form is submitted
        $('#importForm').on('submit', function (event) {
            event.preventDefault();  // Prevent default form submission

            // Show the loader while the request is being processed
            $(".loader").show();

            // Disable the submit button to prevent multiple submissions
            $('#submit').prop('disabled', true);

            // Create a new FormData object
            var formData = new FormData(this);

            // Make the AJAX request
            $.ajax({
                url: $(this).attr('action'),  // Form action URL
                type: 'POST',  // Form method
                data: formData,  // Data to be sent
                processData: false,  // Don't process the data
                contentType: false,  // Don't set content type (necessary for file upload)
                success: function(response) {
                    // Handle the successful response
                    toastr.success(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    // Hide the loader
                    $(".loader").hide();
                    // Enable the submit button again
                    $('#submit').prop('disabled', false);
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    toastr.error(error);
                        setTimeout(() => {
                            window.location.reload();
                        }, 3000);
                    // Hide the loader
                    $(".loader").hide();
                    // Enable the submit button again
                    $('#submit').prop('disabled', false);
                }
            });
        });
    });
</script>
        
@endsection