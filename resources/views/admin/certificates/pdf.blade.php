
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 297mm;
            height: 210mm;
            margin: 0;
            padding: 0;
        }

        .certificate-page {
            position: relative;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
        }

        /* Original certificate background */
        .certificate-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: 1;
        }

         .approvel{
            position: absolute;
            z-index: 2;
            top: 20mm;
            left: -45mm;
            width: 257mm;
            letter-spacing: 1px;
            line-height: 1.5; 
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }

        /* Student name */
        .student-name {
            position: absolute;
            z-index: 2;

            /* Adjust these values to match your original template */
            top: 108mm;
            left: 20mm;
            width: 257mm;

            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 16pt;
            font-weight: bold;
            color: #010618;
        }

        /* Course name - optional */
        .course-name {
            position: absolute;
            z-index: 2;
            top: 68mm;
            left: 20mm;
            width: 257mm;
            font-weight: 800;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 20pt;
            color: #000;
        }

        .course-para-1{
            position: absolute;
            z-index: 2;
            top: 97mm;
            left: 20mm;
            width: 257mm;
            letter-spacing: 1px;
            font-weight: 600;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            color: #333333;
        }

        .course-para-2{
            position: absolute;
            z-index: 2;
            top: 130mm;
            left: 90mm;
            width: 130mm;
            letter-spacing: 1px;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }

        .passport-number{
            position: absolute;
            z-index: 2;
            top: 117mm;
            left: 68mm;
            width: 257mm;

            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            color: #333333;
        }

        /* Completion date - optional */
        .completion-date {
            position: absolute;
            z-index: 2;
            top: 151mm;
            left: 0mm;
            width: 257mm;

            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            color: #333333;
        }
        .date-of-birth{
            position: absolute;
            z-index: 2;
            top: 117mm;
            left: -40mm;
            width: 257mm;

            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 13pt;
            color: #333333;
        }

         .from-date {
            position: absolute;
            z-index: 2;
            top: 142mm;
            left: 15mm;
            width: 257mm;
            letter-spacing: 1px;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #333333;
        }

        .to-date {
            position: absolute;
            z-index: 2;
            top: 142mm;
            left: 33mm;
            width: 257mm;

            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #333333;
        }

        .sign1{
            position: absolute;
            z-index: 2;
            bottom: 42mm;
            left: -45mm;
            width: 257mm;
            letter-spacing: 1px;
            line-height: 1.5; 
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }

        .sign2{
            position: absolute;
            z-index: 2;
            bottom: 42mm;
            left: 20mm;
            width: 257mm;
            line-height: 1.5; 
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }

        .sign3{
            position: absolute;
            z-index: 2;
            bottom: 42mm;
            left: 72mm;
            width: 257mm;
            letter-spacing: 1px;
            line-height: 1.5; 
            text-align: center;
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }

        /* Certificate number - optional */
        .certificate-number {
            position: absolute;
            z-index: 2;
            bottom: 26mm;
            right: 80mm;

            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            color: #333333;
        }


        .date-issued {
            position: absolute;
            z-index: 2;
            bottom: 26mm;
            left: 50mm;

            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            color: #333333;
        }
        .profile-photo {
            position: fixed;
            z-index: 2;
            border: 1px solid #000;
            top: 85mm;
            left: 23mm;
            width: 115px;
            height: 158px;
            object-fit: cover;  
        }

        .qr-image{
            position: fixed;
            z-index: 2;
            border: 1px solid #000;
            top: 100mm;
            right: 22mm;
            width: 100px;
            height: 100px;
            object-fit: cover;  
        }
    </style>
</head>

<body>

@php
    $backgroundPath = public_path('public/images/certificate_template.png');
    $backgroundImage = 'file://' . str_replace('\\', '/', $backgroundPath);
@endphp

<div class="certificate-page">

    {{-- Original A4 certificate background --}}
    <img
        src="{{ public_path('images/certificate_template.png') }}"
        class="certificate-background"
    >

    <div class="approvel">
        <p style="line-height: 1.5;">College Approval  No : MSS/02/2026/018</p>
        <p style="line-height: 1.5;">Course Approval  No  : PS/COOK/OC9/2026/018</p>
       
    </div>

    {{-- Student Name --}}
    <div class="student-name">
        {{ $certificate->student_name }}
    </div>

     {{-- From Date --}}
    <div class="date-of-birth">
       <strong>Date of Birth:</strong> {{ $date_of_birth
            ? \Carbon\Carbon::parse($date_of_birth)->format('d-M-Y')
            : '' }}
    </div>

    <div class="passport-number">
        <strong>Holder of PP No:</strong> {{ $certificate->enrollment->student->passport_no }}
    </div>

    <div class="profile-photo">
        @if ($certificate->profile_photo)
            <img src="{{ public_path('images/profile/'. $certificate->profile_photo) }}" alt="Profile Photo" class="profile-photo">
        @else
            <img src="{{ public_path('images/profile/SN0005.jpeg') }}" alt="Default Profile Photo" class="profile-photo">
        @endif
    </div>

    <div class="qr-image">
        @if ($qr_code)
            <img src="{{ $qr_code }}" alt="QR Code" class="qr-image">
        @else
            <img src="{{ public_path('images/qr_codes/default_qr.png') }}" alt="Default QR Code" class="qr-image">
        @endif

    </div>

    {{-- Course Name --}}
    <div class="course-name">
        {{ $certificate->course_name }} CERTIFICATE OF TRAINING </br>in </br>SHIP’S COOK TRAINING COURSE
    </div>
    <div class="course-para-1">
    This cerfiticate is issued to
    </div>
    <div class="course-para-2">
    This  Training Course Complies with the provisions of </br> Paragraph. 4 of the standards A 3.2 of MLC 2006
    </div>

    {{-- Completion Date --}}
    <div class="completion-date">
        {{ $certificate->completion_date
            ? \Carbon\Carbon::parse($certificate->completion_date)->format('d-M-Y')
            : '' }}
    </div>

    {{-- From Date --}}
    <div class="from-date">
        Training Programme held from :           
       <span style="margin-left: 220px;">{{ $certificate->from_date
            ? \Carbon\Carbon::parse($certificate->from_date)->format('d-M-Y')
            : '' }}</span> 
    </div>

    {{-- To Date --}}
    <div class="to-date">
      <span style="margin-left: 100px; margin-right: 100px;">to:</span> {{ $certificate->to_date
            ? \Carbon\Carbon::parse($certificate->to_date)->format('d-M-Y')
            : '' }}                        <strong style="margin-left: 180px;">(726 HRS)</strong>
    </div>

    <div class="sign1">
        <p style="line-height: 1.5;">.................................................</p>
        <strong>Head of Academics</strong>
    </div>

    <div class="sign2">
        <p style="line-height: 1.5;">................................</p>
        <strong>Managing Director / Director</strong>
    </div>

    <div class="sign3">
        <p style="line-height: 1.5;">...............................</p>
        <strong>Signature of the Holder</strong>
    </div>

    {{-- Certificate Number --}}
    <div class="certificate-number">
        {{ $certificate->certificate_no }}
    </div>

    <div class="certificate-number">
        Issuing Authority Serial No : QIC/PS/COOK/MLC/726/{{ $certificate->certificate_no }}
    </div>

    {{-- Date Issued --}}
    <div class="date-issued"> Date of Issue :
        {{ $certificate->issue_date
            ? \Carbon\Carbon::parse($certificate->issue_date)->format('d/m/Y')
            : '' }}
    </div>
</div>

</body>
</html>
