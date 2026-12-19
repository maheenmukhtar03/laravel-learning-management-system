<div class="bg-light p-4 rounded">
    <!-- <h1>Edit Event </h1>
    <div class="lead">
        Edit your event here.
    </div> -->
    <!-- <br> -->
    <form action="{{ route('events.updateEvent', ['event' => $event->id]) }}" method="POST">
        @csrf
        <div class="form-group row align-items-center">
            <label for="title" class="col-lg-2 font-weight-normal">Title <span class="text-danger"> * </span></label>
            <div class="col-lg-10">
                <input type="text" class="form-control" id="title" name="title"
                    value="@if(old('title')){{old('title')}}@elseif(empty(old('title')) && old('_token')) {{''}}@else{{Arr::get($event,'title')}}@endif" >
            </div>
            @if($errors->has('title'))
                <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('title') }}</div>
            @endif
        </div>
        <div class="form-group row align-items-center">
            <label for="trainer" class="col-lg-2 font-weight-normal">Trainer <span class="text-danger"> * </span></label>
            <div class="col-lg-10">
                <input type="text" class="form-control" id="trainer" name="trainer"
                value="@if(old('trainer')){{old('trainer')}}@elseif(empty(old('trainer')) && old('_token')) {{''}}@else{{Arr::get($event,'trainer')}}@endif" >
            </div>
            @if($errors->has('trainer'))
                <div class="col-lg-10 offset-sm-2 mt-2 text-danger">{{ $errors->first('trainer') }}</div>
            @endif
        </div>
        <div class="form-group row align-items-center">
            <label class="col-lg-2 font-weight-normal">Select a Color</label>
            <div class="col-lg-10">
                <div class="color-boxes">
                    @foreach (config('constants.colors') as $color)
                        <div class="color-box @if ($event->selectedColor == $color) selected-color-box @endif"
                            style="background-color:{{ $color }};"
                            data-color="{{ $color }}"></div>
                    @endforeach
                </div>
                <input type="hidden" id="selectedColor" name="selectedColor"
                    value="{{ $event->selectedColor }}">
            </div>
        </div>
        <div class="form-group row align-items-center">
            <label for="details" class="col-lg-2 font-weight-normal">Details <span class="text-danger"> * </span></label>
            <div class="col-lg-10">
                <textarea type="textarea" class="form-control details" id="details" name="details">@if(old('details')){{old('details')}}@elseif(empty(old('details')) && old('_token')) {{''}}@else{{Arr::get($event,'details')}}@endif</textarea>
                @if($errors->has('details'))
                    <small class="mt-2 text-danger">{{ $errors->first('details') }}</small>
                @endif
            </div>
        </div>
        <div class="form-group row align-items-center">
            <div class="offset-sm-2 col-lg-10 ">
                <a href="{{ route('events') }}" class="btn btn-sm btn-secondary"
                    style="margin-right: 10px;">Cancel</a>
                <input type="submit" class="btn btn-sm btn-secondary" value="Update"
                    style="margin-right: 20px;">
            </div>
        </div>
    </form>
</div>
<script>
    $(document).ready(function() {
        $(".details").summernote({
        height: 300,
        dialogsInBody: true,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    });
    });
</script>
<!-- <div class="container p-">
    <div class="row">
        <div class="col-md-12">
        </div>
    </div>
</div> -->

