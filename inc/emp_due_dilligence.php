
<?php
$due = $scdb->get_row("SELECT * FROM employer_due_diligence WHERE employerID = '" . $eid . "'");
?>
<div class="row mt-2">
    <div class="col-2"></div>
    <div class="col-8">
        <div class="card mt-2">
            <div class="card-body">
                <h4 class="section_title">Employer Due Diligence</h4>
                <hr class="mt-2 mb-0">
                <form method="post">
                    <div class="row py-2">
                        <div class="col-6"><strong>Employer / Company Name:</strong></div>
                        <div class="col-6">
                            <input type="text" name="companyName" class="form-control" placeholder="Details..." value="<?= $due->companyName; ?>">
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>What sector is your business in?</strong></div>
                        <div class="col-6">
                            <input type="text" name="sector" class="form-control" placeholder="Details..." value="<?= $due->sector; ?>">
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Main business address:</strong></div>
                        <div class="col-6">
                            <textarea name="businessaddress" class="form-control" rows="4" placeholder="Details..."><?= $due->businessAddress; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Business website:</strong></div>
                        <div class="col-6">
                            <input type="text" name="website" class="form-control" placeholder="Details..." value="<?= $due->website; ?>">
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Main contact name:</strong></div>
                        <div class="col-6">
                            <input type="text" name="contactName" class="form-control" placeholder="Details..." value="<?= $due->contactName; ?>">
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Main contact telephone number:</strong></div>
                        <div class="col-6">
                            <input type="number" name="contactTel" class="form-control" placeholder="Details..." value="<?= $due->contactTel; ?>">
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Main contact email:</strong></div>
                        <div class="col-6">
                            <input type="text" name="contactEmail" class="form-control" placeholder="Details..." value="<?= $due->contactEmail; ?>">

                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Is the person listed above also responsible for Health and Safety related matters?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="responsible" id="responsibleYes" value="Yes" <?= ($due->responsible == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="responsibleYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="responsible" id="responsibleNo" value="No" <?= ($due->responsible == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="responsibleNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Do you have a Safeguarding policy?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safeguarding" id="safeguardingYes" value="Yes" <?= ($due->safeguarding == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safeguardingYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safeguarding" id="safeguardingNo" value="No" <?= ($due->safeguarding == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safeguardingNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Do you ensure all apprentices undergo company Safeguarding training?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safeguardingTraining" id="safeguardingTrainingYes" value="Yes" <?= ($due->safeguardingTraining == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safeguardingTrainingYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safeguardingTraining" id="safeguardingTrainingNo" value="No" <?= ($due->safeguardingTraining == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safeguardingTrainingNo">No</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-6">
                                <strong>Right to Work Confirmation?</strong> 
                            </div>
                            <div class="col-6">
                                <div class="form-check mb-3">
                                    <input type="checkbox" class="jp-tick form-check-input" id="rightToWork" name="rightToWork" value="1" <?= ($due->rightToWork == 1) ? 'checked' : ''; ?> >
                                    <label class="form-check-label d-block ml-2 mt-1" for="rightToWork">
                                        <p style="margin-top:0.5rem">I confirm that I have checked this apprentice's legal right to work in the UK and can provide evidence to the training provider if requested.</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Will your apprentice(s) have responsibility for caring for, training, supervising or supporting children and/or young people?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="caringResponsibility" id="caringResponsibilityYes" value="Yes" <?= ($due->caringResponsibility == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="caringResponsibilityYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="caringResponsibility" id="caringResponsibilityNo" value="No" <?= ($due->caringResponsibility == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="caringResponsibilityNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>If yes, will the apprentices be subject to an enhanced DBS check?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="DBS" id="DBSYes" value="Yes" <?= ($due->DBS == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="DBSYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="DBS" id="DBSNo" value="No" <?= ($due->DBS == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="DBSNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Are you aware of any child protection issues within the organisation?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="childProtection" id="childProtectionYes" value="Yes" <?= ($due->childProtection == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="childProtectionYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="childProtection" id="childProtectionNo" value="No" <?= ($due->childProtection == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="childProtectionNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Do you have a Health and Safety policy which is review annually?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="annualReview" id="annualReviewYes" value="Yes" <?= ($due->annualReview == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="annualReviewYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="annualReview" id="annualReviewNo" value="No" <?= ($due->annualReview == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="annualReviewNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Has the apprentice undergone an induction relating to Health and Safety?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="induction" id="inductionYes" value="Yes" <?= ($due->induction == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="inductionYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="induction" id="inductionNo" value="No" <?= ($due->induction == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="inductionNo">No</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="induction" id="inductionCommencement" value="Commencement" <?= ($due->induction == 'Commencement') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="inductionCommencement">They will do this as part of their company induction upon commencement of employment</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Does your organisation have adequate risk assessments that are reviewed regularly? (These risk assessments would need to take into account children/young people, their ages, inexperience, immaturity and lack of awareness of risks)</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="riskAssessmentReviewed" id="riskAssessmentReviewedYes" value="Yes" <?= ($due->riskAssessmentReviewed == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="riskAssessmentReviewedYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="riskAssessmentReviewed" id="riskAssessmentReviewedNo" value="No" <?= ($due->riskAssessmentReviewed == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="riskAssessmentReviewedNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>How are risk assessments explained to apprentices?</strong></div>
                        <div class="col-6">
                            <textarea name="riskAssessmentExplained" class="form-control" rows="4" placeholder="Details..."><?= $due->riskAssessmentExplained; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Are premises used by the organisation safe, with adequate facilities?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safePremises" id="safePremisesYes" value="Yes" <?= ($due->safePremises == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safePremisesYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="safePremises" id="safePremisesNo" value="No" <?= ($due->safePremises == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="safePremisesNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>What steps does the organisation take in relation to Health & Safety and Risk Assessment when apprentices are placed at another site?</strong></div>
                        <div class="col-6">
                            <textarea name="stepsTaken" class="form-control" rows="4" placeholder="Details..."><?= $due->stepsTaken; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Does the organisation have First Aiders or Appointed Persons in place?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="firstAid" id="firstAidYes" value="Yes" <?= ($due->firstAid == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="firstAidYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="firstAid" id="firstAidNo" value="No" <?= ($due->firstAid == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="firstAidNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>How are First Aid incidents reported/recorded?</strong></div>
                        <div class="col-6">
                            <textarea name="incidents" class="form-control" rows="4" placeholder="Details..."><?= $due->incidents; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>What arrangements for First Aid training and materials will be been made for apprentices?</strong></div>
                        <div class="col-6">
                            <textarea name="arrangements" class="form-control" rows="4" placeholder="Details..."><?= $due->arrangements; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Will your apprentice be assigned a specific workplace mentor / supervisor who will provide support, training, information and instruction as part of their apprenticeship?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="mentor" id="mentorYes" value="Yes" <?= ($due->mentor == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="mentorYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="mentor" id="mentorNo" value="No" <?= ($due->mentor == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="mentorNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Can you confirm that all equipment/machinery used by the organisation is appropriate to standards, adequately maintained and considered as part of risk assessments?</strong>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="machinery" id="machineryYes" value="Yes" <?= ($due->machinery == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="machineryYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="machinery" id="machineryNo" value="No" <?= ($due->machinery == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="machineryNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6">
                            <strong>Are emergency procedures in place in the venues used for work by the apprentice?</strong><br>
                            •               Action upon hearing the fire alarm and discovering a fire<br>
  
                            •               Fire exits clear and signs in place<br>
                            
                            •               Assembly point known<br>
                            
                            •               Roll call procedure<br>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="procedures" id="proceduresYes" value="Yes" <?= ($due->procedures == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="proceduresYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="procedures" id="proceduresNo" value="No" <?= ($due->procedures == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="proceduresNo">No</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Please provide details of any enforcement action / prosecutions / notices relating to the organisation</strong></div>
                        <div class="col-6">
                            <textarea name="notices" class="form-control" rows="4" placeholder="Details..."><?= $due->notices; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Additional information:</strong></div>
                        <div class="col-6">
                            <textarea name="additionalInfo" class="form-control" rows="4" placeholder="Details..."><?= $due->additionalInfo; ?></textarea>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>DECLARATION</strong><br>
                            I confirm that the apprentice(s) are treated as employees for the purposes of insurance and will be covered by the Organisations Employer’s Public Liability Insurance Policy.

                            The apprentice(s) will be provided with an induction on their first day covering the following; basic introduction to Health and Safety including tour of premises, first aid, fire and evacuation procedures, hazards around the workplace, welfare facilities and an introduction to staff and duties.
                            
                            Relevant training, instruction and information will be provided with the addition of effective supervision to monitor the apprentice(s) capacity and competence to do the work.

                            Employer / placement provider details will be held on Aspire Training Solutions (UK) Ltd system.  This information will also be disclosed on request (in accordance with the Data Protection Act) to interested Parties who have the responsibility to safeguard the Young Person(s) Health, Safety and Welfare so far as is reasonably practicable.
                            
                            I confirm to the best of my knowledge that I am unaware of any Safeguarding issues within my Company and the details on this Young Person(s) Health, Safety and Welfare Report are correct.
                        </div>
                        <div class="col-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declarations" id="declarationsYes" value="Yes" <?= ($due->declarations == 'Yes') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="declarationsYes">Yes- accept this as declaration</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declarations" id="declarationsNo" value="No" <?= ($due->declarations == 'No') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="declarationsNo">No- I do not want to sign the declaration</label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Can you confirm the following:</strong></div>
                        <div class="col-6">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="jp-tick form-check-input" id="apprentice_terms" name="apprentice_terms" value="confirmed" <?= ($due->apprenticeTerms == 'confirmed') ? 'checked' : ''; ?> required>
                                <label class="form-check-label d-block ml-2 mt-1" for="apprentice_terms">
                                    <p style="margin-top:0.5rem"><strong>Confirm the following in relation to the apprenticeship:</strong></p>
                                    <p>
                                        • You will ensure the apprentice is released for their training in line with the requirement to have access to <strong>6 hours off the job training</strong> as part of the apprenticeship.<br><br>
                                        • Release for Off The Job training is generally two mornings or one day each week and once each month for their progress review, plus an additional afternoon each week if required for functional skills in maths or English.<br><br>
                                        • You will be notified of the release day based on tutor availability. Skills Festivals (full-day training) are also held half-termly and must be accessed — dates will be shared in advance.<br><br>
                                        • The apprentice will be paid a lawful wage in line with minimum requirements for apprentices: a minimum of <strong>£7.55 per hour</strong> for the first 12 months, increasing to National Minimum Wage for their age thereafter. They must work a minimum of 30 hours per week.
                                    </p>
                                </label>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Sign Form:</strong></div>
                        <div class="col-6 text-right">
                            <?php
                                if ($due->signature != "")
                                {
                                    $signedName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS name FROM admin_users WHERE userID = '" . $due->signedBy . "';");
                            ?>
                                    This form was signed by <?= $signedName; ?>.
                            <?php
                                }
                                else
                                {
                                    if ($getuser['signature'] != "")
                                    {
                            ?>
                                        <button type="submit" class="btn btn-block btn-success" name="updateDueDiligence" value="updateDueDiligenceSign">Sign Due Diligence</button>
                            <?php
                                    }
                                    else
                                    {
                            ?>
                                        Please create your digital signature at the top of the page before signing.
                            <?php
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-6"><strong>Update:</strong></div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-block btn-success" name="updateDueDiligence" value="updateDueDiligence">Update Due Diligence</button>
                        </div>
                    </div>
                    <hr class="my-0">
                </form>
            </div>
        </div>
    </div>
    <div class="col-2"></div>
</div>

