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
            border-left: 4px solid #28a745;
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
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .reminders {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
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
        <h2>🎉 USIU Transport System</h2>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $student_name }}</strong>,</p>

        <p>Your transport booking has been <span class="status">APPROVED ✅</span></p>

        <div class="details-box">
            <h3 style="margin-top: 0; color: #002855;">BOOKING DETAILS</h3>
            
            <div class="detail-row">
                <span class="label">Booking Reference:</span> #{{ $booking_id }}
            </div>

            <hr style="border: none; border-top: 1px solid #eee; margin: 15px 0;">

            <h4 style="color: #002855;">TRIP INFORMATION</h4>
            
            <div class="detail-row">
                <span class="label">Date:</span> {{ $trip_date }}
            </div>
            <div class="detail-row">
                <span class="label">Departure Time:</span> {{ $departure_time }}
            </div>
            <div class="detail-row">
                <span class="label">Vehicle:</span> {{ $vehicle_number }} ({{ $vehicle_type }})
            </div>
            <div class="detail-row">
                <span class="label">Seat Number:</span> {{ $seat_number }}
            </div>

            <hr style="border: none; border-top: 1px solid #eee; margin: 15px 0;">

            <h4 style="color: #002855;">ROUTE</h4>
            
            <div class="detail-row">
                <span class="label">Trip Type:</span> {{ $trip_type === 'from_school' ? 'From School' : 'To School' }}
            </div>
            
            @if($pickup_location)
            <div class="detail-row">
                <span class="label">Pickup Location:</span> {{ $pickup_location }}
            </div>
            @endif

            @if($destination)
            <div class="detail-row">
                <span class="label">Destination:</span> {{ $destination }}
            </div>
            @endif
        </div>

        <div class="reminders">
            <h4 style="margin-top: 0;">⚠️ IMPORTANT REMINDERS</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Arrive <strong>10 minutes before</strong> departure time</li>
                <li>Carry your <strong>student ID</strong> for verification</li>
                <li>Your seat is reserved and cannot be changed</li>
            </ul>
        </div>

        <p style="margin-top: 20px;">
            Need to cancel? Log in to the system at least 2 hours before departure.
        </p>

        <p>
            Questions? Contact the transport office at 
            <a href="mailto:transport@usiu.ac.ke" style="color: #002855;">transport@usiu.ac.ke</a>
        </p>

        <p style="margin-top: 30px; color: #002855; font-weight: bold;">
            Safe travels! 🚌
        </p>
    </div>

    <div class="footer">
        <p><strong>USIU Transport System</strong></p>
        <p>This is an automated email. Please do not reply.</p>
    </div>
</body>
</html>
