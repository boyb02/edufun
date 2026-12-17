
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Sertifikat EduFun</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 28px;
            font-family: DejaVu Sans, sans-serif;
            background: #f5f1ff;
            color: #292344;
        }

        .certificate {
            width: 100%;
            height: 535px;
            padding: 35px;
            border: 7px double #7653d6;
            outline: 2px solid #d5b45b;
            outline-offset: -15px;
            background: #ffffff;
            text-align: center;
            position: relative;
        }

        .brand {
            color: #6848d9;
            font-size: 27px;
            font-weight: bold;
            margin-top: 5px;
        }

        .subtitle {
            color: #a78635;
            font-size: 11px;
            letter-spacing: 4px;
            margin-top: 7px;
        }

        .heading {
            font-size: 38px;
            color: #6848d9;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 14px;
            color: #77728a;
            margin-top: 18px;
        }

        .student-name {
            font-size: 30px;
            color: #302653;
            font-weight: bold;
            margin-top: 22px;
            margin-bottom: 15px;
        }

        .course-name {
            font-size: 22px;
            color: #6848d9;
            font-weight: bold;
            margin-top: 12px;
        }

        .footer {
            margin-top: 45px;
            width: 100%;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 11px;
            color: #77728a;
        }

        .signature {
            color: #302653;
            font-weight: bold;
            margin-top: 8px;
            font-size: 14px;
        }

        .number {
            font-size: 10px;
            color: #77728a;
            margin-top: 20px;
        }

        .gold-line {
            width: 150px;
            border-top: 2px solid #d5b45b;
            margin: 12px auto;
        }
    </style>
</head>

<body>

    <div class="certificate">

        <div class="brand">✦ EduFun</div>
        <div class="subtitle">ONLINE LEARNING PLATFORM</div>

        <div class="heading">SERTIFIKAT</div>

        <div class="description">
            Diberikan dengan bangga kepada:
        </div>

        <div class="student-name">
            {{ $sertifikat->student_name }}
        </div>

        <div class="gold-line"></div>

        <div class="description">
            Atas keberhasilannya menyelesaikan kursus pembelajaran:
        </div>

        <div class="course-name">
            {{ $sertifikat->course_title }}
        </div>

        <div class="description">
            Sebagai bentuk penghargaan atas dedikasi dan pencapaian
            dalam menyelesaikan seluruh modul serta lulus evaluasi kursus.
        </div>

        <div class="footer">
            <table>
                <tr>
                    <td>
                        Nomor Sertifikat
                        <div class="signature">
                            {{ $sertifikat->certificate_number }}
                        </div>
                    </td>

                    <td>
                        Tanggal Penerbitan
                        <div class="signature">
                            {{ \Carbon\Carbon::parse($sertifikat->issued_at)->translatedFormat('d F Y') }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="number">
            EduFun - Sistem Informasi Pembelajaran Online Berbasis Web
        </div>

    </div>

</body>
</html>
