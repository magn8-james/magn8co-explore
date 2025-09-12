<form method="post" class="row mt-2">
    <div class="col-7">
        <div class="card mt-2">
            <div class="card-body">
                <h4 class="section_title">Employer TNA</h4>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Organisation Type:</strong></div>
                    <div class="col-6">
                        <select name="orgType" class="form-control">
                            <option value="">--- Please Select ---</option>
                            <option value="1" <?= $tna->orgType == "1" ? "selected" : null; ?>>Primary School</option>
                            <option value="2" <?= $tna->orgType == "2" ? "selected" : null; ?>>Middle School</option>
                            <option value="3" <?= $tna->orgType == "3" ? "selected" : null; ?>>Secondary School</option>
                            <option value="4" <?= $tna->orgType == "4" ? "selected" : null; ?>>Coaching Company</option>
                            <option value="5" <?= $tna->orgType == "5" ? "selected" : null; ?>>Leisure Trust</option>
                            <option value="6" <?= $tna->orgType == "6" ? "selected" : null; ?>>SEND specialist school</option>
                            <option value="7" <?= $tna->orgType == "7" ? "selected" : null; ?>>Childcare setting</option>
                            <option value="8" <?= $tna->orgType == "8" ? "selected" : null; ?>>Community sports provider</option>
                            <option value="9" <?= $tna->orgType == "9" ? "selected" : null; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Levy Status:</strong></div>
                    <div class="col-6">
                        <select name="levyStatus" class="form-control">
                            <option value="">--- Please Select ---</option>
                            <option value="1" <?= $tna->levyStatus == "1" ? "selected" : null; ?>>Levy paying - local authority</option>
                            <option value="2" <?= $tna->levyStatus == "2" ? "selected" : null; ?>>Levy paying - MAT</option>
                            <option value="3" <?= $tna->levyStatus == "3" ? "selected" : null; ?>>Levy paying - large organisation</option>
                            <option value="4" <?= $tna->levyStatus == "4" ? "selected" : null; ?>>Non-levy paying - SME</option>
                            <option value="5" <?= $tna->levyStatus == "5" ? "selected" : null; ?>>Non-levy paying - single academy</option>
                            <option value="6" <?= $tna->levyStatus == "6" ? "selected" : null; ?>>Non-levy paying - volountary aided school</option>
                            <option value="7" <?= $tna->levyStatus == "7" ? "selected" : null; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Other information regarding levy status (local authority/MAT info, key finance or levy contacts, any procurement/DPS requirements, levy share options etc)</strong></div>
                    <div class="col-6">
                        <textarea name="otherLevyInfo" class="form-control" rows="4" placeholder="Details..."><?= $tna->otherLevyInfo; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Information on organisational structure, staff numbers, roles and contractual arrangements (part time, full time, casual, apprentices etc)</strong></div>
                    <div class="col-6">
                        <textarea name="orgStructure" class="form-control" rows="4" placeholder="Details..."><?= $tna->orgStructure; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Key information on existing strategy/arrangements for PESSPA and organisation specifics</strong><br>
                        Schools
                        Does the PE Coordinator have subject specific training and experience
                        Do staff deliver PE lessons
                        Have they had PE apprentices before?
                        External coaching / PE provider in place… who and what provision? Cost of provision? End dates for SLA?
                        PE programmes the school currently invests in? Are they utilised?

                        Coaching providers
                        Date established
                        What services do they offer
                        Regions covered
                        How staff are utilised
                    </div>
                    <div class="col-6">
                        <textarea name="pesspa" class="form-control" rows="4" placeholder="Details..."><?= $tna->pesspa; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>What training and development is currently provided by your organisation / available to staff?</strong></div>
                    <div class="col-6">
                        <textarea name="training" class="form-control" rows="4" placeholder="Details..."><?= $tna->training; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>What support do you offer to new and/or less experienced staff?</strong></div>
                    <div class="col-6">
                        <textarea name="support" class="form-control" rows="4" placeholder="Details..."><?= $tna->support; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>What provision is available to adequately support apprentices specifically?</strong><br>
                        Who will act as the workforce mentor, what shadowing opportunities will the apprentice get, are there any potential issues with timetable release for training, attendance at functional skills etc?

                        What internal training will the employer be offering to the apprentice as part of their role?
                    </div>
                    <div class="col-6">
                        <textarea name="provisions" class="form-control" rows="4" placeholder="Details..."><?= $tna->provisions; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Are there any training needs in the existing workforce that leaders in the organisation are already aware of?</strong></div>
                    <div class="col-6">
                        <textarea name="needs" class="form-control" rows="4" placeholder="Details..."><?= $tna->needs; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6">
                        <strong>Would the organisation like to undertake a skills audit of their current workforce to identify training / development needs?</strong><br>
                        This will help to plan for the development of staff and identify training options that best fit the budget / needs / staff scheduling.
                    </div>
                    <div class="col-6">
                        <select name="skillsAudit" class="form-control">
                            <option value="">--- Please Select ---</option>
                            <option value="1" <?= $tna->skillsAudit == "1" ? "selected" : null; ?>>Yes</option>
                            <option value="2" <?= $tna->skillsAudit == "2" ? "selected" : null; ?>>No</option>
                            <option value="3" <?= $tna->skillsAudit == "3" ? "selected" : null; ?>>Maybe</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>What are the current priorities and project areas that will be a focus for the organisation?</strong><br>
                        Company strategy for business growth
                        SDP priorities / PE strategy
                        Mission/vision/values
                        Pain points
                    </div>
                    <div class="col-6">
                        <textarea name="priorities" class="form-control" rows="4" placeholder="Details..."><?= $tna->priorities; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Outline your vision for how apprentices are utilised in the organisation- what role do they play? (existing staff CPD, recruiting apprentices as new staff, progression of existing apprentices etc)</strong></div>
                    <div class="col-6">
                        <textarea name="utilised" class="form-control" rows="4" placeholder="Details..."><?= $tna->utilised; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>What elements would the employer like their apprentice(s) to be able to support with?</strong></div>
                    <?php
                    $savedElements = !empty($tna->elements) ? unserialize($tna->elements) : [];
                    ?>
                    <div class="col-6">
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="1" <?php echo in_array('1', $savedElements) ? 'checked' : ''; ?>> Classroom support (non-PE)</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="2" <?php echo in_array('2', $savedElements) ? 'checked' : ''; ?>> PE lesson support</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="3" <?php echo in_array('3', $savedElements) ? 'checked' : ''; ?>> Extra-curricular club delivery</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="4" <?php echo in_array('4', $savedElements) ? 'checked' : ''; ?>> Lunchtime support</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="5" <?php echo in_array('5', $savedElements) ? 'checked' : ''; ?>> Breakfast club support</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="6" <?php echo in_array('6', $savedElements) ? 'checked' : ''; ?>> Competitions support</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="7" <?php echo in_array('7', $savedElements) ? 'checked' : ''; ?>> Family sports activities</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="8" <?php echo in_array('8', $savedElements) ? 'checked' : ''; ?>> Working across more than one school</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="9" <?php echo in_array('9', $savedElements) ? 'checked' : ''; ?>> Links with cluster / trust schools</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="10" <?php echo in_array('10', $savedElements) ? 'checked' : ''; ?>> Writing external funding bids</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="11" <?php echo in_array('11', $savedElements) ? 'checked' : ''; ?>> Providing PPA / cover</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="12" <?php echo in_array('12', $savedElements) ? 'checked' : ''; ?>> Pastoral support / wellbeing</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="13" <?php echo in_array('13', $savedElements) ? 'checked' : ''; ?>> Coaching delivery at multiple venues</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="14" <?php echo in_array('14', $savedElements) ? 'checked' : ''; ?>> Community activity delivery</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="15" <?php echo in_array('15', $savedElements) ? 'checked' : ''; ?>> Lifeguard support</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="16" <?php echo in_array('16', $savedElements) ? 'checked' : ''; ?>> Gym Instruction</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="17" <?php echo in_array('17', $savedElements) ? 'checked' : ''; ?>> Swimming teaching</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="18" <?php echo in_array('18', $savedElements) ? 'checked' : ''; ?>> Sports specific/specialist delivery</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="19" <?php echo in_array('19', $savedElements) ? 'checked' : ''; ?>> SEND / targeted intervention support and groups</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="20" <?php echo in_array('20', $savedElements) ? 'checked' : ''; ?>> Wraparound care</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="21" <?php echo in_array('21', $savedElements) ? 'checked' : ''; ?>> Holiday camps</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="22" <?php echo in_array('22', $savedElements) ? 'checked' : ''; ?>> HAF</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="23" <?php echo in_array('23', $savedElements) ? 'checked' : ''; ?>> Community projects (and managing meetings relating to these)</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="24" <?php echo in_array('24', $savedElements) ? 'checked' : ''; ?>> Marketing / social media</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="25" <?php echo in_array('25', $savedElements) ? 'checked' : ''; ?>> Engaging hard to reach groups (inc behaviour change, health inequalities, social barriers or barriers to participation)</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="elements[]" class="jp-tick mr-2" value="26" <?php echo in_array('26', $savedElements) ? 'checked' : ''; ?>> Other</label>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Details of timeframes and requirements in future for apprenticeships</strong></div>
                    <div class="col-6">
                        <textarea name="timeframes" class="form-control" rows="4" placeholder="Details..."><?= $tna->timeframes; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6">
                        <strong>Confirm that the following has been discussed and will be followed up in writing via email with qualification overviews and any necessary additional marketing materials / supporting documentation:</strong><br>
                        Length of programme with flexibility depending on progress towards EPA
                        Wages - 12 months plus NMW post 12-mths
                        Levy / non-levy training costs confirmed
                        Salary costs (encourage not to pay minimum wage)
                        Non-negotiables - eg mentor
                        Contract to include hours of work per week
                        6 Hrs OTJ training requirement
                        Components of training- provide qualification overview
                        EPA process
                        Employer attendance at review meetings
                        Process of recruitment
                        Importance of having key contact to liaise with re CV's for recruitment. Must be responsive
                        Decision to be made re recruitment within 24hours of final interview being held
                        Future employment opportunities for the apprentice
                        Employer and mentor induction must be completed prior to apprentice start
                        Account management processes
                        Functional skills engagement
                        Mandatory training expectations
                        Added value training expectations
                    </div>
                    <div class="col-6">
                        <textarea name="discussed" class="form-control" rows="4" placeholder="Details..."><?= $tna->discussed; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Confirm that the employer is able to provide the following:</strong></div>
                    <?php
                    $savedProvides = !empty($tna->provide) ? unserialize($tna->provide) : [];
                    ?>
                    <div class="col-6">
                        <label class="d-flex align-items-center"><input type="checkbox" name="provide[]" class="jp-tick mr-2" value="1" <?php echo in_array('1', $savedProvides) ? 'checked' : ''; ?>> Health and Safety policy</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="provide[]" class="jp-tick mr-2" value="2" <?php echo in_array('2', $savedProvides) ? 'checked' : ''; ?>> Public liability insurance certificate</label>
                        <!-- <label class="d-flex align-items-center"><input type="checkbox" name="provide[]" class="jp-tick mr-2" value="3"<?php // echo in_array('3', $savedProvides) ? 'checked' : ''; 
                                                                                                                                            ?>> HAS 1-9 form completion</label> -->
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Select if you interested in finding out more about any of our other training courses:</strong></div>
                    <?php
                    $savedInterested = !empty($tna->interested) ? unserialize($tna->interested) : [];
                    ?>
                    <div class="col-6">
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="1" <?php echo in_array('1', $savedInterested) ? 'checked' : ''; ?>> Swimming Teacher</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="2" <?php echo in_array('2', $savedInterested) ? 'checked' : ''; ?>> Lifeguard</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="3" <?php echo in_array('3', $savedInterested) ? 'checked' : ''; ?>> Gym Instructor</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="4" <?php echo in_array('4', $savedInterested) ? 'checked' : ''; ?>> L2 Multiskills Coaching</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="5" <?php echo in_array('5', $savedInterested) ? 'checked' : ''; ?>> L3 Sports Coaching and Performance</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="6" <?php echo in_array('6', $savedInterested) ? 'checked' : ''; ?>> Workforce Mentoring</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="7" <?php echo in_array('7', $savedInterested) ? 'checked' : ''; ?>> L3 Sports Development</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="8" <?php echo in_array('8', $savedInterested) ? 'checked' : ''; ?>> L2 / L3 Supporting PE</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="9" <?php echo in_array('9', $savedInterested) ? 'checked' : ''; ?>> L3 TA specialising in PE</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="10" <?php echo in_array('10', $savedInterested) ? 'checked' : ''; ?>> L4 HLTA specialising in PE</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="11" <?php echo in_array('11', $savedInterested) ? 'checked' : ''; ?>> L5 Primary PE Specialism</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="12" <?php echo in_array('12', $savedInterested) ? 'checked' : ''; ?>> L6 PE Subject Leadership</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="13" <?php echo in_array('13', $savedInterested) ? 'checked' : ''; ?>> L3 CAVA - Assessing Vocational Achievement</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="14" <?php echo in_array('14', $savedInterested) ? 'checked' : ''; ?>> L3 Education & Training</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="15" <?php echo in_array('15', $savedInterested) ? 'checked' : ''; ?>> L3 Playwork</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="16" <?php echo in_array('16', $savedInterested) ? 'checked' : ''; ?>> Paediatric First Aid</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="17" <?php echo in_array('17', $savedInterested) ? 'checked' : ''; ?>> Mental Health First Aid</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="18" <?php echo in_array('18', $savedInterested) ? 'checked' : ''; ?>> First Aid at Work</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="19" <?php echo in_array('19', $savedInterested) ? 'checked' : ''; ?>> Mini Medics</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="20" <?php echo in_array('20', $savedInterested) ? 'checked' : ''; ?>> Health & Safety</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="interested[]" class="jp-tick mr-2" value="21" <?php echo in_array('21', $savedInterested) ? 'checked' : ''; ?>> L3 Safeguarding</label>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Select if you interested in finding out more about any of our Aspire:Ed CPD courses:</strong></div>
                    <?php
                    $savedAspireED = !empty($tna->aspireED) ? unserialize($tna->aspireED) : [];
                    ?>
                    <div class="col-6">
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="1" <?php echo in_array('1', $savedAspireED) ? 'checked' : ''; ?>> Introduction to Working in School</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="2" <?php echo in_array('2', $savedAspireED) ? 'checked' : ''; ?>> Managing Behaviour in Physical Education</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="3" <?php echo in_array('3', $savedAspireED) ? 'checked' : ''; ?>> Embedding a Powerful Physical Curriculum : Intent / Implementation / Impact</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="4" <?php echo in_array('4', $savedAspireED) ? 'checked' : ''; ?>> PE Deep Dive Toolkit</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="5" <?php echo in_array('5', $savedAspireED) ? 'checked' : ''; ?>> Inspiring Early Years PE, Physical Activity & Physical Development</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="6" <?php echo in_array('6', $savedAspireED) ? 'checked' : ''; ?>> Teaching an enriched Primary Gymnastics Curriculum</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="7" <?php echo in_array('7', $savedAspireED) ? 'checked' : ''; ?>> Dance</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="8" <?php echo in_array('8', $savedAspireED) ? 'checked' : ''; ?>> Athletics</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="9" <?php echo in_array('9', $savedAspireED) ? 'checked' : ''; ?>> Striking & Fielding</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="10" <?php echo in_array('10', $savedAspireED) ? 'checked' : ''; ?>> Invasion Games</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="11" <?php echo in_array('11', $savedAspireED) ? 'checked' : ''; ?>> Net & Wall</label>
                        <label class="d-flex align-items-center"><input type="checkbox" name="aspireED[]" class="jp-tick mr-2" value="12" <?php echo in_array('12', $savedAspireED) ? 'checked' : ''; ?>> Engaging Pupils with Complex Needs & SEND</label>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Provide details here if the employer has highlighted training/support needs not currently met by Aspire and/or those that may require signposting to trusted partners...</strong></div>
                    <div class="col-6">
                        <textarea name="highlighted" class="form-control" rows="4" placeholder="Details..."><?= $tna->highlighted; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-6"><strong>Any other information</strong></div>
                    <div class="col-6">
                        <textarea name="otherInfo" class="form-control" rows="4" placeholder="Details..."><?= $tna->otherInfo; ?></textarea>
                    </div>
                </div>
                <hr class="my-0">

                <div class="row py-2">
                    <div class="col-6 d-flex align-items-center"><strong>Update:</strong></div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-block btn-success" name="updateTNA" value="updateTNA">Update TNA</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>
    </div>
    <div class="col-5">
        <div class="card">
            <div class="card-body">
                <h4 class="section_title">Activity Based Skills</h4>
                <div id="activitySkills" class="sortable-section">
                    <?php
                    $activitySkills = unserialize($tna->priorityActivity);

                    if (is_array($activitySkills)) {
                        foreach ($activitySkills as $key => $skill) {
                            $option = $scdb->get_var("SELECT name FROM employer_priorities WHERE ID = '" . $skill . "';");
                    ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill; ?>"><?= $option; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        <?php
                        }
                    } else {
                        $activitySkills = $scdb->get_results("SELECT * FROM employer_priorities WHERE type = 'Activity Based Skills';");

                        foreach ($activitySkills as $key => $skill) {
                        ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill->ID; ?>"><?= $skill->name; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                    <?php
                        }
                    }
                    ?>
                    <input type="hidden" name="priorityActivity" id="priorityActivity" value="<?= htmlspecialchars($tna->priorityActivity); ?>">
                </div>
                <div class="row py-2">
                    <div class="col-8 d-flex align-items-center"><strong>Save Priorities</strong></div>
                    <div class="col-4">
                        <button type="submit" name="updateTNA" value="updateTNA" class="btn btn-success btn-block">Save Priorities</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>

        <div class="card mt-2">
            <div class="card-body">
                <h4 class="section_title">National Curriculum / Lesson Planning / Pupil Assessment</h4>
                <hr class="my-0">
                <div id="curriculumSkills" class="sortable-section">
                    <?php
                    $curriculumSkills = unserialize($tna->priorityCurriculum);

                    if (is_array($curriculumSkills)) {
                        foreach ($curriculumSkills as $key => $skill) {
                            $option = $scdb->get_var("SELECT name FROM employer_priorities WHERE ID = '" . $skill . "';");
                    ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill; ?>"><?= $option; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        <?php
                        }
                    } else {
                        $curriculumSkills = $scdb->get_results("SELECT * FROM employer_priorities WHERE type = 'National Curriculum';");

                        foreach ($curriculumSkills as $key => $skill) {
                        ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill->ID; ?>"><?= $skill->name; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                    <?php
                        }
                    }
                    ?>
                    <input type="hidden" name="priorityCurriculum" id="priorityCurriculum">
                </div>
                <div class="row py-2">
                    <div class="col-8 d-flex align-items-center"><strong>Save Priorities</strong></div>
                    <div class="col-4">
                        <button type="submit" name="updateTNA" value="updateTNA" class="btn btn-success btn-block">Save Priorities</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>

        <div class="card mt-2">
            <div class="card-body">
                <h4 class="section_title">Personal development / Leadership</h4>
                <hr class="my-0">
                <div id="developmentSkills" class="sortable-section">
                    <?php
                    $developmentSkills = unserialize($tna->priorityDevelopment);

                    if (is_array($developmentSkills)) {
                        foreach ($developmentSkills as $key => $skill) {
                            $option = $scdb->get_var("SELECT name FROM employer_priorities WHERE ID = '" . $skill . "';");
                    ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill; ?>"><?= $option; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        <?php
                        }
                    } else {
                        $developmentSkills = $scdb->get_results("SELECT * FROM employer_priorities WHERE type = 'Personal Development';");

                        foreach ($developmentSkills as $key => $skill) {
                        ?>
                            <div class="draggableBox">
                                <div class="row py-2 mx-2">
                                    <div class="col-1 draggableIndex pl-2"><strong><?= $key + 1; ?></strong></div>
                                    <div class="col-10 draggableValue" data-option="<?= $skill->ID; ?>"><?= $skill->name; ?></div>
                                    <div class="col-1 d-flex justify-content-end pr-2">
                                        <div class="dragIcon"><i class="fas fa-lg fa-grip-lines"></i></div>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                    <?php
                        }
                    }
                    ?>
                    <input type="hidden" name="priorityDevelopment" id="priorityDevelopment">
                </div>
                <div class="row py-2">
                    <div class="col-8 d-flex align-items-center"><strong>Save Priorities</strong></div>
                    <div class="col-4">
                        <button type="submit" name="updateTNA" value="updateTNA" class="btn btn-success btn-block">Save Priorities</button>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>
    </div>
