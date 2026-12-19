@extends('layouts.master')
@section('title', 'Employee Feedback')
@section('content')
<div class="container-feedback">
    <h5>Feedbacks submitted for this event:</h5>
    <table class="table-feedback">
        <thead>
            <tr>
                <th class="th-feedback">Employee Code</th>
                <th class="th-feedback">Employee Name</th>
                <th class="th-feedback">Feedback Question</th>
                <th class="th-feedback">Feedback Answer</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty(count($employee_feedback)))
                @foreach($employee_feedback as $feedback)
                    <tr>
                        <td class="td-feedback">
                            {{ $feedback->employeecode }}
                        </td>
                        <td class="td-feedback">
                            {{ $feedback->username }}
                        </td>
                        <td class="td-feedback">
                            {{ $feedback->question }}
                        </td>
                        <td class="td-feedback">
                            {{ $feedback->answer }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="td-feedback" colspan="4" style="text-align: center">!!No Record Found!!</td>
                </tr>
            @endif
        </tbody>
    </table>    
</div>

<div class="d-flex justify-content-center">
    {{ $employee_feedback->links() }}
</div>
@endsection