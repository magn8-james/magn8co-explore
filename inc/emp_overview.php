<?php

$sector = $scdb->get_var("SELECT name FROM sectors WHERE ID = '" . $employer->sector . "';");
$coverage = $scdb->get_var("SELECT name FROM coverages WHERE ID = '" . $employer->coverage . "';");
$owner = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS fullName FROM admin_users WHERE userID = '" . $employer->intID . "';");

$financeRoleIDs = [1, 2, 4, 5];

$employerStaffID = $scdb->get_var("SELECT employerStaff from admin_users WHERE userID = " . $auid);

$contactRoleID = $scdb->get_var("SELECT contactRole FROM employer_contacts WHERE ID = '" . $employerStaffID . "'");

$showFinance = in_array($contactRoleID, $financeRoleIDs);
?>
<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0">
                        <div><i class="fas fa-id-badge mr-3"></i> Company Details</div>
                    </h4> <a href="edit-employer.php?eid=<?= $eid; ?>" title="Edit Company" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                </div>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Name:</strong></div>
                    <div class="col-8 text-right"><?= $employer->companyName; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Companies House:</strong></div>
                    <div class="col-8 text-right"><?= $employer->companiesHouse ?? "None"; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Email:</strong></div>
                    <div class="col-8 text-right"><?= $employer->companyEmail; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Tel:</strong></div>
                    <div class="col-8 text-right"><?= $employer->companyTel; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Employees:</strong></div>
                    <div class="col-8 text-right"><?= $employer->employeeCount != 0 ? $employer->employeeCount : "Unknown"; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Sector:</strong></div>
                    <div class="col-8 text-right"><?= $sector; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Internal Owner:</strong></div>
                    <div class="col-8 text-right"><?= $owner; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Address:</strong></div>
                    <div class="col-8 text-right"><?= $employer->address1 . ", " . $employer->address2 . ", " . $employer->address3 . ", " . $employer->postcode; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Location:</strong></div>
                    <div class="col-8 text-right"><?= $coverage; ?></div>
                </div>
                <hr class="my-0">
                <?php if ($aul == 1 || $account->mainEmployer == 1 || ($aul == 22 && $showFinance)): ?>
                    <div class="row py-2">
                        <div class="col-4 d-flex align-items-center"><strong>Account Name:</strong></div>
                        <div class="col-8 text-right"><?= htmlspecialchars($employer->accountName); ?></div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-4 d-flex align-items-center"><strong>Account Number:</strong></div>
                        <div class="col-8 text-right"><?= htmlspecialchars($employer->accountNumber); ?></div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-4 d-flex align-items-center"><strong>Sort Code:</strong></div>
                        <div class="col-8 text-right"><?= htmlspecialchars($employer->sortCode); ?></div>
                    </div>
                    <hr class="my-0">
                <?php endif; ?>

                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Add Apprentice:</strong></div>
                    <div class="col-8">
                        <button type="button" class="btn btn-block btn-success" id="addEmployerLearner">Add Apprentice</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>

        
        <form method="POST" class="card">
            <div class="card-body">
                <div class="d-flex section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0"><i class="fas fa-id-badge mr-3"></i> Move Employer</h4>
                </div>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Move Under:</strong></div>
                    <div class="col-8 text-right">
                        <select name="parent" class="form-control" required>
                            <option value="">--- Please Select ---</option>
                            <?php
                                $parents = $scdb->get_results("SELECT * FROM employers WHERE ID != '" . $employer->ID . "' AND active = 1;");
                                foreach ($parents as $key => $parent) 
                                {
                            ?>
                                    <option value="<?= $parent->ID; ?>"><?= $parent->companyName; ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4 d-flex align-items-center"><strong>Move Employer:</strong></div>
                    <div class="col-8">
                        <button type="submit" class="btn btn-block btn-success" name="moveEmployer" value="moveEmployer">Move Employer</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Staff</h4>
                <hr class="mt-2 mb-0">
                <?php
                $contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $eid . " ORDER BY contactName ASC");
                foreach ($contacts as $contact) {
                    $staffAccount = $scdb->get_row("SELECT * FROM admin_users WHERE employerStaff = '" . $contact->ID . "';");
                    $empRole = $scdb->get_row("SELECT * FROM employer_roles WHERE active = 1 AND ID = '" . $contact->contactRole . "';");
                ?>
                    <div class="py-2">
                        <div class="d-flex justify-content-between">
                            <h4><strong><?= $contact->contactName; ?></strong></h4>
                            <h5><?= $empRole->roleName; ?></h5>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4"><strong>Email:</strong></div>
                            <div class="col-8 text-right"><a href="mailto:<?= $contact->contactEmail; ?>"><?= $contact->contactEmail; ?></a></div>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4"><strong>Phone:</strong></div>
                            <div class="col-8 text-right"><?= $contact->contactTel; ?></div>
                        </div>

                        <form method="POST" class="row pt-1">
                            <div class="col-6 offset-6 mb-2">
                                <button type="submit" class="btn btn-block btn-danger" name="resendAccountEmail" value="<?= $contact->ID; ?>">
                                    Resend Account Email
                                </button>
                            </div>
                        </form>

                        <form method="POST" class="row pt-1">
                            <?php
                            if ($aul != 22) {
                                if (!$staffAccount) {
                            ?>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-block btn-success" name="createStaffAccount" value="<?= $contact->ID; ?>">Create Account</button>
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="newPassword" placeholder="New Password..." required>
                                    </div>
                                    <div class="col-6">
                                        <button type="submit" class="btn btn-block btn-danger" name="resetStaffAccount" value="<?= $contact->ID; ?>">Reset Password</button>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </form>
                    </div>
                    <hr class="my-0">
                <?php
                }

                if (!is_array($contacts)) {
                ?>
                    <div class="text-center py-2">
                        This employer has no staff.
                    </div>
                    <hr class="my-0">
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="col-8">
        <div id="employerLearnersTable">
            <?php
            $table = new simpleTable("employerLearners");

            $table->setHeaders(["Apprentice", "Course", "Start Date", "End Date", "Status"]);
            $mentorCheck = 0;

            if ($aul == 22) {
                $mentorCheck = $scdb->get_var("
                        SELECT ec.contactRole
                        FROM admin_users au
                        JOIN employer_contacts ec ON au.employerStaff = ec.ID
                        WHERE au.userID = '" . $auid . "'
                        LIMIT 1
                    ");
            }

            if ($aul == 22 && $mentorCheck == 3) {
                $table->setQuery("
                        SELECT l.*
                        FROM leads l
                        JOIN employer_contacts ec 
                            ON l.mainEmployerContact = ec.ID OR l.secondaryEmployerContact = ec.ID
                        JOIN admin_users au 
                            ON au.employerStaff = ec.ID
                        WHERE au.userID = '" . $auid . "'
                        ORDER BY l.firstName ASC
                    ");
            } else {
                $table->setQuery("SELECT * FROM leads WHERE employerID = '" . $eid . "' ORDER BY firstName ASC;");
            }


            $table->setPageControl();
            $table->setLengthControl();
            $table->setSearchable();
            $table->setFullSort();
            $table->setSort(0, "ASC");
            $table->setEmptyText("There are no apprentices that match your criteria");
            $table->setLengthControlText("Apprentice");
            $table->setLengthOptions([0, 10, 25, 50, 100]);

            $table->setMappings(function ($record) use ($scdb) {
                $title = "<a href='get-learner.php?id=" . $record->ID . "'><strong>" . $record->firstName . ' ' . $record->lastName . "</strong></a>";

                $latestCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE learnerID = '" . $record->ID . "' ORDER BY ID DESC;");
                $courseName = $scdb->get_var("SELECT courseName FROM eps_courses WHERE ID = '" . $latestCourse->courseID . "';") ?? "None";

                $startDate = is_object($latestCourse) ? date("jS M Y", $latestCourse->start_date) : "None";
                $endDate = is_object($latestCourse) && $latestCourse->end_date != $latestCourse->start_date ? date("jS M Y", $latestCourse->end_date) : "None";

                $startSort = is_object($latestCourse) ? $latestCourse->start_date : 0;
                $endSort = is_object($latestCourse) && $latestCourse->end_date != $latestCourse->start_date ? $latestCourse->end_date : 0;

                $status = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $record->status . "';");

                return [
                    [$title, $courseName, $startDate, $endDate, $status],
                    [$record->firstName . ' ' . $record->lastName, $courseName, $startSort, $endSort, $status]
                ];
            });

            $table->buildTable();
            ?>
        </div>
        <div id="addEmployerLearnerForm" class="hidden">
            <form method="POST" class="card">
                <div class="card-body">
                    <h4 class="section_title">Add An Apprentice</h4>
                    <hr class="mt-2 mb-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>First Name:</strong></div>
                        <div class="col-6">
                            <input type="text" class="form-control" name="firstName" placeholder="First Name..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Last Name:</strong></div>
                        <div class="col-6">
                            <input type="text" class="form-control" name="lastName" placeholder="Last Name..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Email Address:</strong></div>
                        <div class="col-6">
                            <input type="text" class="form-control" name="emailAddress" placeholder="Email Address..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Mobile Number:</strong></div>
                        <div class="col-6">
                            <input type="text" class="form-control" name="tel" placeholder="Mobile Number..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Date of Birth:</strong></div>
                        <div class="col-6">
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Mentor:</strong></div>
                        <div class="col-6">
                            <select name="mentor" class="form-control" required>
                                <option value="">--- Please Select ---</option>
                                <?php
                                $staff = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = '" . $employer->ID . "';");

                                foreach ($staff as $key => $person) {
                                ?>
                                    <option value="<?= $person->ID; ?>"><?= $person->contactName; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Desired Apprenticeship:</strong></div>
                        <div class="col-6">
                            <select name="desiredApprenticeship" class="form-control" required>
                                <option value="">--- Please Select ---</option>
                                <option value="L4 Sports Coach">L4 Sports Coach</option>
                                <option value="CAC">CAC</option>
                                <option value="CAC + Swim">CAC + Swim</option>
                                <option value="CAC + Care">CAC + Care</option>
                                <option value="CAC Wraparound">CAC Wraparound</option>
                            </select>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Employment Start Date:</strong></div>
                        <div class="col-6">
                            <input type="date" class="form-control" name="startDate" required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Employment Status:</strong></div>
                        <div class="col-6">
                            <select name="employmentStatus" class="form-control" required>
                                <option value="">--- Please Select ---</option>
                                <option value="existing">Existing Employee</option>
                                <option value="new">New Starter</option>
                            </select>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Contract Hours:</strong></div>
                        <div class="col-6">
                            <input type="number" class="form-control" name="hours" min="0" step="0.1" placeholder="Hours..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Briefly summarise the experience / skills of your apprentice and explain why you have offered them this apprenticeship opportunity:</strong></div>
                        <div class="col-6">
                            <textarea class="form-control" name="experience" rows="4" placeholder="Details..." required></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Do you have any questions or require any additional information relating to the apprenticeship/processes?:</strong></div>
                        <div class="col-6">
                            <textarea class="form-control" name="additional" rows="4" placeholder="Details..." required></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6 d-flex align-items-center"><strong>Submit Apprentice:</strong></div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-success btn-block" name="submitEmployerLearner" value="submitEmployerLearner">Submit Apprentice</button>
                        </div>
                    </div>
                    <hr class="my-0">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on("click", "#addEmployerLearner", function() {
        $(this).hasClass("btn-success") ? $(this).text("Cancel") : $(this).text("Add Apprentice");

        $(this).toggleClass("btn-success");
        $(this).toggleClass("btn-info");
        $("#employerLearnersTable").toggleClass("hidden");
        $("#addEmployerLearnerForm").toggleClass("hidden");
    });
</script>