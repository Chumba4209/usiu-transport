<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(to right, #002855, #ffd100);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .details-box {
            background: white;
            border-left: 4px solid #dc3545;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #002855;
        }
        .status {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .reason-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }
        .next-steps {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background: #002855;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>USIU Transport System</h2>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $student_name }}</strong>,</p>

        <p>Unfortunately, your transport booking request has been <span class="status">DECLINED ❌</span></p>

        <div class="details-box">
            <h3 style="margin-top: 0; color: #002855;">BOOKING DETAILS</h3>
            
            <div class="detail-row">
                <span class="label">Booking Reference:</span> #{{ $booking_id }}
            </div>

            <hr style="border: none; border-top: 1px solid #eee; margin: 15px 0;">

            <h4 style="color: #002855;">REQUESTED TRIP</h4>
            
            <div class="detail-row">
                <span class="label">Date:</span> {{ $trip_date }}
            </div>
            <div class="detail-row">
                <span class="label">Departure Time:</span> {{ $departure_time }}
            </div>
            <div class="detail-row">
                <span class="label">Vehicle:</span> {{ $vehicle_number }}
            </div>
            <div class="detail-row">
                <span class="label">Seat Number:</span> {{ $seat_number }}
            </div>
        </div>

        <div class="reason-box">
            <h4 style="margin-top: 0;">REASON FOR REJECTION</h4>
            <p style="margin: 5px 0;">{{ $rejection_reason }}</p>
        </div>

        <div class="next-steps">
            <h4 style="margin-top: 0; color: #17a2b8;">📝 NEXT STEPS</h4>
            <p style="margin: 10px 0;">You can book another trip by:</p>
            <ol style="margin: 10px 0; padding-left: 20px;">
                <li>Logging into the transport booking system</li>
                <li>Selecting an alternative date or time</li>
                <li>Choosing from available seats</li>
            </ol>
            
            <a href="{{ $booking_url }}" class="button">View Available Trips</a>
        </div>

        <p style="margin-top: 30px;">
            Questions? Contact the transport office at 
            <a href="mailto:transport@usiu.ac.ke" style="color: #002855;">transport@usiu.ac.ke</a>
        </p>
    </div>

    <div class="footer">
        <p><strong>USIU Transport System</strong></p>
        <p>This is an automated email. Please do not reply.</p>
    </div>
</body>
</html>
