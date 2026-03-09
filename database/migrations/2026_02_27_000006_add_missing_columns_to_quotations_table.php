<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (!Schema::hasColumn('quotations', 'vat_percent')) {
                $table->decimal('vat_percent', 10, 2)->default(0)->after('discount_amount');
            }
            if (!Schema::hasColumn('quotations', 'vat_amount')) {
                $table->decimal('vat_amount', 10, 2)->default(0)->after('vat_percent');
            }
            if (!Schema::hasColumn('quotations', 'tax_percent')) {
                $table->decimal('tax_percent', 10, 2)->default(0)->after('vat_amount');
            }
            if (!Schema::hasColumn('quotations', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('tax_percent');
            }
            if (!Schema::hasColumn('quotations', 'installation_charge')) {
                $table->decimal('installation_charge', 10, 2)->default(0)->after('tax_amount');
            }
            if (!Schema::hasColumn('quotations', 'round_off')) {
                $table->decimal('round_off', 10, 2)->default(0)->after('installation_charge');
            }

            if (!Schema::hasColumn('quotations', 'client_name')) {
                $table->string('client_name')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('quotations', 'client_designation')) {
                $table->string('client_designation')->nullable()->after('client_name');
            }
            if (!Schema::hasColumn('quotations', 'client_address')) {
                $table->text('client_address')->nullable()->after('client_designation');
            }
            if (!Schema::hasColumn('quotations', 'client_phone')) {
                $table->string('client_phone')->nullable()->after('client_address');
            }
            if (!Schema::hasColumn('quotations', 'client_email')) {
                $table->string('client_email')->nullable()->after('client_phone');
            }
            if (!Schema::hasColumn('quotations', 'attention_to')) {
                $table->string('attention_to')->nullable()->after('client_email');
            }
            if (!Schema::hasColumn('quotations', 'body_content')) {
                $table->longText('body_content')->nullable()->after('attention_to');
            }
            if (!Schema::hasColumn('quotations', 'terms_conditions')) {
                $table->longText('terms_conditions')->nullable()->after('body_content');
            }
            if (!Schema::hasColumn('quotations', 'subject')) {
                $table->string('subject')->nullable()->after('terms_conditions');
            }

            if (!Schema::hasColumn('quotations', 'company_name')) {
                $table->string('company_name')->nullable()->after('subject');
            }
            if (!Schema::hasColumn('quotations', 'company_phone')) {
                $table->string('company_phone')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('quotations', 'company_email')) {
                $table->string('company_email')->nullable()->after('company_phone');
            }
            if (!Schema::hasColumn('quotations', 'company_website')) {
                $table->string('company_website')->nullable()->after('company_email');
            }
            if (!Schema::hasColumn('quotations', 'company_address')) {
                $table->text('company_address')->nullable()->after('company_website');
            }
            if (!Schema::hasColumn('quotations', 'logo')) {
                $table->string('logo')->nullable()->after('company_address');
            }

            if (!Schema::hasColumn('quotations', 'signatory_user_id')) {
                $table->foreignId('signatory_user_id')->nullable()->after('logo')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('quotations', 'signatory_name')) {
                $table->string('signatory_name')->nullable()->after('signatory_user_id');
            }
            if (!Schema::hasColumn('quotations', 'signatory_designation')) {
                $table->string('signatory_designation')->nullable()->after('signatory_name');
            }
            if (!Schema::hasColumn('quotations', 'signatory_photo')) {
                $table->string('signatory_photo')->nullable()->after('signatory_designation');
            }
            if (!Schema::hasColumn('quotations', 'additional_enclosed')) {
                $table->text('additional_enclosed')->nullable()->after('signatory_photo');
            }

            if (!Schema::hasColumn('quotations', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (Schema::hasColumn('quotations', 'deleted_at')) {
                $table->dropSoftDeletes();
            }

            if (Schema::hasColumn('quotations', 'signatory_user_id')) {
                $table->dropConstrainedForeignId('signatory_user_id');
            }

            $columns = [
                'vat_percent',
                'vat_amount',
                'tax_percent',
                'tax_amount',
                'installation_charge',
                'round_off',
                'client_name',
                'client_designation',
                'client_address',
                'client_phone',
                'client_email',
                'attention_to',
                'body_content',
                'terms_conditions',
                'subject',
                'company_name',
                'company_phone',
                'company_email',
                'company_website',
                'company_address',
                'logo',
                'signatory_name',
                'signatory_designation',
                'signatory_photo',
                'additional_enclosed',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('quotations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

