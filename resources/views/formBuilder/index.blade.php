@extends('layouts.master')
@section('head')
    <title>Form Builder</title>
@endsection

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div class="col-lg-9">
        <div class="overview-wrap">
            <h4 class="font-weight-normal">Forms</h4>
        </div>
    </div>
    <div class="filters-forms col-lg-3 ml-auto">
        <div class="add-records-btns d-flex justify-content-end align-items-end">
            <div class="d-flex flex-column">
                <div class="action-btns">
                    <a href="{{ route('create.form.builder') }}" class="bg-transparent btn p-0"><i class="fa fa-plus"></i> Add Forms </a>
                </div>
            </div>
        </div>
    </div> 
</div>

<div class="bg-light p-4 rounded"  style="overflow:auto;">
    <table class="table table-striped">
            
                <tr>
                    <td>Name</td>
                    <td>Action</td>
                </tr>
                @if (!$forms->isEmpty())
                        @foreach ($forms as $form)
                            <tr>
                                <td>{{ $form->name }}</td>
                                <td>
                                    <a href="#_" data-url="{{ route('read.form.builder', \Crypt::encrypt($form->id)) }}" class="copyUrl" title="Copy Url"><i class="fa fa-copy text-dark"></i></a>
                                    <a href="{{ route('response.form.builder', [$form->id])}}" title="Responses" class=""><i class="fa fa-reply text-dark"></i></a>
                                    <a href="{{ route('read.form.builder', \Crypt::encrypt($form->id)) }}"  title="view Form" class=""><i class="fa fa-eye text-dark"></i></a>
                                    <a href="{{ route('edit.form.builder', $form->id) }}" class="" title="Edit Form"><i class="fas fa-pencil-alt text-dark"></i></a>
                                    {!! Form::open(['method' => 'DELETE','title'=>"Delete Form",'route' => ['delete.form.builder', $form->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                                    {!! Form::button('<i class="fa fa-trash-alt text-dark"></i>', ['type' => 'submit', 'class' => 'border-0 bg-tranparent p-0'] )  !!}
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="2" align="center"> No forms have been created yet.</td>
                    </tr>
                    @endif
            </table>
</div>

<div class="d-flex">
    {!! $forms->links() !!}
</div>
    

<script>
       $(document).ready(function(){
            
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
        
            $(".copyUrl").click(function(){
                let url = $(this).attr('data-url');
                // Create a temporary input element
                var tempInput = $("<input>");
                
                // Append the input element to the body
                $("body").append(tempInput);
                
                // Set the value of the input to the URL
                tempInput.val(url);
                
                // Select the text in the input
                tempInput.select();
                
                // Copy the text to the clipboard
                document.execCommand("copy");
                
                // Remove the temporary input element
                tempInput.remove();
                
                toastr.success("URL copied to clipboard");
                
            });
        });
</script>
@endsection
