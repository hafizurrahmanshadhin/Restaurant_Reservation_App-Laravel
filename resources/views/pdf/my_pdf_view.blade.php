<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .information-container {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
        }

        p {
            /* margin-bottom: 16px; */
            font-weight: 500;
            color: #8D8D8D;
            margin: 0;
            padding: 0;
        }

        .side-by-side-container {
            display: flex !important;
            align-items: center;
        }


        .side-by-side-container img {
            margin-right: 10px;
            /* Adjust the margin as needed for spacing between image and text */
        }

        h3 {
            font-weight: 600;
            color: #141414;
            font-size: 18px;
            margin: 20px 0px;
            padding: 0;
        }

        h5 {
            margin: 0;
            padding: 0;
            font-weight: 600;
            color: #141414;
            font-size: 14px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .col-md-8 {
            width: 70%;
        }
        .col-md-4{
            width: 25%;
        }
        .col-md-4 svg {
            margin-top: 20px;
            width: 100px;
            height: 100px;
        }
    </style>
</head>

<body>

    <div class="information-container">
        <img style="display: block; margin: auto; height: 148px; width: 100%; border-radius: 8px;"
            src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents($event->event_image)) }}" alt="">

        <div class="row">
            <div class="col-md-8">
                <h2 style="font-weight: 600; color: #141414; text-transform: capitalize">{{ $event->event_name }}</h2>
                <h3>Event Information</h3>
                <div class="side-by-side-container">
                    <img src="{{ asset('/pdfIcon/location.png') }}" alt="">
                    <p>Location: {{ $event->location_city }}</p>
                </div>
            </div>
            <div class="col-md-4" style="padding: 20px 0">
                {!! $qrcode !!}
            </div>
        </div>

        {{-- data and time  --}}
        @php
            $date = \Carbon\Carbon::parse($event->event_date);
        @endphp
        <div style="margin-top: 5px" class="side-by-side-container">
            <img src="{{ asset('/pdfIcon/calendar.png') }}" alt="">
            <p>Date and Time: {{ $date->isToday() ? 'Today' : $date->format('l, F j, Y') }},
                {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</p>
        </div>

        <h3>Personal Information</h3>
        <div style="margin: 10px 0px">
            <h5>Name</h5>
            <p>{{ $user->first_name }}</p>
        </div>

        <div style="margin: 10px 0px">
            <h5>Age</h5>
            <p>{{ $user->age }} Years</p>
        </div>

        <div style="margin: 10px 0px">
            <h5>Gender</h5>
            <p>{{ $user->gender }}</p>
        </div>

        <div style="margin: 10px 0px">
            <h5>Contact No</h5>
            <p>{{ $user->phone_number }}</p>
        </div>

        <h3>Booking Identity</h3>
        <h5>ID CODE: {{ $idCode }}</h5>
    </div>

</body>

</html>
