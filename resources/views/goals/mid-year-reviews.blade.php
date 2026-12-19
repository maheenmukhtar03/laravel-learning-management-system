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
        @if(count($midYearReviews)>0)
            @foreach($midYearReviews as $midYearReview)
                <tr>
                    <td>{{ $midYearReview->title }}</td>
                    <td>{{ $midYearReview->employee_name }}</td>
                    <td>{{ $midYearReview->employee_code }}</td>

                    <td>
                        <a href="{{route('mid.year.review.create', ['employeeId' => $midYearReview->user_id])}}" class=""><i class="fa fa-eye text-dark"></i></a>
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