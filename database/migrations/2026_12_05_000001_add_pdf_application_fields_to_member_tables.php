<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('info_companies', function (Blueprint $table) {
            if (!Schema::hasColumn('info_companies', 'warehouseAddress')) {
                $table->string('warehouseAddress')->nullable()->after('addressOrganization');
            }
            if (!Schema::hasColumn('info_companies', 'dlsLicenseNo')) {
                $table->string('dlsLicenseNo')->nullable()->after('vatRegistrationDate');
            }
            if (!Schema::hasColumn('info_companies', 'dlsLicenseDate')) {
                $table->date('dlsLicenseDate')->nullable()->after('dlsLicenseNo');
            }
            if (!Schema::hasColumn('info_companies', 'partnershipDetails')) {
                $table->string('partnershipDetails')->nullable()->after('rjscIncorporationDate');
            }
            if (!Schema::hasColumn('info_companies', 'multinationalDetails')) {
                $table->string('multinationalDetails')->nullable()->after('partnershipDetails');
            }
            if (!Schema::hasColumn('info_companies', 'importedCompanies')) {
                $table->longText('importedCompanies')->nullable()->after('multinationalDetails');
            }
            if (!Schema::hasColumn('info_companies', 'majorBusinessActivity')) {
                $table->string('majorBusinessActivity')->nullable()->after('tradingBrandOthers');
            }
        });

        Schema::table('info_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('info_documents', 'fileDlsLicense')) {
                $table->string('fileDlsLicense')->nullable()->after('fileVatRegistration');
            }
            if (!Schema::hasColumn('info_documents', 'fileFormXiiX')) {
                $table->string('fileFormXiiX')->nullable()->after('fileArticlesCopy');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('info_companies', function (Blueprint $table) {
            $columns = [
                'warehouseAddress',
                'dlsLicenseNo',
                'dlsLicenseDate',
                'partnershipDetails',
                'multinationalDetails',
                'importedCompanies',
                'majorBusinessActivity',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('info_companies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('info_documents', function (Blueprint $table) {
            $columns = [
                'fileDlsLicense',
                'fileFormXiiX',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('info_documents', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
