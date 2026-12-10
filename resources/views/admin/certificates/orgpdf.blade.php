
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>{{ $certificate->certificate_no }}</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .certificate {
            height: 515px;
            border: 8px double #183b68;
            padding: 12px;
            position: relative;
        }

        .inner-border {
            height: 100%;
            border: 1px solid #c5a45b;
            padding: 30px 45px;
            text-align: center;
            position: relative;
        }

        .institute {
            font-size: 25px;
            font-weight: bold;
            color: #183b68;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .subtitle {
            font-size: 11px;
            color: #777;
            letter-spacing: 3px;
            margin-top: 8px;
        }

        .gold-line {
            width: 180px;
            height: 2px;
            background: #c5a45b;
            margin: 17px auto;
        }

        .certificate-heading {
            font-size: 32px;
            color: #183b68;
            font-weight: bold;
            letter-spacing: 3px;
            margin-top: 22px;
        }

        .presented {
            font-size: 14px;
            color: #666;
            margin-top: 18px;
        }

        .student-name {
            font-size: 30px;
            font-weight: bold;
            color: #183b68;
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .description {
            font-size: 13px;
            line-height: 1.8;
            color: #444;
            max-width: 700px;
            margin: 12px auto;
        }

        .course-name {
            font-size: 21px;
            font-weight: bold;
            color: #b28b37;
            margin: 15px 0;
        }

        .details {
            font-size: 12px;
            margin-top: 12px;
            line-height: 1.8;
        }

        .grade {
            font-size: 12px;
            margin-top: 8px;
        }

        .signatures {
            width: 100%;
            margin-top: 42px;
        }

        .signature-cell {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            font-size: 11px;
            color: #444;
        }

        .signature-line {
            border-top: 1px solid #555;
            width: 150px;
            margin: 0 auto 8px auto;
        }

        .certificate-number {
            position: absolute;
            bottom: 12px;
            left: 0;
            right: 0;
            font-size: 10px;
            color: #777;
            text-align: center;
        }

        .corner {
            color: #c5a45b;
            font-size: 20px;
        }

        table {
            border-collapse: collapse;
        }
    </style>
</head>

<body>

<div class="certificate">
    <div class="inner-border">

        <div class="corner">✦ &nbsp; ✦ &nbsp; ✦</div>

        {{-- Replace this heading with your institute name --}}
        <div class="institute">
            QUANTUM INSTITUTE
        </div>

        <div class="subtitle">
            STUDENT MANAGEMENT & ACADEMIC ADMINISTRATION
        </div>

        <div class="gold-line"></div>

        <div class="certificate-heading">
            CERTIFICATE
        </div>

        <div class="presented">
            THIS CERTIFICATE IS PROUDLY PRESENTED TO
        </div>

        <div class="student-name">
            {{ $certificate->student_name }}
        </div>

        <div class="gold-line"></div>

        <div class="description">
            {{ $certificate->certificate_text
                ?: 'This is to certify that the above-named student has successfully completed the following course.' }}
        </div>

        <div class="course-name">
            {{ $certificate->course_name }}
        </div>

        <div class="details">
            Successfully completed on
            <strong>
                {{ $certificate->completion_date
                    ? $certificate->completion_date->format('d F Y')
                    : '-' }}
            </strong>
            <br>

            Certificate issued on
            <strong>
                {{ $certificate->issue_date
                    ? $certificate->issue_date->format('d F Y')
                    : '-' }}
            </strong>
        </div>

        @if($certificate->grade || $certificate->final_marks !== null)
            <div class="grade">
                @if($certificate->grade)
                    Grade: <strong>{{ $certificate->grade }}</strong>
                @endif

                @if($certificate->final_marks !== null)
                    &nbsp;&nbsp;&nbsp;
                    Final Marks:
                    <strong>{{ number_format((float) $certificate->final_marks, 2) }}%</strong>
                @endif
            </div>
        @endif

        <table class="signatures">
            <tr>
                <td class="signature-cell">
                    <div class="signature-line"></div>
                    Course Instructor
                </td>

                <td class="signature-cell">
                    <div class="signature-line"></div>
                    Authorized Officer
                </td>

                <td class="signature-cell">
                    <div class="signature-line"></div>
                    Director
                </td>
            </tr>
        </table>

        <div class="certificate-number">
            Certificate No: {{ $certificate->certificate_no }}
            &nbsp; | &nbsp;
            Issued By: {{ $certificate->issued_by ?: 'Administration' }}
        </div>

    </div>
</div>

</body>
</html>
