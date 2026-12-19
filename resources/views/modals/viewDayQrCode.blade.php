<style>
    /* .modal-dialog {
      width: 100%;
      height: 100%;
    }
    
    .modal-content {
      height: auto;
      min-height: 100%;
      border-radius: 0;
    } */
.center {
    display: block;
    margin-left: auto;
    margin-right: auto;
    width: 50%;
}
    </style>
    <div class="modal mymodal fade" tabindex="-1" role="dialog" aria-labelledby="LeaveReqLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-dark">Scan QR Code for attendance</h6>
                    <button type="button" class="close text-danger" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
               
                <div class="modal-body">
                    <div class="card-body">
                        @if(!empty($eventSessionDay))
                            @if(!empty($eventSessionDay->file) && file_exists( public_path().config('constants.files.qrCode').$eventSessionDay->file) )
    
                                <img src="{{ asset(config('constants.files.qrCode').$eventSessionDay->file) }}" class="center">
                            @else 
                                <div class="center">!!No QR Code Found!! </div>
                                <form action="{{ route('regenerate.qr.code') }}" method="post" >
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />  
                                    <input type="hidden" name="event_session_id" value="{{ Arr::get($eventSessionDay,'event_session_id')}}" />  
                                    <input type="hidden" name="event_session_day_id" value="{{  Arr::get($eventSessionDay,'id') }}" />  
                               
                                    <button type="submit" autofocus class="btn btn-primary btn-block">Regenerate Qr code</button>
                                </form>
                            @endif
    
                        @endif
                        
                    </div>
                </div>
    
               
    
            </div>
        </div>
    </div>
    
    
    
    
    
    
    