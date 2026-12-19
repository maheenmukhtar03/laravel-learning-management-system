<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">Goal Title</th>
            <th scope="col">Start Date</th>
            <th scope="col">End Date</th>
            <th scope="col">Created By</th>
            <th scope="col" width="1%" colspan="1">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($goalObjectivesById as $goalObjective)
            <tr>
                <td>{{ $goalObjective->title }}</td>
                <td>{{ $goalObjective->start_date }}</td>
                <td>{{ $goalObjective->end_date }}</td>
                <td>{{ $goalObjective->user->name }}</td>
                <td>
                    <a href="{{route('hod.goal.approval.form', ['goalObjectiveId' => $goalObjective->id])}}" class=""><i class="fa fa-eye text-dark"></i></a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>