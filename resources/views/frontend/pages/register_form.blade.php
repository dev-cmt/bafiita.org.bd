<x-guest-layout>
    <style>
        .bafiita-form-card {
            border-radius: 6px;
            border: 1px solid #d4e8d4;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }
        .bafiita-org-title {
            color: #009245;
            font-weight: 800;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
            line-height: 1.2;
        }
        .bafiita-reg-bar {
            background-color: #009245;
            color: #ffffff;
            font-size: 0.85rem;
            padding: 4px 12px;
            border-radius: 2px;
        }
        .form-title-box {
            display: inline-block;
            border: 1.5px solid #222;
            padding: 4px 22px;
            font-weight: 700;
            font-size: 1.25rem;
            background: #fff;
        }
        .photo-upload-box {
            border: 1.5px solid #333;
            width: 150px;
            margin-left: auto;
            background: #fafafa;
        }
        .photo-upload-box .photo-header {
            border-bottom: 1.5px solid #333;
            text-align: center;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 4px;
            background: #f1f5f1;
        }
        .photo-upload-box .photo-preview {
            height: 145px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            position: relative;
        }
        .photo-upload-box .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .serial-row {
            padding: 10px 0;
            border-bottom: 1px dashed #e3e8e3;
        }
        .serial-row:last-child {
            border-bottom: none;
        }
        .serial-label {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.94rem;
        }
        .serial-sub {
            font-size: 0.78rem;
            color: #6b7280;
            font-weight: 400;
            display: block;
        }
        .section-box-heading {
            text-align: center;
            margin: 26px 0 14px;
        }
        .section-box-heading span {
            display: inline-block;
            border: 1.5px solid #333;
            padding: 4px 18px;
            color: #009245;
            font-weight: 700;
            font-size: 1.05rem;
            background: #fff;
        }
        .imported-table th {
            background-color: #f3f7f4;
            color: #1e3a8a;
            font-weight: 700;
            font-size: 0.88rem;
            text-align: center;
        }
        .declaration-box {
            background: #f9fbf9;
            border: 1px solid #cce3cc;
            padding: 14px 18px;
            border-radius: 4px;
            font-size: 0.93rem;
            line-height: 1.6;
        }
        .bafiita-footer-bar {
            background-color: #009245;
            color: #ffffff;
            padding: 10px 16px;
            font-size: 0.82rem;
            border-radius: 0 0 4px 4px;
        }
        @media (max-width: 767px) {
            .photo-upload-box {
                margin: 15px auto 0;
            }
        }
    </style>

    <div class="bg-dark" style="min-height:100%; background-image: url('{{ asset('public/images') }}/pages/registation-bg.jpg'); background-repeat: no-repeat; background-size: cover; background-attachment: fixed; overflow:hidden;">
        <div class="from-wrapper container py-4">
            <form class="card bafiita-form-card" data-action="{{ route('member_register.store') }}" method="POST" enctype="multipart/form-data" id="add-user-form">
                @csrf
                <div class="card-body p-4 p-md-5" style="background: rgba(255,255,255,0.97);">

                    {{-- Official Header --}}
                    <div class="row align-items-center mb-3">
                        <div class="col-md-2 text-center mb-2 mb-md-0">
                            <a href="{{ route('/') }}">
                                <img src="{{ asset('public/images') }}/logo.png" alt="BAFIITA Logo" style="width: 90px; height: auto;">
                            </a>
                            <div class="fw-bold small mt-1">BAFIITA</div>
                        </div>
                        <div class="col-md-10">
                            <div class="bafiita-org-title h5 mb-0">BANGLADESH</div>
                            <div class="bafiita-org-title h5 mb-0">AGRO FEED INGREDIENTS</div>
                            <div class="bafiita-org-title h4 pb-1" style="border-bottom: 2px solid #009245;">IMPORTERS AND TRADERS ASSOCIATION</div>
                            <div class="bafiita-reg-bar d-flex flex-wrap justify-content-between align-items-center mt-1">
                                <span><strong>Reg. No : TO-944/2017</strong></span>
                                <span>An agro based ingredients importers and traders association.</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center my-3">
                        <div class="form-title-box">Member Application Form</div>
                    </div>

                    {{-- To Address + Applicant Photo --}}
                    <div class="row align-items-start mb-4">
                        <div class="col-md-9">
                            <p class="mb-2" style="font-size: 0.94rem; line-height: 1.5;">
                                To,<br>
                                President/Secretary General,<br>
                                Bangladesh Agro Feed Ingredients Importers &amp; Traders Association (BAFIITA)<br>
                                1/10, Lalmatia Housing Estate, Block: E, Basic Rose Ville (1<sup>st</sup> Floor), Flat: B-1,<br>
                                Satmasjid Road, Mohammadpur, Dhaka-1207, Bangladesh.
                            </p>
                            <p class="mb-2 fw-semibold" style="font-size: 0.94rem;">
                                Subject : Regarding the Application for Membership in BAFIITA Association.
                            </p>
                            <p class="mb-0" style="font-size: 0.93rem; line-height: 1.55;">
                                Dear Sir,<br>
                                I/we are willing to become a Member in accordance with the constitution of the association and in full agreement with its goals, objectives, policies and programs. I pledge to make every effort to fulfill the responsibilities, duties and right of Members in accordance with the constitution. I/we are providing the detailed information below :
                            </p>
                        </div>
                        <div class="col-md-3">
                            <div class="photo-upload-box">
                                <div class="photo-header">Applicant Photo <span class="text-danger">*</span></div>
                                <label for="fileApplicantPhotoInput" class="photo-preview mb-0" title="Click to upload Applicant Photo">
                                    <img id="applicantPhotoPreview" src="" alt="Preview" style="display:none;">
                                    <div id="applicantPhotoPlaceholder" class="text-center text-muted p-2 small">
                                        <i class="fas fa-camera fa-2x mb-1 d-block"></i>
                                        Upload Photo
                                    </div>
                                </label>
                                <input type="file" name="fileApplicantPhoto" id="fileApplicantPhotoInput" class="form-control form-control-sm border-0 border-top rounded-0" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Serial 1 to 23 matching PDF --}}
                    <div class="serial-fields-wrapper">

                        {{-- 1. Type of Membership Applied for --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">
                                1. Type of Membership Applied for <span class="text-danger">*</span>
                            </div>
                            <div class="col-md-7">
                                <div class="row g-2 align-items-center">
                                    <div class="col-sm-6">
                                        <div class="d-flex gap-4 pt-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="member_type_id" id="memberTypeGeneral" value="2">
                                                <label class="form-check-label fw-semibold" for="memberTypeGeneral">General</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="member_type_id" id="memberTypeDonor" value="1">
                                                <label class="form-check-label fw-semibold" for="memberTypeDonor">Donor</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-group input-group-sm" style="height:auto; margin:0;">
                                            <span class="input-group-text">Membership Number</span>
                                            <input type="text" name="member_code" class="form-control" placeholder="Office Use Only" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Name of Business Organization --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">2. Name of Business Organization</div>
                            <div class="col-md-7">
                                <input type="text" name="companyName" class="form-control form-control-sm" placeholder="Enter business organization name">
                            </div>
                        </div>

                        {{-- 3. Name of the Owner of the Organization --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">
                                3. Name of the Owner of the Organization <span class="text-danger">*</span>
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="memebrName" class="form-control form-control-sm" placeholder="As in NID & Trade License">
                            </div>
                        </div>

                        {{-- 4. Type of Ownership (Designation) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">4. Type of Ownership (Designation)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <select name="typeOwnership" class="form-select form-select-sm">
                                            <option value="" selected>Select Ownership Type</option>
                                            <option value="1">Proprietorship</option>
                                            <option value="2">Partnership</option>
                                            <option value="3">Public/Pvt. Ltd.</option>
                                            <option value="4">Multinational</option>
                                            <option value="5">Others</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <select name="memebrDesignation" class="form-select form-select-sm">
                                            <option value="" selected>Select Designation</option>
                                            <option value="1">Proprietor</option>
                                            <option value="2">Managing Director</option>
                                            <option value="3">Chairman</option>
                                            <option value="4">CEO</option>
                                            <option value="5">Partner</option>
                                            <option value="6">Director</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Fathers/ Husband Name --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">5. Fathers/ Husband Name</div>
                            <div class="col-md-7">
                                <input type="text" name="memebrFatherName" class="form-control form-control-sm" placeholder="Father's or Husband's name">
                            </div>
                        </div>

                        {{-- 6. Mothers Name --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">6. Mothers Name</div>
                            <div class="col-md-7">
                                <input type="text" name="memebrMotherName" class="form-control form-control-sm" placeholder="Mother's name">
                            </div>
                        </div>

                        {{-- 7. Nature of Business --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">7. Nature of Business</div>
                            <div class="col-md-7">
                                <select name="typeBusiness" class="form-select form-select-sm">
                                    <option value="" selected>Select Nature of Business</option>
                                    <option value="1">Import, Trading &amp; Supply</option>
                                    <option value="2">Local Manufacturing</option>
                                    <option value="3">Trading</option>
                                    <option value="4">Others</option>
                                </select>
                            </div>
                        </div>

                        {{-- 8. Address of Business Organization (As in T. L) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">8. Address of Business Organization (As in T. L)</div>
                            <div class="col-md-7">
                                <input type="text" name="addressOrganization" class="form-control form-control-sm" placeholder="Business address as in Trade License">
                            </div>
                        </div>

                        {{-- 9. Warehouse Address --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">9. Warehouse Address</div>
                            <div class="col-md-7">
                                <input type="text" name="warehouseAddress" class="form-control form-control-sm" placeholder="Warehouse address (if any)">
                            </div>
                        </div>

                        {{-- 10. Detailed Mailing Address --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">10. Detailed Mailing Address</div>
                            <div class="col-md-7">
                                <input type="text" name="contactCompanyAddress" class="form-control form-control-sm" placeholder="Current / mailing address">
                            </div>
                        </div>

                        {{-- 11. NID/Smart Card (Owner) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">11. NID/Smart Card (Owner)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <input type="text" name="memebrNID" class="form-control form-control-sm" placeholder="NID / Smart Card Number">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="file" name="fileMemberNID" class="form-control form-control-sm" title="Upload Owner NID Copy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 12. Trade License (Update) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">12. Trade License (Update)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="tradeLicenseNo" class="form-control form-control-sm" placeholder="Trade License No.">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="tradeLicenseDate" class="form-control form-control-sm" title="Issue / Renewal Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileTradeLicense" class="form-control form-control-sm" title="Upload Trade License Copy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 13. Income Tax Certificate (e-TIN) Update --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">13. Income Tax Certificate (e-TIN) Update</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="eTinNo" class="form-control form-control-sm" placeholder="e-TIN Number">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="eTinDate" class="form-control form-control-sm" title="Issue Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileTaxCertificate" class="form-control form-control-sm" title="Upload e-TIN / Tax Certificate">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 14. Import Registration Certificate (IRC) (if Applicable) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">
                                14. Import Registration Certificate (IRC)
                                <span class="serial-sub">(if Applicable)</span>
                            </div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="ircCertificateNo" class="form-control form-control-sm" placeholder="IRC Number">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="ircCertificateDate" class="form-control form-control-sm" title="Issue Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileImportCertificate" class="form-control form-control-sm" title="Upload IRC Copy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 15. VAT Registration Certificate (BIN) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">15. VAT Registration Certificate (BIN)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="vatRegistrationNo" class="form-control form-control-sm" placeholder="BIN / VAT Number">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="vatRegistrationDate" class="form-control form-control-sm" title="Issue Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileVatRegistration" class="form-control form-control-sm" title="Upload BIN Copy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 16. DLS Category-2 License (if Applicable) --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">16. DLS Category-2 License (if Applicable)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="dlsLicenseNo" class="form-control form-control-sm" placeholder="DLS License No.">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="dlsLicenseDate" class="form-control form-control-sm" title="Issue Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileDlsLicense" class="form-control form-control-sm" title="Upload DLS License Copy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 17. Public/Pvt. Ltd. Company --}}
                        <div class="row serial-row align-items-start">
                            <div class="col-md-5 serial-label">
                                17. Public/Pvt. Ltd. Company
                                <span class="serial-sub">(Certificate of Incorporation, MOA &amp; AOA, Form-XII &amp; X)</span>
                            </div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <input type="text" name="rjscIncorporationNo" class="form-control form-control-sm" placeholder="Incorporation Number">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="date" name="rjscIncorporationDate" class="form-control form-control-sm" title="Incorporation Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small text-muted mb-0">Cert. of Incorporation</label>
                                        <input type="file" name="fileIncorporationCertificate" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small text-muted mb-0">MOA &amp; AOA</label>
                                        <input type="file" name="fileArticlesCopy" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small text-muted mb-0">Form-XII &amp; X</label>
                                        <input type="file" name="fileFormXiiX" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 18. Partnership Company --}}
                        <div class="row serial-row align-items-start">
                            <div class="col-md-5 serial-label">
                                18. Partnership Company
                                <span class="serial-sub">(Partnership Deed, Board Regulation, NID &amp; Income Tax Certificate of all Partner)</span>
                            </div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Partnership Details / Note</label>
                                        <input type="text" name="partnershipDetails" class="form-control form-control-sm" placeholder="Partnership details (if applicable)">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Partnership Deed / Docs</label>
                                        <input type="file" name="filePartnershipDeed" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 19. Multinational Company --}}
                        <div class="row serial-row align-items-start">
                            <div class="col-md-5 serial-label">
                                19. Multinational Company
                                <span class="serial-sub">(Joint Venture Agreement, Work Permit, Approval of BIDAS, Certificate of Incorporation, MOA &amp; AOA, Form-XII &amp; X, Indenting license, Passport Copy)</span>
                            </div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Multinational Details / Note</label>
                                        <input type="text" name="multinationalDetails" class="form-control form-control-sm" placeholder="Multinational details (if applicable)">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Indenting License / Multinational Docs</label>
                                        <input type="file" name="fileIndentingLicense" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 20. Cell Number of Owner & Office --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">20. Cell Number of Owner</div>
                            <div class="col-md-7">
                                <div class="row g-2 align-items-center">
                                    <div class="col-sm-6">
                                        <input type="text" name="memberPhoneNo" class="form-control form-control-sm" placeholder="Owner Cell Number">
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-group input-group-sm" style="height:auto; margin:0;">
                                            <span class="input-group-text">Office :</span>
                                            <input type="text" name="contactCompanyNumber" class="form-control" placeholder="Office Phone / Cell">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 21. E-Mail ID --}}
                        <div class="row serial-row align-items-center">
                            <div class="col-md-5 serial-label">
                                21. E-Mail ID <span class="text-danger">*</span>
                            </div>
                            <div class="col-md-7">
                                <input type="email" name="memberEmail" class="form-control form-control-sm" placeholder="example@company.com">
                            </div>
                        </div>

                        {{-- 22. Member Admission Fee Deposit Receipt --}}
                        <div class="row serial-row align-items-start">
                            <div class="col-md-5 serial-label">22. Member Admission Fee Deposit Receipt</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <input type="text" name="bankBranceName" class="form-control form-control-sm" placeholder="Bank &amp; Branch Name">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" name="moneyReceiptNo" class="form-control form-control-sm" placeholder="Deposit Receipt / Slip No.">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="number" name="totalAmount" class="form-control form-control-sm" placeholder="Amount (BDT)">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="date" name="paymentDate" class="form-control form-control-sm" title="Deposit Date">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="file" name="fileSlip" class="form-control form-control-sm" title="Upload Deposit Receipt">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 23. Nominee (Smart/NID Card) --}}
                        <div class="row serial-row align-items-start">
                            <div class="col-md-5 serial-label">23. Nominee (Smart/NID Card)</div>
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <input type="text" name="nomineeName" class="form-control form-control-sm" placeholder="Nominee Name">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="nomineeNID" class="form-control form-control-sm" placeholder="Nominee NID / Smart Card No.">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="nomineeRelation" class="form-control form-control-sm" placeholder="Relation">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Nominee NID/Smart Card Copy</label>
                                        <input type="file" name="fileNomineeNID" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small text-muted mb-0">Nominee Photo</label>
                                        <input type="file" name="fileNomineePhoto" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Page 2 Section: Imported Companies Details --}}
                    <div class="mt-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm imported-table mb-2" id="importedCompaniesTable">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="py-2 fs-6">Imported Companies Details</th>
                                    </tr>
                                    <tr>
                                        <th style="width: 70px;">Sl. No.</th>
                                        <th>Name of Company (Exporter)</th>
                                        <th>Address (Exporter)</th>
                                        <th>Product Name</th>
                                        <th>Country</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        <td class="text-center align-middle fw-semibold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}.</td>
                                        <td><input type="text" name="imported_companies[{{ $i }}][company_name]" class="form-control form-control-sm border-0" placeholder="Exporter company name"></td>
                                        <td><input type="text" name="imported_companies[{{ $i }}][address]" class="form-control form-control-sm border-0" placeholder="Exporter address"></td>
                                        <td><input type="text" name="imported_companies[{{ $i }}][product_name]" class="form-control form-control-sm border-0" placeholder="Product name"></td>
                                        <td><input type="text" name="imported_companies[{{ $i }}][country]" class="form-control form-control-sm border-0" placeholder="Country"></td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 24. Trading Brand (Products/Service) --}}
                    <div class="row serial-row align-items-center mt-2">
                        <div class="col-md-5 serial-label">24. Trading Brand (Products/Service)</div>
                        <div class="col-md-7">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="poultryDairyFisheries" id="tradingBrandCheck" value="1" checked>
                                <label class="form-check-label small" for="tradingBrandCheck">
                                    Agro Feed (Poultry, Dairy &amp; Fisheries) Ingredients, Feed Supplement &amp; Feed Additives.
                                </label>
                            </div>
                            <input type="text" name="tradingBrandOthers" class="form-control form-control-sm" placeholder="Other trading brand / products (if any)">
                        </div>
                    </div>

                    {{-- 25. Major Area of Business Activity --}}
                    <div class="row serial-row align-items-center">
                        <div class="col-md-5 serial-label">25. Major Area of Business Activity</div>
                        <div class="col-md-7">
                            <input type="text" name="majorBusinessActivity" class="form-control form-control-sm" value="Import, Trading, Supply & Local Manufacture.">
                        </div>
                    </div>

                    {{-- Reference or Recommendation Information --}}
                    <div class="section-box-heading">
                        <span>Reference or Recommendation Information</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="fw-bold mb-2 text-dark">
                                    <i class="far fa-check-square text-success me-1"></i> Proposed by BAFIITA Members
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Name of Company</label>
                                    <input type="text" name="kOneCompanyName" class="form-control form-control-sm">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Membership Number</label>
                                    <input type="text" name="kOneMembershipNo" class="form-control form-control-sm">
                                </div>
                                <div>
                                    <label class="form-label small mb-1">Name of Proposer (Optional)</label>
                                    <input type="text" name="kOneMemberName" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="fw-bold mb-2 text-dark">
                                    <i class="far fa-check-square text-success me-1"></i> Seconded by BAFIITA Members
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Name of Company</label>
                                    <input type="text" name="kTwoCompanyName" class="form-control form-control-sm">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Membership Number</label>
                                    <input type="text" name="kTwoMembershipNo" class="form-control form-control-sm">
                                </div>
                                <div>
                                    <label class="form-label small mb-1">Name of Seconded Member (Optional)</label>
                                    <input type="text" name="kTwoMemberName" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Declaration --}}
                    <div class="section-box-heading">
                        <span>Declaration</span>
                    </div>

                    <div class="declaration-box mb-3">
                        <p class="mb-2">
                            All the details and information provided in this form are true and complete. I/we hereby declare that the above information is correct and we will Abide by rules and regulations of the Bangladesh Agro Feed Ingredients Importers and Traders Association (BAFIITA). I also agree that if any information found false, the association have the right to cancel my membership without showing any clarification or notice.
                        </p>
                        <div class="row g-3 align-items-center mt-1">
                            <div class="col-md-7">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="declarationAgree" name="declaration_agree" value="1" checked required>
                                    <label class="form-check-label fw-semibold" for="declarationAgree">
                                        I/we agree to the above declaration.
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small text-muted mb-1">Applicant Signature Image (Optional)</label>
                                <input type="file" name="fileApplicantSignature" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                    </div>

                    {{--
                        Extra fields not present in the official PDF application form are commented out below:
                        - memebrDOB (Date of Birth)
                        - memebrGender (Gender)
                        - memebrBloodGroup (Blood Group)
                        - memebrLifePartner (Separate Husband/Spouse Name)
                        - qualificationName / fileEducationCertificate (Education Qualification)
                        - contactCompanyName / contactCompanyEmail (Duplicate company contact fields)
                        - nomineeFather / nomineeMother / nomineeDesignation / fileNomineeSignature
                        - fileCompanyLogo / fileVisitingCard
                        - description (Verified by BAFIITA Secretariat - For office use only)
                    --}}

                    <div class="d-grid mt-4 mb-3">
                        <button type="submit" class="btn btn-success btn-lg rounded-1 fw-bold">
                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                        </button>
                    </div>

                </div>

                {{-- Footer matching PDF --}}
                <div class="bafiita-footer-bar d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div><strong>BAFIITA Secretariat :</strong></div>
                    <div>Plot: 1/10, Lalmatia Housing Estate, Block: E, Basic Rose Ville (1<sup>st</sup> Floor), Flat: B-1, Satmasjid Road, Mohammadpur, Dhaka-1207</div>
                    <div>E-mail : bafiita.association@gmail.com | Cell No : 01727 212747, 01540335327 | Web : www.bafiita.org</div>
                </div>
            </form>
        </div>
    </div>

    <input type="hidden" id="display-control" value="0">

    @push('script')
        <script>
            document.getElementById('fileApplicantPhotoInput').addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.getElementById('applicantPhotoPreview');
                        img.src = e.target.result;
                        img.style.display = 'block';
                        document.getElementById('applicantPhotoPlaceholder').style.display = 'none';
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            $(document).ready(function () {
                $("#preloader").hide();
                $('#add-user-form').on('submit', function (event) {
                    event.preventDefault();
                    var url = $(this).attr('data-action');
                    $("#preloader").show();

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: new FormData(this),
                        dataType: 'JSON',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function (response) {
                            $("#preloader").hide();
                            var redirectUrl = response.redirect_url ? response.redirect_url : '{{ route("/") }}';
                            Swal.fire({
                                icon: 'success',
                                title: 'Application Submitted!',
                                text: 'Your membership application has been submitted successfully.',
                                confirmButtonText: 'Continue to Download / Thanks Page',
                                confirmButtonColor: '#009245'
                            }).then(function () {
                                window.location.href = redirectUrl;
                            });
                        },
                        error: function (xhr) {
                            $("#preloader").hide();
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                var errorHtml = '';
                                $.each(xhr.responseJSON.errors, function (field, messages) {
                                    $.each(messages, function (key, value) {
                                        errorHtml += '<li style="color:red; text-align:left;">' + value + '</li>';
                                    });
                                });
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error!',
                                    html: '<ul class="mb-0 ps-3">' + errorHtml + '</ul>',
                                });
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: xhr.responseJSON.message,
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'An error occurred. Please try again later.',
                                });
                            }
                        }
                    });
                });
            });
        </script>
    @endpush

    <div id='preloader' style="background-color: #252525cc;">
        <div id='loader'>
            <span class='loader'>
                <span class='loader-inner'></span>
            </span>
        </div>
    </div>
</x-guest-layout>
