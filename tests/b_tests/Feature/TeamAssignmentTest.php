<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Tests\TestCase;
/**
 * Covers the fresh-install lead assignment block reported in issue #3 and the
 * business mode switch that made issue #4 look like missing files.
 */
class TeamAssignmentTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_admin_is_assignable_on_a_fresh_single_user_installOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_admin_can_create_a_lead_assigned_to_themselvesOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_deactivated_members_are_not_offered_for_new_leadsOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_editing_keeps_a_deactivated_current_owner_selectableOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_deleting_a_member_reassigns_their_records_instead_of_cascadingOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_deleting_a_member_frees_their_email_for_reuseOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_deletion_requires_a_reassignment_targetOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_records_cannot_be_reassigned_to_the_member_being_deletedOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_admin_cannot_delete_their_own_accountOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_the_last_admin_cannot_be_deletedOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_business_mode_switch_requires_typed_confirmationOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_business_mode_switches_when_confirmedOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_business_mode_switch_does_not_touch_existing_recordsOperation;
    use \Tests\Feature\Concerns\TeamAssignmentTest\Test_non_admin_cannot_switch_business_modeOperation;
}
