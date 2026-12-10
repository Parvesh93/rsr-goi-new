@php
$img='';
foreach($rows as $row)
{

$img=$row->batch->clc_college_img;
}
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width,maximum-scale=1.0" />
  <title>{{ $title }}</title>

  <style type="text/css" media="print">
    @media print {
      @page {
        size: auto;
        margin: 10px;
      }

      @page :footer {
        display: none;
      }

      @page :header {
        display: none;
      }

      body {
        margin: 15mm 15mm 15mm 15mm;
      }

      .page-break {
        page-break-before: auto;
      }

      table,
      tbody,
      tr,
      .template-inner,
      .template-container {
        page-break-inside: avoid;
      }
    }

    table,
    img,
    svg {
      break-inside: avoid;
    }

    .template-container {
      -webkit-transform: scale(1);
      /* Saf3.1+, Chrome */
      -moz-transform: scale(1);
      /* FF3.5+ */
      -ms-transform: scale(1);
      /* IE9 */
      -o-transform: scale(1);
      /* Opera 10.5+ */
      transform: scale(1);
    }
  </style>

  <link rel="stylesheet" type="text/css" href="{{ asset('dashboard/css/prints/student_id_card.css') }}"
    media="screen, print" />

  @php $version = App\Models\Language::version(); @endphp
  @if($version->direction == 1)
  <!-- RTL css -->

  @endif

  <style>
  
   
  
    body {
     
      background: white;
      margin: 0;
      padding: 20px;
    }
  
    
     .change-font {
         text-align: justify;
         text-justify: inter-word;
        font-family: "Times-Roman" !important;
        font-style: italic !important;
    }
    
    
      
    .change-font-heading-imp {
          font-family: "Times-Roman" !important;
         font-style: normal !important;
    }
    
      .change-font-heading {
         font-family: "Times New Roman", serif;
    }
    
    

    .certificate {
      max-width: 1000px;
      margin: 25px auto;
      background: white;
      border: 3px solid #76037c;
      outline: 4px solid #76037c;
      outline-offset: 5px;
      padding: 50px 10px;
      background-image: url("{{asset('uploads/batch/'.$img)}}");
      background-repeat: no-repeat;
      background-position: center;
      background-size: cover;
    }

    /*.border-color {*/
      /*padding: 2px;*/
    /*  margin-top: -2px;*/
    /*  border: 1px solid rgb(231, 14, 36);*/
    /*}*/

    .certificate1 {
      max-width: 1000px;
      margin: 50px auto;
      background: white;
      border: 3px solid #76037c;
      outline: 4px solid #76037c;
      outline-offset: 5px;
       
      padding: 50px 10px;
      background-image: url("{{asset('uploads/batch/'.$img)}}");
      background-repeat: no-repeat;
      background-position: center;
      background-size: cover;
    }


    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }

    .logo {
      width: 130px;
      height: auto;
      margin-top: -45px;
      /* 👈 Moves logo slightly up */
      /*margin-left: -14px;*/
    }

    .college-details {
      text-align: center;
      flex: 1;
    }

    /*.college-details .adde{*/
    /*    font-size: 16px*/
    /*}*/

    .college-details h1 {
      margin: 0px;
      font-size: 28px;
      font-weight: bold;
      text-transform: uppercase;
      color: rgb(10, 111, 10);
    }

    #add1 {
      margin-top: 3px;
      font-size: 18px;
      font-weight: bold;
      text-transform: uppercase;
      color: rgb(10, 111, 10);
    }

    .college-details .run {

      font-size: 14px;
      color:#76037c ;
    }

    .college-details h2,
    .college-details h3 {
      margin: 4px 0;
      font-size: 17px;
    }

    h4.title {
      text-align: center;
      text-transform: uppercase;
      font-size: 24px;
      text-decoration: underline;
      margin: 13px 0 2px;
    }

    .clc-subtitle {
      text-align: center;
      font-family: "Times New Roman", serif;
      font-size: 18px;
      font-weight: bold;
      margin: 0 0 12px;
    }

    .subtext {
      text-align: center;
      font-size: 13px;
      margin-bottom: 20px;
      color: #444;
    }

    .row {
      margin: 10px 0;
      font-size: 18px;
    }

    .label {
      font-weight: bold;
      display: inline-block;
      width: 60px;
      font-size: 21px;
    }
    
    
    .row1 {
     display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: bold;
  padding: 3px 11px;
  font-size: 21px;
  }
  
  .left{
      width: 40%;
  }
  
  .right {
  width: 30%;
   font-size: 21px;
   margin-right: -35px;

}

