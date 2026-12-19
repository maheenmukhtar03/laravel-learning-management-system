{{-- <div class="modal mymodal fade" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    @if ($modalId)
                        {!! config('constants.modal_title.'.$modalId) !!}
                    @endif
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @if ($modalId === 'create_event')
                @include('modals.includes.createEventForm')
            @endif
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="ajaxsub('{{$modalId}}')">Submit</button>
                <a href="#" class="btn btn-primary" data-dismiss="modal">Cancel</a>
            </div>
        </div>
    </div>
</div> --}}
