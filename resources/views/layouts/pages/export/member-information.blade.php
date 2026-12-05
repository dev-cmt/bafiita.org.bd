<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>BAFIITA Member Application Form</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 11mm 8mm 11mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
            font-size: 9.2pt;
            line-height: 1.28;
            color: #111111;
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        .header-table td {
            vertical-align: middle;
        }
        .org-name {
            color: #009245;
            font-weight: bold;
            font-size: 11.2pt;
            line-height: 1.15;
            margin: 0;
        }
        .org-name-bottom {
            border-bottom: 1.5px solid #009245;
            padding-bottom: 2px;
        }
        .reg-bar {
            background-color: #009245;
            color: #ffffff;
            font-size: 7.5pt;
            padding: 2px 6px;
            margin-top: 2px;
        }
        .form-heading-wrap {
            text-align: center;
            margin: 6px 0 4px 0;
        }
        .form-heading-box {
            display: inline-block;
            border: 1.2px solid #111111;
            padding: 2px 14px;
            font-size: 11.5pt;
            font-weight: bold;
        }
        .photo-box {
            border: 1px solid #111111;
            width: 102px;
            height: 116px;
            margin-left: auto;
            text-align: center;
        }
        .photo-box-title {
            border-bottom: 1px solid #111111;
            font-size: 8pt;
            padding: 2px 4px;
        }
        .photo-box-body {
            width: 100px;
            height: 96px;
            text-align: center;
            vertical-align: middle;
            overflow: hidden;
        }
        .photo-box-body img {
            width: 96px;
            height: 92px;
            object-fit: cover;
        }
        .to-block {
            font-size: 8.6pt;
            line-height: 1.25;
        }
        .serial-table td {
            padding: 1.8px 2px;
            vertical-align: top;
            font-size: 8.5pt;
            line-height: 1.22;
        }
        .serial-no {
            width: 22px;
        }
        .serial-label {
            width: 262px;
        }
        .serial-colon {
            width: 10px;
            text-align: center;
        }
        .serial-sub {
            font-size: 7pt;
            line-height: 1.15;
            display: block;
            color: #222222;
        }
        .chk {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #111111;
            text-align: center;
            line-height: 9px;
            font-size: 7.5pt;
            font-weight: bold;
            vertical-align: middle;
            margin-right: 3px;
        }
        .chk-checked {
            background-color: #009245;
            color: #ffffff;
        }
        .page-break {
            page-break-before: always;
        }
        .imported-table {
            width: 100%;
            margin-bottom: 10px;
        }
        .imported-table th,
        .imported-table td {
            border: 1px solid #222222;
            padding: 4px 5px;
            font-size: 8.4pt;
        }
        .imported-title {
            color: #1a237e;
            font-size: 11pt;
            font-weight: bold;
            text-align: center;
            padding: 4px;
        }
        .imported-head th {
            text-align: center;
            font-weight: bold;
        }
        .section-box-title-wrap {
            text-align: center;
            margin: 12px 0 8px 0;
        }
        .section-box-title {
            display: inline-block;
            border: 1px solid #222222;
            padding: 2px 10px;
            color: #009245;
            font-size: 10.5pt;
            font-weight: normal;
        }
        .sig-box {
            display: inline-block;
            border: 1px solid #222222;
            padding: 1px 6px;
            font-size: 8.2pt;
        }
        .office-verified {
            color: #c62828;
            font-size: 9pt;
            margin-top: 10px;
            margin-bottom: 4px;
        }
        .committee-label {
            display: inline-block;
            border: 1px solid #222222;
            padding: 1px 6px;
            font-size: 8.5pt;
            margin-top: 14px;
            margin-bottom: 6px;
        }
        .footer-green {
            background-color: #009245;
            color: #111111;
            padding: 6px 8px;
            font-size: 7.4pt;
            line-height: 1.25;
            margin-top: 16px;
        }
        .footer-green td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