.spacer {
  width: 0%; /* center space */
}

    p {
      font-size: 18px;
      line-height: 1.9;
    }

    a {
      color: rgb(11, 133, 255);
    }

    .signature-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-top: 80px;
    }

    .signature-box {
      text-align: center;
      padding: 0px 75px;
    }

    .signature-box img {
      height: 40px;
      margin-bottom: 0px;
    }

    .bold {
      font-weight: bold;
    }

    .divider {
      /*border-top: 2px dashed #999;*/

      margin-top: 200px;



    }

    @media (max-width: 600px) {
      .label {
        display: block;
        margin-bottom: 5px;
      }

      .header {
        flex-direction: column;
        align-items: center;
      }

      .logo {

        margin-bottom: 10px;
      }
    }

    .space-update {
      padding-top: 15px;
    }
    .space-update1 {
       padding-top: 15px; 
    }
    
   
    
  </style>
  <link rel="stylesheet" type="text/css" href="{{ asset('dashboard/css/prints/certificate-watermark.css') }}" media="screen, print" />
  <link rel="stylesheet" type="text/css" href="{{ asset('dashboard/css/prints/certificate-serial.css') }}" media="screen, print" />
</head>

<body>
  @foreach($rows as $row)
    @php
      $batch = $row->batch;
      $program = $row->program;
      $session = $row->session;
      $departmentTitle = optional(optional($program)->department)->title ?? '';
      $honoursSubject = trim((string) ($row->honours_subject ?? ''));
      $programDisplayTitle = optional($program)->title ?? '';
      if ($honoursSubject !== '') {
          $programDisplayTitle .= ' (' . $honoursSubject . ')';
      }
      $sessionDisplay = trim((string) ($row->certificate_session_text ?? ''));
      if ($sessionDisplay === '') {
          $sessionDisplay = optional($session)->title ?? '';
      }
      $examinationText = trim((string) ($row->examination_text ?? ''));
      $collegeAppDisplay = preg_replace('/,\s*BIHAR\b/i', ', BIHAR', (string) (optional($batch)->clc_college_app ?? ''));
      $serial = str_pad((int) $row->serial_no, 4, '0', STR_PAD_LEFT);
      $issueDate = \Carbon\Carbon::parse($row->date)->format('d-m-Y');
    @endphp

    <div class="printable">
      <div class="space-update1">
        <div class="border-color">
          <div class="certificate" style="{!! \App\Support\CertificateWatermark::style($row->batch) !!}">
            @include('admin.partials.certificate-watermark', ['batch' => $row->batch])
            <div class="header">
              <div class="college-details change-font-heading">
                @if(!empty(optional($batch)->clc_logo_img))
                  <img src="{{ asset('uploads/batch/' . $batch->clc_logo_img) }}" alt="Logo" class="logo" />
                @endif
                <h1>{{ optional($batch)->clc_college }}</h1>
                <h1 id="add1">{{ optional($batch)->clc_college_add }}</h1>
                <h2 class="run">{{ optional($batch)->clc_college_run }}</h2>
                <h2 class="mb-3">{{ optional($batch)->clc_college_reco }}</h2>
                <h2>{{ $collegeAppDisplay }}</h2>
                <h3 class="mb-3"><a href="">Email: {{ optional($batch)->college_email }}</a></h3>
              </div>
            </div>

            <h4 class="title change-font-heading">College Leaving Certificate</h4>
            <div class="clc-subtitle">(NOT IN LIEU OF TRANSFER CERTIFICATE)</div>

            <div class="row1 change-font-heading">
              <div class="left"><span class="label">SL.No.:</span>&nbsp;{{ $serial }}</div>
              <div class="spacer"></div>
              <div class="right row"><span class="label">Date:</span>{{ $issueDate }}</div>
            </div>

            <p class="change-font">
              This is to certify that Mr./Ms.
              <span class="bold change-font-heading-imp">{{ $row->name }}</span>, son/daughter of
              <span class="bold change-font-heading-imp">{{ $row->father_name }}</span>
              @if(!empty($row->mother_name))
                and <span class="bold change-font-heading-imp">{{ $row->mother_name }}</span>
              @endif
              was a regular student of the
              <span class="bold change-font-heading-imp">{{ $programDisplayTitle }}</span>
              course under the department of
              <span class="bold change-font-heading-imp">{{ $departmentTitle }}</span>
              in this institution during the academic session
              <span class="bold change-font-heading-imp">{{ $sessionDisplay }}</span>.
            </p>

            <p class="change-font">
              He/She was registered under the Board/University
              <span class="bold change-font-heading-imp">{{ $row->college_name }}</span>,
              he/she bears University Registration No
              <span class="bold change-font-heading-imp">{{ $row->registration_no }}</span>, &amp; his/her
              College Roll Number is
              <span class="bold change-font-heading-imp">{{ $row->student_id }}</span>,
              Exam Roll No.
              <span class="bold change-font-heading-imp">{{ $row->exam_role_no }}</span>
              and M.R. No.
              <span class="bold change-font-heading-imp">{{ $row->mr_no }}</span>.
              @if($examinationText !== '')
                He/She has passed at the
                <span class="bold change-font-heading-imp">{{ $examinationText }}</span> with
                <span class="bold change-font-heading-imp">{{ $row->division }}</span> Division.
              @else
                He/She passed with
                <span class="bold change-font-heading-imp">{{ $row->division }}</span> Division.
              @endif
            </p>

            <p class="change-font">
              During his/her period of study, he/she maintained good conduct and satisfactory academic
              performance. He/She has completed all necessary formalities for the issuance of this College
              Leaving Certificate.
            </p>

            <div class="signature-row">
              <div class="signature-box"><div class="bold change-font-heading">HEAD CLERK</div></div>
              <div class="signature-box"><div class="bold change-font-heading">PRINCIPAL</div></div>
            </div>
          </div>
        </div>

        <div class="divider"></div>

        <div class="space-update">
          <div class="certificate1" style="{!! \App\Support\CertificateWatermark::style($row->batch) !!}">
            @include('admin.partials.certificate-watermark', ['batch' => $row->batch])
            <div class="header">
              <div class="college-details change-font-heading">
                @if(!empty(optional($batch)->clc_logo_img))
                  <img src="{{ asset('uploads/batch/' . $batch->clc_logo_img) }}" alt="Logo" class="logo" />
                @endif
                <h1>{{ optional($batch)->clc_college }}</h1>
                <h1 id="add1">{{ optional($batch)->clc_college_add }}</h1>
                <h2 class="run">{{ optional($batch)->clc_college_run }}</h2>
                <h2 class="mb-3">{{ optional($batch)->clc_college_reco }}</h2>
                <h2>{{ $collegeAppDisplay }}</h2>
                <h3><a href="">Email: {{ optional($batch)->college_email }}</a></h3>
              </div>
            </div>

            <h4 class="title change-font-heading">Character Certificate</h4>

            <div class="row1 change-font-heading">
              <div class="left"><span class="label">SL.No.:</span>&nbsp;{{ $serial }}</div>
              <div class="spacer"></div>
              <div class="right row"><span class="label">Date:</span>{{ $issueDate }}</div>
            </div>

            <p class="change-font">
              This is to certify that Mr./Ms.
              <span class="bold change-font-heading-imp">{{ $row->name }}</span>, son/daughter of
              <span class="bold change-font-heading-imp">{{ $row->father_name }}</span>
              @if(!empty($row->mother_name))
                and <span class="bold change-font-heading-imp">{{ $row->mother_name }}</span>
              @endif
              was a regular student of the
              <span class="bold change-font-heading-imp">{{ $programDisplayTitle }}</span>
              course under the department of
              <span class="bold change-font-heading-imp">{{ $departmentTitle }}</span>
              in this institution during the academic session
              <span class="bold change-font-heading-imp">{{ $sessionDisplay }}</span>.
            </p>

            <p class="change-font">
              He/She was registered under the
              <span class="bold change-font-heading-imp">{{ $row->college_name }}</span>.
              He/she bears <span class="bold change-font-heading-imp">GOOD MORAL CHARACTER</span>.
              I wish him/her all success in future.
            </p>

            <p class="change-font">
              During his/her period of study, he/she maintained good conduct and satisfactory academic
              performance. He/She has completed all necessary formalities for the issuance of this College
              Character Certificate.
            </p>

            <div class="signature-row">
              <div class="signature-box"><div class="bold change-font-heading">HEAD CLERK</div></div>
              <div class="signature-box"><div class="bold change-font-heading">PRINCIPAL</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="page-break"></div>
    </div>
  @endforeach

  <script src="{{ asset('dashboard/plugins/jquery/js/jquery.min.js') }}"></script>
  <script src="{{ asset('dashboard/plugins/print/js/jQuery.print.min.js') }}"></script>
  <script type="text/javascript">
    $(document).ready(function () {
      "use strict";
      $.print(".printable");
    });
  </script>
</body>

</html>