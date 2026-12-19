@if(Session::get('success', false))
<script>
    toastr.options = 
                    {
                        "closeButton": true,   
                        "timeOut": "3000",     
                        "extendedTimeOut": "1000", 
                        "progressBar": true,   
                        "positionClass": "toast-top-right", 
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
                    };
    toastr.success("{{ Session::get('success') }}");
</script>    
@endif

@error('error')
<script>
    toastr.error("{{$message}}");
</script>  
@enderror