<x-app-layout>
    @php
        $personalNid = old('memebrNID', $infoPersonal->memebrNID ?? $infoPersonal->nid_no ?? '');
        $personalDob = old('memebrDOB', $infoPersonal->memebrDOB ?? $infoPersonal->dob ?? '');
        $personalFather = old('memebrFatherName', $infoPersonal->memebrFatherName ?? $infoPersonal->father_name ?? '');
        $personalMother = old('memebrMotherName', $infoPersonal->memebrMotherName ?? $infoPersonal->mother_name ?? '');
        $personalGender = old('memebrGender', $infoPersonal->memebrGender ?? $infoPersonal->gender ?? '');
        $personalBlood = old('memebrBloodGroup', $infoPersonal->memebrBloodGroup ?? $infoPersonal->blood_group ?? '');
        $personalPresent = old('present_address', $infoPersonal->present_address ?? '');
        $personalPermanent = old('parmanent_address', $infoPersonal->parmanent_address ?? '');
        $personalPhone = old('memberPhoneNo', $infoPersonal->memberPhoneNo ?? $infoPersonal->contact_number ?? '');

        $companyName = old('companyName', $infoCompany->companyName ?? $infoCompany->company_name ?? '');
        $companyEmail = old('contactCompanyEmail', $infoCompany->contactCompanyEmail ?? $infoCompany->company_email ?? '');
        $companyPhone = old('contactCompanyNumber', $infoCompany->contactCompanyNumber ?? $infoCompany->company_phone ?? '');
        $companyAddress = old('addressOrganization', $infoCompany->addressOrganization ?? $infoCompany->address ?? '');

        $doc = $user->infoDocument;
        $docEdu = optional($doc)->edu_certificate ?? optional($doc)->fileEducationCertificate;
        $docTrade = optional($doc)->trade_licence ?? optional($doc)->fileTradeLicense;
        $docTin = optional($doc)->tin_certificate ?? optional($doc)->fileTaxCertificate;
        $docNid = optional($doc)->nid_photo_copy ?? optional($doc)->fileMemberNID;
        $docPassport = optional($doc)->passport_photo ?? optional($doc)->fileApplicantPhoto;
        $docStu = optional($doc)->stu_id_copy;
        $docExperience = optional($doc)->experience_certificate;
        $docRecommend = optional($doc)->recoment_letter;
    @endphp

    <div class="container-fluid py-4 profile-edit-page">
        <div class="row justify-content-center">
            <div class="col-xl-11">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <div class="card-header profile-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h3 class="mb-1">Edit {{ $user->memberType->name ?? 'Member' }} Profile</h3>
                            <p class="mb-0">Update your profile, documents, and social links from one place.</p>
                        </div>
                        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">
                            <i class="fa fa-reply me-1"></i> Back
                        </a>
                    </div>

                    <div class="card-body p-4">
                        @if (session()->has('messege'))
                            <div class="alert alert-success mb-4">{{ session()->get('messege') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('info_member.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="flow-nav mb-4">
                                <a href="#section-personal" class="flow-link">1. Personal</a>
                                <a href="#section-academic" class="flow-link">2. Academic</a>
                                <a href="#section-business" class="flow-link">3. Business</a>
                                <a href="#section-student" class="flow-link">4. Student</a>
                                <a href="#section-documents" class="flow-link">5. Documents</a>
                                <a href="#section-other" class="flow-link">6. Other</a>
                            </div>

                            <div class="section-card mb-4" id="section-personal">
                                <h5 class="section-title">Personal Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" name="memberPhoneNo" class="form-control @error('memberPhoneNo') is-invalid @enderror" value="{{ $personalPhone }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" name="memebrDOB" class="form-control @error('memebrDOB') is-invalid @enderror" value="{{ $personalDob }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">NID Number</label>
                                        <input type="text" name="memebrNID" class="form-control @error('memebrNID') is-invalid @enderror" value="{{ $personalNid }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Father's Name</label>
                                        <input type="text" name="memebrFatherName" class="form-control @error('memebrFatherName') is-invalid @enderror" value="{{ $personalFather }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mother's Name</label>
                                        <input type="text" name="memebrMotherName" class="form-control @error('memebrMotherName') is-invalid @enderror" value="{{ $personalMother }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Gender</label>
                                        <select name="memebrGender" class="form-select @error('memebrGender') is-invalid @enderror">
                                            <option value="">Select</option>
                                            <option value="0" {{ (string) $personalGender === '0' ? 'selected' : '' }}>Male</option>
                                            <option value="1" {{ (string) $personalGender === '1' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Blood Group</label>
                                        <select name="memebrBloodGroup" class="form-select @error('memebrBloodGroup') is-invalid @enderror">
                                            <option value="">Select</option>
                                            <option value="1" {{ (string) $personalBlood === '1' ? 'selected' : '' }}>A+</option>
                                            <option value="2" {{ (string) $personalBlood === '2' ? 'selected' : '' }}>A-</option>
                                            <option value="3" {{ (string) $personalBlood === '3' ? 'selected' : '' }}>B+</option>
                                            <option value="4" {{ (string) $personalBlood === '4' ? 'selected' : '' }}>B-</option>
                                            <option value="5" {{ (string) $personalBlood === '5' ? 'selected' : '' }}>AB+</option>
                                            <option value="6" {{ (string) $personalBlood === '6' ? 'selected' : '' }}>AB-</option>
                                            <option value="7" {{ (string) $personalBlood === '7' ? 'selected' : '' }}>O+</option>
                                            <option value="8" {{ (string) $personalBlood === '8' ? 'selected' : '' }}>O-</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Present Address</label>
                                        <textarea name="present_address" rows="2" class="form-control @error('present_address') is-invalid @enderror">{{ $personalPresent }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Permanent Address</label>
                                        <textarea name="parmanent_address" rows="2" class="form-control @error('parmanent_address') is-invalid @enderror">{{ $personalPermanent }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="section-card mb-4" id="section-academic">
                                <h5 class="section-title">Academic Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">University/Institute</label>
                                        <input type="text" name="institute" class="form-control @error('institute') is-invalid @enderror" value="{{ old('institute', $infoAcademic->institute ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Qualification</label>
                                        <select name="mast_qualification_id" class="form-select @error('mast_qualification_id') is-invalid @enderror">
                                            <option value="">Please select</option>
                                            @foreach ($qualification as $item)
                                                <option value="{{ $item->id }}" {{ (string) old('mast_qualification_id', $infoAcademic->mast_qualification_id ?? '') === (string) $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Subject</label>
                                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', $infoAcademic->subject ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Passing Year</label>
                                        <input type="number" name="passing_year" class="form-control @error('passing_year') is-invalid @enderror" value="{{ old('passing_year', $infoAcademic->passing_year ?? '') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Other Qualification</label>
                                        <textarea name="other_qualification" rows="2" class="form-control @error('other_qualification') is-invalid @enderror">{{ old('other_qualification', $infoAcademic->other_qualification ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            @if ($user->member_type_id != 5 || is_null($user->member_type_id) || !empty($companyName))
                                <div class="section-card mb-4" id="section-business">
                                    <h5 class="section-title">Business Information</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Company Name</label>
                                            <input type="text" name="companyName" class="form-control" value="{{ $companyName }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Designation</label>
                                            <input type="text" name="designation" class="form-control" value="{{ old('designation', $infoCompany->designation ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Company Email</label>
                                            <input type="email" name="contactCompanyEmail" class="form-control" value="{{ $companyEmail }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Company Phone</label>
                                            <input type="text" name="contactCompanyNumber" class="form-control" value="{{ $companyPhone }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Company Address</label>
                                            <textarea name="addressOrganization" rows="2" class="form-control">{{ $companyAddress }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Website</label>
                                            <textarea name="web_url" rows="2" class="form-control">{{ old('web_url', $infoCompany->web_url ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($user->member_type_id == 5 || is_null($user->member_type_id) || !is_null($infoStudent))
                                <div class="section-card mb-4" id="section-student">
                                    <h5 class="section-title">Student Information</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">University/Institute</label>
                                            <input type="text" name="student_institute" class="form-control" value="{{ old('student_institute', $infoStudent->student_institute ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Semester</label>
                                            <input type="text" name="semester" class="form-control" value="{{ old('semester', $infoStudent->semester ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Head Faculty Name</label>
                                            <input type="text" name="head_faculty_name" class="form-control" value="{{ old('head_faculty_name', $infoStudent->head_faculty_name ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Head Faculty Number</label>
                                            <input type="text" name="head_faculty_number" class="form-control" value="{{ old('head_faculty_number', $infoStudent->head_faculty_number ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="section-card mb-4" id="section-documents">
                                <h5 class="section-title">Documents</h5>
                                <p class="text-muted small mb-3">Maximum file size: 10 MB per attachment.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Educational Certificates</label>
                                        <input type="file" name="edu_certificate" class="form-control">
                                        @if ($doc && $docEdu)
                                            <a href="{{ route('document-edu-certificate.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                        @endif
                                    </div>
                                    @if ($user->member_type_id != 5)
                                        <div class="col-md-6">
                                            <label class="form-label">Trade Licence</label>
                                            <input type="file" name="trade_licence" class="form-control">
                                            @if ($doc && $docTrade)
                                                <a href="{{ route('document-trade-licence.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">TIN Certificate</label>
                                            <input type="file" name="tin_certificate" class="form-control">
                                            @if ($doc && $docTin)
                                                <a href="{{ route('document-tin-certificate.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">NID Photo Copy</label>
                                            <input type="file" name="nid_photo_copy" class="form-control">
                                            @if ($doc && $docNid)
                                                <a href="{{ route('document-nid-photo-copy.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($user->member_type_id == 5)
                                        <div class="col-md-6">
                                            <label class="form-label">Student ID Copy</label>
                                            <input type="file" name="stu_id_copy" class="form-control">
                                            @if ($doc && $docStu)
                                                <a href="{{ route('document-stu-id-copy.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Recommendation Letter</label>
                                            <input type="file" name="recoment_letter" class="form-control">
                                            @if ($doc && $docRecommend)
                                                <a href="{{ route('document-recoment-letter.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                    @endif
                                    @if (in_array((int) $user->member_type_id, [1, 2]))
                                        <div class="col-md-6">
                                            <label class="form-label">Experience Certificate</label>
                                            <input type="file" name="experience_certificate" class="form-control">
                                            @if ($doc && $docExperience)
                                                <a href="{{ route('document-experience-certificate.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="col-md-6">
                                        <label class="form-label">Passport Photo</label>
                                        <input type="file" name="passport_photo" class="form-control">
                                        @if ($doc && $docPassport)
                                            <a href="{{ route('document-passport-photo.download', $doc->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">Download current file</a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="section-card mb-4" id="section-other">
                                <h5 class="section-title">Other Information</h5>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">About Me</label>
                                        <textarea name="about_me" rows="3" class="form-control">{{ old('about_me', $infoOther->about_me ?? '') }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Facebook URL</label>
                                        <input type="text" name="facebook_url" class="form-control" value="{{ old('facebook_url', $infoOther->facebook_url ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Youtube URL</label>
                                        <input type="text" name="youtube_url" class="form-control" value="{{ old('youtube_url', $infoOther->youtube_url ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Twitter URL</label>
                                        <input type="text" name="twitter_url" class="form-control" value="{{ old('twitter_url', $infoOther->twitter_url ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Instagram URL</label>
                                        <input type="text" name="instagram_url" class="form-control" value="{{ old('instagram_url', $infoOther->instagram_url ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="text" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $infoOther->linkedin_url ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-save px-4 py-2">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .profile-edit-page {
            --theme-ink: #1f2937;
            --theme-primary: #0d6efd;
            --theme-soft: #f8f9fa;
            --theme-border: #e9ecef;
            --theme-muted: #6c757d;
        }

        .profile-header {
            background: linear-gradient(110deg, #1f2937 0%, #111827 100%);
            color: #fff;
            border-bottom: 0;
            padding: 1.4rem 1.6rem;
        }

        .profile-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .profile-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .flow-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
            padding: 0.75rem;
            border: 1px solid var(--theme-border);
            border-radius: 10px;
            background: #fff;
        }

        .flow-link {
            display: inline-block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--theme-muted);
            border: 1px solid var(--theme-border);
            border-radius: 20px;
            padding: 0.28rem 0.7rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .flow-link:hover {
            color: #fff;
            border-color: var(--theme-primary);
            background: var(--theme-primary);
        }

        .section-card {
            background: #fff;
            border: 1px solid var(--theme-border);
            border-left: 4px solid var(--theme-primary);
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
        }

        .section-title {
            color: var(--theme-ink);
            font-weight: 700;
            margin-bottom: 0.9rem;
            font-size: 1rem;
            padding-left: 0.2rem;
        }

        .profile-edit-page .form-label {
            font-weight: 600;
            color: #334e68;
            margin-bottom: 0.35rem;
        }

        .profile-edit-page .form-control,
        .profile-edit-page .form-select {
            border-radius: 10px;
            border: 1px solid #cad7df;
        }

        .profile-edit-page .form-control:focus,
        .profile-edit-page .form-select:focus {
            border-color: var(--theme-primary);
            box-shadow: 0 0 0 0.16rem rgba(13, 110, 253, 0.16);
        }

        .btn-save {
            background: var(--theme-primary);
            border: 0;
            color: #fff;
            font-weight: 700;
            border-radius: 10px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-save:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.28);
        }

        @media (max-width: 767.98px) {
            .profile-header {
                padding: 1rem;
            }

            .section-card {
                padding: 0.85rem;
            }
        }
    </style>
</x-app-layout>
