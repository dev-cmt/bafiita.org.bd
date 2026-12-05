<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoCompany extends Model
{
    use HasFactory;
    protected $fillable=[
        'companyName',
        'addressOrganization',
        'warehouseAddress',
        'typeOwnership',
        'typeBusiness',

        'tradeLicenseNo',
        'tradeLicenseDate',
        'eTinNo',
        'eTinDate',
        'vatRegistrationNo',
        'vatRegistrationDate',
        'dlsLicenseNo',
        'dlsLicenseDate',
        'ircCertificateNo',
        'ircCertificateDate',
        'rjscIncorporationNo',
        'rjscIncorporationDate',
        'partnershipDetails',
        'multinationalDetails',
        'importedCompanies',

        'poultryDairyFisheries',
        'tradingBrandOthers',
        'majorBusinessActivity',

        'contactCompanyName',
        'contactCompanyAddress',
        'contactCompanyNumber',
        'contactCompanyEmail',
        'designation',
        'web_url',

        'status',
        'member_id',
    ];

    protected $casts = [
        'importedCompanies' => 'array',
    ];
}
