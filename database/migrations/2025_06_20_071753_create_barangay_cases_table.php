<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barangay_cases', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->bigInteger('barangay_profile_id');

            $table->string('case_no');
            $table->date('case_filed_date');
            $table->longText('case_type'); // LIST: See lupon table -> caseType
            $table->string('case_level'); // LIST: MEDIATOR; CONCILIATOR; PANGKAT; CFA
            $table->tinyInteger('case_status'); // 1: PENDING; 2: ON-GOING; 3: SETTLED; 4: DISMISSED; 5: FILED TO COURT;

            $table->tinyInteger('complainant_type')->default(1); // 1: INDIVIDUAL; 2: GROUP;
            $table->string('complainant_group_name')->nullable();
            $table->string('complainant_first_name')->nullable();
            $table->string('complainant_middle_name')->nullable();
            $table->string('complainant_last_name')->nullable();
            $table->string('complainant_address');
            $table->string('complainant_mobile_no');

            $table->tinyInteger('respondent_type')->default(1); // 1: INDIVIDUAL; 2: GROUP;
            $table->string('respondent_group_name')->nullable();
            $table->string('respondent_first_name')->nullable();
            $table->string('respondent_middle_name')->nullable();
            $table->string('respondent_last_name')->nullable();
            $table->string('respondent_address')->nullable();
            $table->string('respondent_mobile_no')->nullable();

            // OTHER DETAILS
            $table->string('action_taken')->nullable(); // LIST: BLANK; MEDIATION; CONCILIATION;
            $table->string('status_of_compliance')->nullable();
            $table->longText('remarks')->nullable(); // See Lupon table -> remarks
            $table->date('initial_confrontation_date')->nullable();
            $table->date('settlement_or_award_date')->nullable();
            $table->date('execution_of_settlement_or_award_date')->nullable();
            $table->string('nature_of_case')->nullable(); // LIST: See lupon table -> civilCriminal
            $table->longText('main_point_of_agreement')->nullable();

            //TEXT INPUT
            $table->longText('summary_of_proceedings')->nullable();
            $table->longText('amicable_settlement')->nullable();

            //PANGKAT ORGANIZATION
            $table->longText('pangkat_chairman')->nullable();
            $table->longText('pangkat_secretary')->nullable();
            $table->longText('pangkat_member')->nullable();

            $table->string('punong_barangay_name', 255)->nullable();
            $table->string('punong_barangay_position', 255)->nullable();
            $table->string('barangay_secretary_name', 255)->nullable();
            $table->string('barangay_secretary_position', 255)->nullable();
            $table->string('lupon_chairman_name', 255)->nullable();
            $table->string('lupon_chairman_position', 255)->nullable();
            $table->string('lupon_secretary_name', 255)->nullable();
            $table->string('lupon_secretary_position', 255)->nullable();
            $table->string('pangkat_chairman_name', 255)->nullable();
            $table->string('pangkat_chairman_position', 255)->nullable();
            $table->string('pangkat_secretary_name', 255)->nullable();
            $table->string('pangkat_secretary_position', 255)->nullable();
            $table->string('pangkat_member_name', 255)->nullable();
            $table->string('pangkat_member_position', 255)->nullable();
            $table->string('warrant_officer_name', 255)->nullable();
            $table->string('warrant_officer_position', 255)->nullable();

            $table->date('mediation_notice_of_hearing_scheduled_date')->nullable();
            $table->time('mediation_notice_of_hearing_scheduled_time')->nullable();

            $table->date('mediation_summons_scheduled_date')->nullable();
            $table->time('mediation_summons_scheduled_time')->nullable();
            $table->text('mediation_summons_warrant_officer')->nullable();

            $table->date('mediation_subpoena_scheduled_date')->nullable();
            $table->time('mediation_subpoena_scheduled_time')->nullable();
            $table->text('mediation_subpoena_persons')->nullable();

            $table->date('mediation_failure_to_appear_complainant_scheduled_date')->nullable();
            $table->time('mediation_failure_to_appear_complainant_scheduled_time')->nullable();

            $table->date('mediation_failure_to_appear_respondent_scheduled_date')->nullable();
            $table->time('mediation_failure_to_appear_respondent_scheduled_time')->nullable();

            $table->date('mediation_concluding_amicable_settlement_scheduled_date')->nullable();
            $table->time('mediation_concluding_amicable_settlement_scheduled_time')->nullable();
            $table->longText('mediation_concluding_amicable_settlement_statement')->nullable();

            $table->date('mediation_concluding_cba_last_hearing_date')->nullable();

            $table->longText('mediation_concluding_arbitration_award_statement')->nullable();

            $table->date('mediation_concluding_repudiation_scheduled_date')->nullable();
            $table->time('mediation_concluding_repudiation_scheduled_time')->nullable();
            $table->longText('mediation_concluding_repudiation_fraud_statement')->nullable();
            $table->longText('mediation_concluding_repudiation_violence_statement')->nullable();
            $table->longText('mediation_concluding_repudiation_intimidation_statement')->nullable();

            $table->date('mediation_concluding_notice_of_execution_last_settlement_date')->nullable();
            $table->longText('mediation_concluding_notice_of_execution_obliged_party')->nullable();
            $table->decimal('mediation_concluding_notice_of_execution_amount', 10, 2)->default(0.00);
            $table->longText('mediation_concluding_notice_of_execution_statement')->nullable();

            $table->date('mediation_concluding_mfe_notice_of_hearing_scheduled_date')->nullable();
            $table->time('mediation_concluding_mfe_notice_of_hearing_scheduled_time')->nullable();

            $table->date('mediation_concluding_motion_for_execution_last_settlement_date')->nullable();

            $table->text('mediation_filing_cfa_lupon_secretary_sworn_by')->nullable();
            $table->text('mediation_filing_cfa_lupon_secretary_on_ground_of')->nullable();

            $table->date('conciliation_notice_for_constitution_of_pangkat_scheduled_date')->nullable();
            $table->time('conciliation_notice_for_constitution_of_pangkat_scheduled_time')->nullable();

            $table->longText('conciliation_notice_to_chosen_pangkat_chairman')->nullable();
            $table->longText('conciliation_notice_to_chosen_pangkat_secretary')->nullable();
            $table->longText('conciliation_notice_to_chosen_pangkat_member')->nullable();

            $table->date('conciliation_notice_of_hearing_scheduled_date')->nullable();
            $table->time('conciliation_notice_of_hearing_scheduled_time')->nullable();

            $table->date('conciliation_notice_of_hearing_subpoena_scheduled_date')->nullable();
            $table->time('conciliation_notice_of_hearing_subpoena_scheduled_time')->nullable();
            $table->text('conciliation_notice_of_hearing_subpoena_persons')->nullable();

            $table->date('conciliation_failure_to_appear_complainant_scheduled_date')->nullable();
            $table->time('conciliation_failure_to_appear_complainant_scheduled_time')->nullable();

            $table->date('conciliation_failure_to_appear_respondent_scheduled_date')->nullable();
            $table->time('conciliation_failure_to_appear_respondent_scheduled_time')->nullable();

            $table->date('conciliation_concluding_amicable_settlement_scheduled_date')->nullable();
            $table->time('conciliation_concluding_amicable_settlement_scheduled_time')->nullable();
            $table->longText('conciliation_concluding_amicable_settlement_statement')->nullable();

            $table->date('conciliation_concluding_cba_last_hearing_date')->nullable();

            $table->longText('conciliation_concluding_arbitration_award_statement')->nullable();

            $table->date('conciliation_concluding_repudiation_scheduled_date')->nullable();
            $table->time('conciliation_concluding_repudiation_scheduled_time')->nullable();
            $table->longText('conciliation_concluding_repudiation_fraud_statement')->nullable();
            $table->longText('conciliation_concluding_repudiation_violence_statement')->nullable();
            $table->longText('conciliation_concluding_repudiation_intimidation_statement')->nullable();

            $table->date('conciliation_concluding_notice_of_execution_last_settlement_date')->nullable();
            $table->longText('conciliation_concluding_notice_of_execution_obliged_party')->nullable();
            $table->decimal('conciliation_concluding_notice_of_execution_amount', 10, 2)->default(0.00);
            $table->longText('conciliation_concluding_notice_of_execution_statement')->nullable();

            $table->date('conciliation_concluding_mfe_notice_of_hearing_scheduled_date')->nullable();
            $table->time('conciliation_concluding_mfe_notice_of_hearing_scheduled_time')->nullable();

            $table->date('conciliation_concluding_mfe_last_settlement_date')->nullable();


            //Default columns for soft deletes and auditing
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangay_cases');
    }
};