</form>

<style>
    .jp-tick {
        min-width: 20px;
    }
</style>

<style>
    .dragIcon {
        cursor: grab;
        color: #666;
    }
</style>

<!-- ============================================================== -->
<!-- All Jquery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script>
    function updateHiddenInputs(containerId, inputName) {
        const container = $('#' + containerId);
        const values = [];
        container.find('.draggableBox .draggableValue').each(function() {
            values.push($(this).attr("data-option"));
        });

        $('input[name^="' + inputName + '"]').remove();

        values.forEach(value => {
            let input = `<input type="hidden" name="${inputName}[]" value="${value}">`;
            container.append(input);
        });
    }

    const groups = [{
            id: 'activitySkills',
            input: 'priorityActivity'
        },
        {
            id: 'curriculumSkills',
            input: 'priorityCurriculum'
        },
        {
            id: 'developmentSkills',
            input: 'priorityDevelopment'
        }
    ];

    groups.forEach(group => {
        let $container = $('#' + group.id);
        console.log(group.id, group.input);
        console.log($('#' + group.id));


        $('#' + group.id).sortable({
            handle: '.dragIcon',
            containment: 'parent',
            start: function(event, ui) {
                ui.item.css({
                    "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
                    "z-index": "1000",
                    "background-color": "#FFFFFF",
                    "border-radius": "5px"
                });
            },
            stop: function(event, ui) {
                ui.item.css({
                    "box-shadow": "none",
                    "z-index": "1"
                });
            },
            update: function() {
                updateHiddenInputs(group.id, group.input);

                $container.children().each(function(index) {
                    $(this).find('.draggableIndex strong').text(index + 1);
                });
            }
        }).disableSelection();

        // Init on page load
        updateHiddenInputs(group.id, group.input);
    });