@php
    $infoPersonal = $data->infoPersonal;
    $infoCompany = $data->infoCompany;
    $infoDocument = $data->infoDocument;
    $infoBank = $data->infoBank;

    $ownershipMap = [
        1 => 'Proprietorship',
        2 => 'Partnership',
        3 => 'Public/Pvt. Ltd.',
        4 => 'Multinational',
        5 => 'Others',
    ];
    $designationMap = [
        1 => 'Proprietor',
        2 => 'Managing Director',
        3 => 'Chairman',
        4 => 'CEO',
        5 => 'Partner',
        6 => 'Director',
    ];
    $businessMap = [
        1 => 'Import, Trading & Supply',
        2 => 'Local Manufacturing',
        3 => 'Trading',
        4 => 'Others',
    ];

    $ownershipLabel = $ownershipMap[$infoCompany->typeOwnership ?? null] ?? '';
    $designationLabel = $designationMap[$infoPersonal->memebrDesignation ?? null] ?? '';
    $ownershipDisplay = trim($ownershipLabel . ($designationLabel ? ' (' . $designationLabel . ')' : ''));
    $businessLabel = $businessMap[$infoCompany->typeBusiness ?? null] ?? '';

    $isGeneral = (int) $data->member_type_id === 2;
    $isDonor = (int) $data->member_type_id === 1;

    $formatDate = function ($date) {
        if (empty($date)) {
            return '';
        }
        try {
            return \Carbon\Carbon::parse($date)->format('d/m/Y');
        } catch (\Throwable $e) {
            return (string) $date;
        }
    };

    $importedRows = is_array($infoCompany->importedCompanies ?? null) ? $infoCompany->importedCompanies : [];
    $rowCount = max(3, count($importedRows));
