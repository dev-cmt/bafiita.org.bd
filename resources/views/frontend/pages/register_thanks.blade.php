<x-guest-layout>
    <div class="bg-dark d-flex align-items-center" style="min-height: 100vh; background-image: url('{{ asset('public/images') }}/pages/registation-bg.jpg'); background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                        <div class="text-white text-center py-4 px-3" style="background-color: #009245;">
                            <img src="{{ asset('public/images') }}/logo.png" alt="BAFIITA Logo" style="width: 78px; background: #fff; border-radius: 50%; padding: 4px;" class="mb-2">
                            <h4 class="fw-bold mb-1">Thank You for Your Membership Application!</h4>
                            <p class="mb-0 small">Bangladesh Agro Feed Ingredients Importers &amp; Traders Association (BAFIITA)</p>
                        </div>

                        <div class="card-body p-4 p-md-5 bg-white">
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="fas fa-check-circle fa-lg me-3"></i>
                                <div>
                                    Your membership application has been submitted successfully and is currently pending review by the BAFIITA Secretariat &amp; Membership Selection Committee.
                                </div>
                            </div>

                            <div class="border rounded p-3 mb-4 bg-light">
                                <h6 class="fw-bold text-success mb-3">Application Summary</h6>
                                <div class="row g-2 small">
                                    <div class="col-sm-6">
                                        <span class="text-muted">Applicant / Owner Name:</span><br>
                                        <strong>{{ $user->infoPersonal->memebrName ?? $user->name }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted">Business Organization:</span><br>
                                        <strong>{{ $user->infoCompany->companyName ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted">Membership Type:</span><br>
                                        <strong>{{ $user->memberType->name ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted">E-Mail ID:</span><br>
                                        <strong>{{ $user->email }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted">Cell Number:</span><br>
                                        <strong>{{ $user->infoPersonal->memberPhoneNo ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted">Submitted Date:</span><br>
                                        <strong>{{ $user->created_at ? $user->created_at->format('d M, Y') : now()->format('d M, Y') }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-3 justify-content-center">
                                <a href="{{ $downloadUrl }}" class="btn btn-success btn-lg px-4 fw-semibold">
                                    <i class="fas fa-file-pdf me-2"></i>Download Application Form (A4 PDF)
                                </a>
                                <a href="{{ route('/') }}" class="btn btn-outline-secondary btn-lg px-4">
                                    <i class="fas fa-home me-2"></i>Back to Home
                                </a>
                            </div>
                        </div>

                        <div class="text-center text-white py-2 px-3 small" style="background-color: #009245;">
                            BAFIITA Secretariat: 1/10, Lalmatia Housing Estate, Block: E, Basic Rose Ville (1st Floor), Flat: B-1, Mohammadpur, Dhaka-1207 | Web: www.bafiita.org
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
