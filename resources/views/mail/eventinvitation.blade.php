<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Session Enrollment Notification</title>
    <style>
        /* Add CSS styles for the table */
        table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #000;
            /* Add border to the table */
        }

        /* Add CSS styles for table headers */
        th {
            border: 1px solid #000;
            /* Add border to table headers */
            padding: 8px;
            text-align: left;
        }

        /* Add CSS styles for table cells */
        td {
            border: 1px solid #000;
            /* Add border to table cells */
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Hello, {{ $username }}!</h1>

    <p>You have been successfully added for the event "<strong>{{ $eventSession->event->title }}</strong>". Here are the details:</p>

    <h2>Event Details:</h2>
    <ul>
        <li><strong>Session Name: {{ $eventSession->name }}</strong></li>
        <li><strong>Instructor: {{ $eventSession->trainer }}</strong></li>
        @if (count($eventSessionDays) === 0)
            <li><strong>Date:  {{ date('d M Y', strtotime(Arr::get($eventSession, 'start_date_time'))) }} </strong></li>
            <li><strong>Duration: 
                {{ date(config('constants.time_format'), strtotime(Arr::get($eventSession, 'start_date_time'))) }} - 
                        
                {{ Helper::getEndtime(Arr::get($eventSession, 'start_date_time'), Arr::get($eventSession, 'duration')) }}    
            </strong></li>
            <li><strong>Location: {{ $eventSession->locations->name }}</strong></li>
        @endif
    </ul>

    @if (count($eventSessionDays) > 0)
        <h2>Day Details:</h2>
        <table style="border-collapse: collapse; width: 100%;">
            <tr>
                <th>Day Name</th>
                <th>Day Date</th>
                <th>Timing</th>
                <th>Location</th>
            </tr>
            @foreach ($eventSessionDays as $day)
                <tr>
                    <td>{{ $day->name }}</td>
                    <td>
                        {{ date('d M Y', strtotime(Arr::get($day, 'start_date_time'))) }}
                    </td>
                    <td>
                        {{ date(config('constants.time_format'), strtotime(Arr::get($day, 'start_date_time'))) }} - 
                        
                        {{ Helper::getEndtime(Arr::get($day, 'start_date_time'), Arr::get($day, 'duration')) }}
                    </td>
                    <td>{{ $day->locations->name }}</td>
                </tr>
            @endforeach
        </table>
    @endif
    <p><a href="{{ route('events.detail', ['event' => $eventSession->event]) }}">Click for more details</a></p>
    <p>Thank you for your participation! We look forward to seeing you there.</p>

    <p>If you have any questions or need further information, please don't hesitate to contact us.</p>

    <p>Add a reminder to your Outlook calendar:</p>
    <a href="{{ route('sync.outlook.calendar', $outlookToken) }}">Reminder to your Outlook calendar</a>

    <p>Best regards,<br>
        Acme</p>

<img src="data:{{mime_content_type(public_path('assets/images/acme-logo.png'))}};base64,{{base64_encode(file_get_contents(public_path('assets/images/acme-logo.png')))}}" alt="Mail Logo">

</body>

</html>