@endphp

    {{-- ================= PAGE 1 ================= --}}
    <table class="header-table">
        <tr>
            <td style="width: 78px; text-align: center;">
                @if (!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" alt="BAFIITA" style="width: 58px; height: 58px;">
                @endif
                <div style="font-size: 9pt; font-weight: bold; margin-top: 1px;">BAFIITA</div>
            </td>
            <td>
                <div class="org-name">BANGLADESH</div>
                <div class="org-name">AGRO FEED INGREDIENTS</div>
                <div class="org-name org-name-bottom">IMPORTERS AND TRADERS ASSOCIATION</div>
                <div class="reg-bar">
                    <table style="width: 100%;">
                        <tr>
                            <td style="color:#ffffff; font-size:7.5pt;"><strong>Reg. No : TO-944/2017</strong></td>
                            <td style="color:#ffffff; font-size:7.2pt; text-align:right;">An agro based ingredients importers and traders association.</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="vertical-align: top; padding-right: 10px;">
                <div class="form-heading-wrap">
                    <span class="form-heading-box">Member Application Form</span>
                </div>
                <div class="to-block">
                    To,<br>
                    President/Secretary General,<br>
                    Bangladesh Agro Feed Ingredients Importers &amp; Traders Association (BAFIITA)<br>
                    1/10, Lalmatia Housing Estate, Block: E, Basic Rose Ville (1<sup>st</sup> Floor), Flat: B-1,<br>
                    Satmasjid Road, Mohammadpur, Dhaka-1207, Bangladesh.<br>
                    <strong>Subject :</strong> Regarding the Application for Membership in BAFIITA Association.<br>
                    Dear Sir,<br>
                    I/we are willing to become a Member in accordance with the constitution of the association and in full agreement with its goals, objectives, policies and programs. I pledge to make every effort to fulfill the responsibilities, duties and right of Members in accordance with the constitution. I/we are providing the detailed information below :
                </div>
            </td>
            <td style="width: 112px; vertical-align: top; padding-top: 2px;">
                <div class="photo-box">
                    <div class="photo-box-title">Applicant Photo</div>
                    <div class="photo-box-body">
                        @if (!empty($applicantPhotoBase64))
                            <img src="{{ $applicantPhotoBase64 }}" alt="Applicant Photo">
                        @endif
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="serial-table" style="margin-top: 5px;">
        <tr>
            <td class="serial-no">1.</td>
            <td class="serial-label">Type of Membership Applied for</td>
            <td class="serial-colon">:</td>
            <td>
                <span class="chk {{ $isGeneral ? 'chk-checked' : '' }}">{!! $isGeneral ? '&#10003;' : '&nbsp;' !!}</span><strong>General</strong>
                &nbsp;&nbsp;
                <span class="chk {{ $isDonor ? 'chk-checked' : '' }}">{!! $isDonor ? '&#10003;' : '&nbsp;' !!}</span><strong>Donor</strong>
                &nbsp;&nbsp;
                <span class="chk">&nbsp;</span>Membership Number : {{ $data->member_code ?? '' }}
            </td>
        </tr>
        <tr>
            <td class="serial-no">2.</td>
            <td class="serial-label">Name of Business Organization</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoCompany->companyName ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">3.</td>
            <td class="serial-label">Name of the Owner of the Organization</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoPersonal->memebrName ?? $data->name ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">4.</td>
            <td class="serial-label">Type of Ownership (Designation)</td>
            <td class="serial-colon">:</td>
            <td>{{ $ownershipDisplay }}</td>
        </tr>
        <tr>
            <td class="serial-no">5.</td>
            <td class="serial-label">Fathers/ Husband Name</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoPersonal->memebrFatherName ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">6.</td>
            <td class="serial-label">Mothers Name</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoPersonal->memebrMotherName ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">7.</td>
            <td class="serial-label">Nature of Business</td>
            <td class="serial-colon">:</td>
            <td>{{ $businessLabel }}</td>
        </tr>
        <tr>
            <td class="serial-no">8.</td>
            <td class="serial-label">Address of Business Organization (As in T. L)</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoCompany->addressOrganization ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">9.</td>
            <td class="serial-label">Warehouse Address</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoCompany->warehouseAddress ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">10.</td>
            <td class="serial-label">Detailed Mailing Address</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoCompany->contactCompanyAddress ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">11.</td>
            <td class="serial-label">NID/Smart Card (Owner)</td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoPersonal->memebrNID ?? '' }}
                @if (!empty($infoDocument->fileMemberNID))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">12.</td>
            <td class="serial-label">Trade License (Update)</td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->tradeLicenseNo ?? '' }}
                @if (!empty($infoCompany->tradeLicenseDate))
                    (Date: {{ $formatDate($infoCompany->tradeLicenseDate) }})
                @endif
                @if (!empty($infoDocument->fileTradeLicense))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">13.</td>
            <td class="serial-label">Income Tax Certificate (e-TIN) Update</td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->eTinNo ?? '' }}
                @if (!empty($infoCompany->eTinDate))
                    (Date: {{ $formatDate($infoCompany->eTinDate) }})
                @endif
                @if (!empty($infoDocument->fileTaxCertificate))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">14.</td>
            <td class="serial-label">
                Import Registration Certificate (IRC)
                <span class="serial-sub">(if Applicable)</span>
            </td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->ircCertificateNo ?? '' }}
                @if (!empty($infoCompany->ircCertificateDate))
                    (Date: {{ $formatDate($infoCompany->ircCertificateDate) }})
                @endif
                @if (!empty($infoDocument->fileImportCertificate))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">15.</td>
            <td class="serial-label">VAT Registration Certificate (BIN)</td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->vatRegistrationNo ?? '' }}
                @if (!empty($infoCompany->vatRegistrationDate))
                    (Date: {{ $formatDate($infoCompany->vatRegistrationDate) }})
                @endif
                @if (!empty($infoDocument->fileVatRegistration))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">16.</td>
            <td class="serial-label">DLS Category-2 License (if Applicable)</td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->dlsLicenseNo ?? '' }}
                @if (!empty($infoCompany->dlsLicenseDate))
                    (Date: {{ $formatDate($infoCompany->dlsLicenseDate) }})
                @endif
                @if (!empty($infoDocument->fileDlsLicense))
                    <span style="font-size:7.5pt; color:#009245;">[Copy Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">17.</td>
            <td class="serial-label">
                Public/Pvt. Ltd. Company
                <span class="serial-sub">(Certificate of Incorporation, MOA &amp; AOA, Form-XII &amp; X)</span>
            </td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->rjscIncorporationNo ?? '' }}
                @if (!empty($infoCompany->rjscIncorporationDate))
                    (Date: {{ $formatDate($infoCompany->rjscIncorporationDate) }})
                @endif
                @if (!empty($infoDocument->fileIncorporationCertificate) || !empty($infoDocument->fileArticlesCopy) || !empty($infoDocument->fileFormXiiX))
                    <span style="font-size:7.5pt; color:#009245;">[Documents Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">18.</td>
            <td class="serial-label">
                Partnership Company
                <span class="serial-sub">(Partnership Deed, Board Regulation, NID &amp; Income Tax Certificate of all Partner)</span>
            </td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->partnershipDetails ?? '' }}
                @if (!empty($infoDocument->filePartnershipDeed))
                    <span style="font-size:7.5pt; color:#009245;">[Documents Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">19.</td>
            <td class="serial-label">
                Multinational Company
                <span class="serial-sub">(Joint Venture Agreement, Work Permit, Approval of BIDAS, Certificate of Incorporation, MOA &amp; AOA, Form-XII &amp; X, Indenting license, Passport Copy)</span>
            </td>
            <td class="serial-colon">:</td>
            <td>
                {{ $infoCompany->multinationalDetails ?? '' }}
                @if (!empty($infoDocument->fileIndentingLicense))
                    <span style="font-size:7.5pt; color:#009245;">[Documents Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">20.</td>
            <td class="serial-label">Cell Number of Owner</td>
            <td class="serial-colon">:</td>
            <td>
                <table style="width: 100%;">
                    <tr>
                        <td style="padding:0; width: 48%;">{{ $infoPersonal->memberPhoneNo ?? '' }}</td>
                        <td style="padding:0;">
                            @php $hasOfficePhone = !empty($infoCompany->contactCompanyNumber); @endphp
                            <span class="chk {{ $hasOfficePhone ? 'chk-checked' : '' }}">{!! $hasOfficePhone ? '&#10003;' : '&nbsp;' !!}</span>Office : {{ $infoCompany->contactCompanyNumber ?? '' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="serial-no">21.</td>
            <td class="serial-label">E-Mail ID</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoPersonal->memberEmail ?? $data->email ?? '' }}</td>
        </tr>
        <tr>
            <td class="serial-no">22.</td>
            <td class="serial-label">Member Admission Fee Deposit Receipt</td>
            <td class="serial-colon">:</td>
            <td>
                @php
                    $bankParts = array_filter([
                        !empty($infoBank->moneyReceiptNo) ? 'Receipt: ' . $infoBank->moneyReceiptNo : null,
                        !empty($infoBank->bankBranceName) ? 'Bank: ' . $infoBank->bankBranceName : null,
                        !empty($infoBank->totalAmount) ? 'BDT ' . number_format((float) $infoBank->totalAmount, 2) : null,
                        !empty($infoBank->paymentDate) ? 'Date: ' . $formatDate($infoBank->paymentDate) : null,
                    ]);
                @endphp
                {{ implode(' | ', $bankParts) }}
                @if (!empty($infoBank->slip))
                    <span style="font-size:7.5pt; color:#009245;">[Receipt Attached]</span>
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">23.</td>
            <td class="serial-label">Nominee (Smart/NID Card)</td>
            <td class="serial-colon">:</td>
            <td>
                @php
                    $nomineeParts = array_filter([
                        $infoPersonal->nomineeName ?? null,
                        !empty($infoPersonal->nomineeNID) ? 'NID: ' . $infoPersonal->nomineeNID : null,
                        !empty($infoPersonal->nomineeRelation) ? '(' . $infoPersonal->nomineeRelation . ')' : null,
                    ]);
                @endphp
                {{ implode(' - ', $nomineeParts) }}
                @if (!empty($infoDocument->fileNomineeNID) || !empty($infoDocument->fileNomineePhoto))
                    <span style="font-size:7.5pt; color:#009245;">[Attached]</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- ================= PAGE 2 ================= --}}
    <div class="page-break"></div>

    <table class="imported-table">
        <tr>
            <td colspan="5" class="imported-title">Imported Companies Details</td>
        </tr>
        <tr class="imported-head">
            <th style="width: 42px;">Sl. No.</th>
            <th style="width: 155px;">Name of Company (Exporter)</th>
            <th style="width: 145px;">Address (Exporter)</th>
            <th>Product Name</th>
            <th style="width: 85px;">Country</th>
        </tr>
        @for ($i = 0; $i < $rowCount; $i++)
            @php $imp = $importedRows[$i] ?? []; @endphp
            <tr>
                <td style="text-align: center;">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}.</td>
                <td style="height: 18px;">{{ $imp['company_name'] ?? '' }}</td>
                <td>{{ $imp['address'] ?? '' }}</td>
                <td>{{ $imp['product_name'] ?? '' }}</td>
                <td>{{ $imp['country'] ?? '' }}</td>
            </tr>
        @endfor
    </table>

    <table class="serial-table" style="margin-bottom: 6px;">
        <tr>
            <td class="serial-no">24.</td>
            <td class="serial-label" style="width: 195px;">Trading Brand (Products/Service)</td>
            <td class="serial-colon">:</td>
            <td>
                @if (($infoCompany->poultryDairyFisheries ?? 1) == 1)
                    Agro Feed (Poultry, Dairy &amp; Fisheries) Ingredients, Feed Supplement &amp; Feed Additives.
                @endif
                @if (!empty($infoCompany->tradingBrandOthers))
                    {{ ($infoCompany->poultryDairyFisheries ?? 1) == 1 ? ' | ' : '' }}{{ $infoCompany->tradingBrandOthers }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="serial-no">25.</td>
            <td class="serial-label" style="width: 195px;">Major Area of Business Activity</td>
            <td class="serial-colon">:</td>
            <td>{{ $infoCompany->majorBusinessActivity ?? 'Import, Trading, Supply & Local Manufacture.' }}</td>
        </tr>
    </table>

    <div class="section-box-title-wrap">
        <span class="section-box-title">Reference or Recommendation Information</span>
    </div>

    <table style="font-size: 8.6pt; margin-bottom: 4px;">
        <tr>
            <td style="width: 205px; vertical-align: top; padding: 3px 0;">
                @php $hasProposer = !empty($infoPersonal->kOneCompanyName) || !empty($infoPersonal->kOneMembershipNo); @endphp
                <span class="chk {{ $hasProposer ? 'chk-checked' : '' }}">{!! $hasProposer ? '&#10003;' : '&nbsp;' !!}</span>Proposed by BAFIITA Members
            </td>
            <td style="width: 14px; vertical-align: top; padding: 3px 0;">:</td>
            <td style="vertical-align: top; padding: 3px 0;">
                Name of Company : {{ $infoPersonal->kOneCompanyName ?? '' }}<br>
                Membership Number : {{ $infoPersonal->kOneMembershipNo ?? '' }}
                @if (!empty($infoPersonal->kOneMemberName))
                    &nbsp;({{ $infoPersonal->kOneMemberName }})
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right; padding-top: 6px; padding-bottom: 6px;">
                <span class="sig-box">Signature of Proposer</span>
            </td>
        </tr>
        <tr>
            <td style="width: 205px; vertical-align: top; padding: 3px 0;">
                @php $hasSeconded = !empty($infoPersonal->kTwoCompanyName) || !empty($infoPersonal->kTwoMembershipNo); @endphp
                <span class="chk {{ $hasSeconded ? 'chk-checked' : '' }}">{!! $hasSeconded ? '&#10003;' : '&nbsp;' !!}</span>Seconded by BAFIITA Members
            </td>
            <td style="width: 14px; vertical-align: top; padding: 3px 0;">:</td>
            <td style="vertical-align: top; padding: 3px 0;">
                Name of Company : {{ $infoPersonal->kTwoCompanyName ?? '' }}<br>
                Membership Number : {{ $infoPersonal->kTwoMembershipNo ?? '' }}
                @if (!empty($infoPersonal->kTwoMemberName))
                    &nbsp;({{ $infoPersonal->kTwoMemberName }})
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right; padding-top: 6px;">
                <span class="sig-box">Signature of Seconded</span>
            </td>
        </tr>
    </table>

    <div class="section-box-title-wrap" style="margin-top: 8px;">
        <span class="section-box-title">Declaration</span>
    </div>

    <p style="font-size: 8.6pt; text-align: justify; line-height: 1.35; margin: 0 0 26px 0;">
        All the details and information provided in this form are true and complete. I/we hereby declare that the above information is correct and we will Abide by rules and regulations of the Bangladesh Agro Feed Ingredients Importers and Traders Association (BAFIITA). I also agree that if any information found false, the association have the right to cancel my membership without showing any clarification or notice.
    </p>

    <table style="font-size: 8.8pt; margin-bottom: 6px;">
        <tr>
            <td style="width: 50%; vertical-align: bottom;">
                Date: {{ $data->created_at ? $data->created_at->format('d / m / Y') : '........................' }}
            </td>
            <td style="width: 50%; text-align: center; vertical-align: bottom;">
                @if (!empty($applicantSignatureBase64))
                    <div><img src="{{ $applicantSignatureBase64 }}" alt="Signature" style="max-height: 32px; max-width: 130px;"></div>
                @endif
                <span style="border-top: 1px solid #111111; padding-top: 2px; display: inline-block; min-width: 145px;">
                    Signature of the Applicant
                </span><br>
                <span>Company Seal</span>
            </td>
        </tr>
    </table>

    <div class="office-verified">
        <span class="chk" style="border-color: #c62828;">&nbsp;</span>Verified by BAFIITA Secretariat ( For office use only ):
    </div>
    <p style="font-size: 8.5pt; margin: 0 0 18px 0; line-height: 1.3;">
        It is proposed that, BAFIITA Membership may be granted in light of the applicant's information and based on the recommendations and support.
    </p>

    <div class="committee-label">Membership Selection Committee</div>
    <p style="font-size: 8.5pt; margin: 0 0 36px 0; line-height: 1.45;">
        Based on the above proposal and support, the Membership of BAFIITA was Approved. Whose BAFIITA<br>
        Membership Number : {{ !empty($data->member_code) ? $data->member_code : '..........................' }}
        &nbsp;&nbsp;
        Type of Membership : {{ $data->memberType->name ?? '.......................' }}
        &nbsp;&nbsp;
        Date : ......................
    </p>

    <table style="font-size: 8.8pt; margin-top: 18px;">
        <tr>
            <td style="width: 50%; text-align: center;">
                <span style="border-top: 1px solid #111111; padding-top: 2px; display: inline-block; min-width: 115px;">
                    Secretary General
                </span><br>
                BAFIITA
            </td>
            <td style="width: 50%; text-align: center;">
                <span style="border-top: 1px solid #111111; padding-top: 2px; display: inline-block; min-width: 90px;">
                    President
                </span><br>
                BAFIITA
            </td>
        </tr>
    </table>

    <div class="footer-green">
        <table>
            <tr>
                <td style="width: 132px; font-weight: bold;">BAFIITA Secretariat :</td>
                <td style="width: 235px; padding-right: 8px;">
                    Plot: 1/10, Lalmatia Housing Estate, Block: E,<br>
                    Basic Rose Ville (1st Floor), Flat: B-1, Satmasjid<br>
                    Road, Mohammadpur, Dhaka-1207
                </td>
                <td>
                    E-mail : bafiita.association@gmail.com,<br>
                    Cell No : 01727 212747, 01540335327<br>
                    Web : www.bafiita.org
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
