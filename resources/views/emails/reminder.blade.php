<!DOCTYPE html>
<html>

<head>
    <title>Reminder Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .container {
            background-color: #fff;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 24px;
            margin: 0 0 20px;
            color: #333;
        }

        p {
            font-size: 16px;
            margin: 0 0 10px;
            color: #555;
        }

        .event-details {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .event-details h2 {
            font-size: 20px;
            color: #333;
            margin: 0 0 10px;
        }

        .event-details p {
            font-size: 16px;
            color: #555;
            margin: 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 10px;
            text-align: left;
        }

        .table th {
            background-color: #f5f5f5;
        }

        .table td {
            background-color: #fff;
        }

        .reminder-message {
            background-color: #e1f7d5;
            padding: 10px;
            border-radius: 5px;
        }

        .reminder-message p {
            font-size: 18px;
            color: #007f00;
            margin: 0;
        }

        .thank-you {
            background-color: #ffeeaa;
            padding: 10px;
            border-radius: 5px;
        }

        .thank-you p {
            font-size: 18px;
            color: #444;
            margin: 0;
        }
    </style>
</head>



<body>
    <div class="container">
        <h1>Reminder for Event</h1>
        <div class="reminder-message">
            <p>Hello, {{ Arr::get($dataArray, 'name') }} your event session is going to start in {{config('constants.event_reminder_time')}} minutes. Please be prepared and
                make your way to the location. Enjoy the event!</p>
        </div>
        <div class="event-details">
            <h2>Event: {{ Arr::get($dataArray, 'eventName') }}</h2>
            <p>Session: {{ Arr::get($dataArray, 'eventSessionName') }}</p>
            @if(Arr::get($dataArray, 'eventSessionDaysExist') == 0)
                <p>Date: {{ \Carbon\Carbon::parse(Arr::get($dataArray, 'startDateTime'))->format('M d, Y') }}</p>
                <p>Timing:
                    <?php
                    $startTimeFormatted = \Carbon\Carbon::parse(Arr::get($dataArray, 'startDateTime'))->format('h:ia');
                    $durationParts = explode(':', Arr::get($dataArray, 'eventSessionDuration'));
                    $durationHours = (int) $durationParts[0];
                    $durationMinutes = (int) $durationParts[1];
                    $endDateTime = \Carbon\Carbon::parse(Arr::get($dataArray, 'startDateTime'))
                        ->addHours($durationHours)
                        ->addMinutes($durationMinutes);
                    $endTimeFormatted = $endDateTime->format('h:ia');
                    echo $startTimeFormatted . ' to ' . $endTimeFormatted;
                    ?>
                </p>
                <p>Location: {{ Arr::get($dataArray, 'eventSessionLocation') }}</p>
            @elseif(Arr::get($dataArray, 'eventSessionDaysExist') == 1)
                <!-- Calculate start and end time based on start time and duration for session days -->
                <?php
                $startDateTime = \Carbon\Carbon::parse(Arr::get($dataArray, 'startDateTime'));
                $durationParts = explode(':', Arr::get($dataArray, 'eventSessionDayDuration'));
                $durationHours = (int) $durationParts[0];
                $durationMinutes = (int) $durationParts[1];
                $endDateTime = $startDateTime
                    ->copy()
                    ->addHours($durationHours)
                    ->addMinutes($durationMinutes);
                ?>
                <table class="table">
                    <tr>
                        <th>Day Name</th>
                        <th>Day Date</th>
                        <th>Timing</th>
                        <th>Location</th>
                    </tr>
                    <!-- Display day information with calculated start and end time and am/pm designation -->
                    <tr>
                        <td>{{ Arr::get($dataArray, 'eventSessionDayName') }}</td>
                        <td>{{ $startDateTime->format('M d, Y') }}</td>
                        <td>
                            <?php
                            $startTimeFormatted = $startDateTime->format('h:ia');
                            $endTimeFormatted = $endDateTime->format('h:ia');
                            echo $startTimeFormatted . ' to ' . $endTimeFormatted;
                            ?>
                        </td>
                        <td>{{ Arr::get($dataArray, 'eventSessionDayLocation') }}</td>
                    </tr>
                </table>
            @endif
        </div>

        <div class="thank-you">
            <p>Thank you for participating! We look forward to seeing you at the event.</p>
        </div>
    </div>
</body>


</html>
