@extends('layouts.master')
@section('head')
    <title>Responses</title>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @if(isset($formBuilder))
                
                <div class="d-flex justify-content-between ">

                    <div class="filters-forms col-lg-3">
                        <h1>{{ Arr::get($formBuilder, 'name') }} </h1>
                    </div>  

                    <div class="export-records-btns d-flex justify-content-end">
                        <div class="d-flex flex-column">
                            <div class="action-btns">
                            <button onclick='exportFormBuilderResponse()' type="button" class="btn bg-transparent p-0"><i class="fa fa-file-export"></i><span> Export </span></button>
                              

                            </div>
                        </div>
                    </div>

                </div>
            
                <table class="table table-striped">
                    <tr>
                        @if(!empty($labels))
                            @foreach($labels as $row )
                                <td>{{$row}}</td>
                            @endforeach                        
                        @endif   
                    </tr>
                        @if(!$formData->isEmpty())
                            @foreach($formData as $formRow )
                                <tr>
                                    @if(!empty(Arr::get($formRow, 'form')))
                                        @foreach($labels as $key=>$row )
                                            
                                                @if(!empty(Arr::get($formRow, 'form')[$key]))  
                                                <td>{{Arr::get($formRow, 'form')[$key]}} </td>
                                                @endif
                                            
                                        @endforeach  
                                    @endif
                                </tr>
                            @endforeach   
                        @else
                        <tr>
                            <td align="center" colspan= @if(!empty($labels)) "{{count($labels)}}" @else 0 @endif>No Record Found</td>
                        </tr>    
                        @endif
                    
                    
                </table>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-center">
    {{ $formData->links() }}
</div>

<script>
    function exportFormBuilderResponse()
    {
        $(".loader").show();
      
        let url = "{{ route('export.form.builder.response',[$formBuilder->id]) }}";
        
        window.location = url;
        $(".loader").hide();
    }
</script>
@endsection
