<div class="modal fade" id="businessreq" tabindex="-1" role="dialog" aria-labelledby="BusinessReqLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="BusinessReqLabel">Request For Business Trip</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="businesstriprequest">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="empID">Employee ID</label>
                            <input type="text" class="form-control" id="empID">
                        </div>
                        <div class="form-group">
                            <label for="leavecode">Leave Code</label>
                            <select class="form-control" id="leavecode">
                                <option value="annual">Annual Leave</option>
                                <option value="casual">Casual Leave</option>
                                <option value="cpl">CPL Leave</option>
                                <option value="hajj">Hajj Leave</option>
                                <option value="maternity">Maternity Leave</option>
                                <option value="sick">Sick Leave</option>
                                <option value="specialleave">Special Leave</option>
                                <option value="specialoff">Special Off Day</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="leavecode">Leave Code</label>
                            <select class="form-control" id="leavecategory">
                                <option value="full">FullLeave</option>
                                <option value="half">HalfLeave</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reqdate">Request Date</label>
                            <input type="text" disabled="disabled" class="form-control" value="<?php echo date('m-d-Y'); ?>"
                                id="reqdate" />
                        </div>
                        <div class="form-group">
                            <label for="leavestardate">Leave Start Date</label>
                            <input type="date" class="form-control" id="leavestartdate" />
                        </div>
                        <div class="form-group">
                            <label for="leavedays">Leave Days</label>
                            <input type="text" class="form-control" id="leavedays" />
                        </div>
                        <div class="form-group">
                            <label for="leaveenddate">Leave End Date</label>
                            <input type="date" class="form-control" id="leaveenddate" />
                        </div>
                        <div class="form-group">
                            <label for="reason">Reason</label>
                            <input type="textarea" class="form-control" id="reason" />
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <a href="{{ url('home') }}" class="btn btn-primary">Create</a>
                <a href="{{ url('home') }}" class="btn btn-primary">Create and Submit</a>
                <a href="{{ url('home') }}" class="btn btn-primary" data-dismiss="modal">Cancel</a>
            </div>
        </div>
    </div>
</div>
</div>
</form>
