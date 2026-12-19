<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Goal Title</th>
            <th scope="col">Employee Name</th>
            <th scope="col">Employee Code</th>
            <th scope="col" width="1%" colspan="3">Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($finalYearReviews)>0)
            @foreach($finalYearReviews as $finalYearReview)
                <tr>
                    <td>{{ $finalYearReview->title }}</td>
                    <td>{{ $finalYearReview->employee_name }}</td>
                    <td>{{ $finalYearReview->employee_code }}</td>
                    <td>
                        <a href="{{route('final.year.review.create', ['employeeId' => $finalYearReview->user_id])}}" class=""><i class="fa fa-eye text-dark"></i></a>
                    </td>
                    <td>
                        @if(($finalYearReview->review_status_id) == config('constants.review_status_id.hr_review_sumitted') && $isHr)
                        <a href="{{ route('review.filled', ['employeeId' => $finalYearReview->user_id]) }}?download=pdf" class="" target="_blank"><i class="fa fa-download text-dark"></i></a>  
                        @endif
                    </td>
                    {{-- <td>
                        {!! Form::open(['method' => 'DELETE','route' => ['goals.destroy', $tasks->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()']) !!}
                        {!! Form::button('<i class="fa fa-trash-alt text-dark"></i>', ['type' => 'submit', 'class' => 'border-0 bg-tranparent p-0'] )  !!}
                        {!! Form::close() !!}
                    </td> --}}
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="8" align="center">!!No Record Found!!</td>
            </tr>
        @endif
    </tbody>
</table>