</script>

<!-- <script>
$(".sortable-section").sortable({
    handle: ".dragIcon",
    containment: "parent",
    start: function (event, ui) {
    ui.item.css({
        "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
        "z-index": "1000",
        "background-color": "#FFFFFF",
        "border-radius": "5px"
    });
    },
    stop: function (event, ui) {
    ui.item.css({
        "box-shadow": "none",
        "z-index": "1"
    });
    }
}).disableSelection();
</script> -->

<!-- <script>
$(function () {
    function updateHiddenInputs(containerId, inputName) {
        const container = $('#' + containerId);
        const values = [];
        container.find('.draggableBox span').each(function () {
            values.push($(this).text().trim());
        });
        $('input[name^="' + inputName + '"]').remove();
        values.forEach(value => {
            $('<input>')
                .attr('type', 'hidden')
                .attr('name', inputName + '[]')
                .val(value)
                .appendTo('form');
        });
    }

    const groups = [
        { id: 'activitySkills', input: 'priorityActivity' },
        { id: 'curriculumSkills', input: 'priorityCurriculum' },
        { id: 'developmentSkills', input: 'priorityDevelopment' }
    ];

    groups.forEach(group => {
        $('#' + group.id).sortable({
            handle: '.dragIcon',
            update: function () {
                updateHiddenInputs(group.id, group.input);
            }
        }).disableSelection();

        updateHiddenInputs(group.id, group.input);
    });
});
</script> -->