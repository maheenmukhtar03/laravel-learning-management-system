@extends('layouts.master')
@section('head')
    <title>Example formBuilder</title>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h1>{{ Arr::get($formBuilder,"name") }}</h1>
            <form method="POST" action="{{  route('save.form.transaction') }}">
                @csrf
                <input type="number" id="form_id" name="form_id" hidden/>
                <div id="fb-reader"></div>
                <input type="submit" value="Save" class="btn btn-success" />
            </form>
        </div>
    </div>

    <script src="{{ URL::asset('assets/form-builder/form-jquery-ui.min.js') }}"></script>
    <script src="{{ URL::asset('assets/form-builder/form-render.min.js') }}"></script>
    <script>
        $(function() {
            $(".loader").show();
            $.ajax({
                type: 'get',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token')
                },
                url: '{{ route("get.form.builder") }}',
                data: {
                    'id': '{{ $id }}'
                },
                success: function(response) {
                    
                    if(response)
                    {
                        $("#form_id").val(response.id);
                        $('#fb-reader').formRender({
                            formData: response.content
                        });
                        $(".loader").hide();
                    }
                    else
                    {
                        location.href = '{{route("form.builder")}}';
                        $(".loader").hide();
                    }
                },
                error: function(xhr) {
                    $(".loader").hide();
                }
            });
        });
    </script>
@endsection
