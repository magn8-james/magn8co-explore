<?php
//this form needs to be mobile responsive and work on all devices
//the form needs to be styled to match the rest of the site
//the form needs to be responsive to the screen size
//the form needs to be easy to use and understand
//the form needs to be easy to navigate
//the form needs to be easy to submit
//the form needs to be easy to print
//the form needs to be easy to save


//include the load api file so that we can use the api to load the data
//this hold the db connection functions file etc

include "../load_api.php";
//get the secure link from the url
//if no secure link found then redirect the user to an error 404 page we need to create styled similar
//if secure link found then use extract learner id to get the learner id 
//use learner id to fetch the learner data from the leads table

//if learner data found then display the form

//build the form


//deal with form submission through ajax
//successful submission should redirect the user to a thank you page
//if submission fails then display an error message
//reset the form or redirect back to the form if error


//footer for page

session_start();
include '../load_api.php';

// Fetch learner data
global $scdb;

$shortTitle = img_prefix();
$companyName = company_name();
?>
<!DOCTYPE html>
<html lang="en">
<?php
//get_eoi_header_top();
//get_header_end();
?>

<body class="apprenticeship-body">
    <script>
        function setCSSVariables() {
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?= header_colour(); ?>');
            r.style.setProperty('--secondaryColour', '<?= secondary_colour(); ?>');
            r.style.setProperty('--topbarColour', '<?= topbar_colour(); ?>');
            r.style.setProperty('--textColour', '<?= text_colour(); ?>');
            r.style.setProperty('--sectionColour', '<?= section_colour(); ?>');
        }
        setCSSVariables();
    </script>

    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        ul 
        {
            position: relative;
            list-style: none;
        }

        li
        {
            padding-left: 25px;
            font-size: 1.2rem;
        }

        li::before 
        {
            content: '⮞';
            position: absolute;
            left: 0;
        }

        html {
            height: 100%;
            background: #f8fafc;
        }

        body,
        body.apprenticeship-body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8fafc;
            color: #2d3748;
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            padding-bottom: 20px;
        }

        /* Header */
        .application-header {
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            color: white;
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }

        .application-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="0,100 1000,0 1000,100"/></svg>') no-repeat center bottom;
            background-size: cover;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .header-content h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }

        .header-content p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Form Container */
        .apprenticeship-container {
            max-width: 1000px;
            margin: 2rem auto 4rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        /* Progress Indicator */
        .progress-indicator {
            display: flex;
            justify-content: space-between;
            padding: 2rem 3rem 1rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .progress-step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 50%;
            right: -50%;
            height: 2px;
            background: #e2e8f0;
            z-index: 0;
        }

        .progress-step:last-child::before {
            display: none;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            position: relative;
            z-index: 1;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .step-circle.active {
            background: var(--primaryColour);
            color: white;
        }

        .step-circle.completed {
            background: #10b981;
            color: white;
        }

        .step-title {
            font-size: 0.75rem;
            color: #6b7280;
            font-weight: 500;
        }

        .step-title.active {
            color: var(--primaryColour);
            font-weight: 600;
        }

        /* Form Content */
        .form-content {
            padding: 3rem;
        }

        /* Form sections */
        .form-section {
            margin-bottom: 3rem;
            display: none;
        }

        .form-section.active {
            display: block;
        }

        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-icon {
            width: 50px;
            height: 50px;
            background: var(--primaryColour);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1a202c;
            margin: 0;
        }

        /* Form fields */
        .form-grid {
            display: grid;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .form-grid.grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        .form-grid.grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }

        .form-group {
            position: relative;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .required {
            color: #dc2626;
            margin-left: 3px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            background: white;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
            transform: translateY(-2px);
        }

        /* Radio groups */
        .radio-group {
            display: grid;
            gap: 1rem;
        }

        .radio-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .radio-option:hover {
            border-color: var(--primaryColour);
            background: #f1f5f9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
        }

        .radio-option.selected {
            border-color: var(--primaryColour);
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05));
        }

        .radio-option input {
            margin-right: 1rem;
            transform: scale(1.3);
            cursor: pointer;
        }

        .radio-option label {
            flex: 1;
            cursor: pointer;
            font-weight: 500;
        }

        /* Navigation buttons */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            padding: 2rem 3rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--primaryColour);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondaryColour);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }

        /* Error states */
        .form-input.error,
        .form-select.error,
        .form-textarea.error {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header-content h1 {
                font-size: 2rem;
            }

            .form-content {
                padding: 2rem;
            }

            .form-navigation {
                padding: 1.5rem 2rem;
                flex-direction: column;
                gap: 1rem;
            }

            .form-grid.grid-2,
            .form-grid.grid-3 {
                grid-template-columns: 1fr;
            }

            .progress-indicator {
                padding: 1rem;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .progress-step {
                flex: 1;
                min-width: 120px;
            }

            .step-title {
                font-size: 0.6rem;
            }
        }

        /* Print styles */
        @media print {

            .form-navigation,
            .progress-indicator,
            .btn {
                display: none !important;
            }

            .apprenticeship-container {
                box-shadow: none;
                margin: 0;
            }

            .form-section {
                display: block !important;
                page-break-inside: avoid;
            }

            .section-header {
                page-break-after: avoid;
            }
        }
    </style>

    <!-- Header -->
    <div class="application-header">
        <div class="header-content">
            <h1>Employer Application</h1>
            <p>Complete your application for Aspire Training Solutions</p>
        </div>
    </div>

    <!-- Form container -->
    <div class="apprenticeship-container">
        <!-- Progress Indicator -->
        <div class="progress-indicator">
            <div class="progress-step">
                <div class="step-circle active">1</div>
                <div class="step-title active">Company</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">2</div>
                <div class="step-title">Personal</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">3</div>
                <div class="step-title">Finance</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">4</div>
                <div class="step-title">Thank You</div>
            </div>
        </div>

        <form method="POST" action="" id="apprenticeshipForm">
            <input type="hidden" name="apprenticeshipForm" value="apprenticeshipForm">
            <input type="hidden" name="learner_id" value="<?= $learnerID; ?>">
            <input type="hidden" name="secure_link" value="<?= $secureLink; ?>">

            <div class="form-content">
                <!-- Section 1: Personal Information -->
                <div class="form-section active" data-section="1">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h2 class="section-title">Company Information</h2>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="employer">Company Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="employer" name="employer" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="orgType">Organisation Type <span class="required">*</span></label>
                            <select class="form-select" id="orgType" name="orgType" required>
                                <option value="">Please Select</option>
                                <option value="1">Primary School</option>
                                <option value="2">Middle School</option>
                                <option value="3">Secondary School</option>
                                <option value="4">Coaching Company</option>
                                <option value="5">Leisure Trust</option>
                                <option value="6">SEND specialist school</option>
                                <option value="7">Childcare setting</option>
                                <option value="8">Community sports provider</option>
                                <option value="9">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid grid-2 mt-2">
                        <div class="form-group">
                            <label class="form-label" for="website">Company Website</label>
                            <input type="text" class="form-input" id="website" name="website">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="employees">Number of Employees <span class="required">*</span></label>
                            <input type="number" class="form-input" id="employees" name="employees" min="0" required>
                        </div>
                    </div>

                    <div class="form-grid grid-3 mt-2">
                        <div class="form-group">
                            <label class="form-label" for="address1">Address Line 1 <span class="required">*</span></label>
                            <input type="text" class="form-input" id="address1" name="address1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="address2">Address Line 2 <span class="required">*</span></label>
                            <input type="text" class="form-input" id="address2" name="address2" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="postcode">Postcode <span class="required">*</span></label>
                            <input type="text" class="form-input" id="postcode" name="postcode" required>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Qualifications -->
                <div class="form-section" data-section="2">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2 class="section-title">Personal Information</h2>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="contactFirstName">First Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="contactFirstName" name="contactFirstName" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contactLastName">Last Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="contactLastName" name="contactLastName" required>
                        </div>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="form-group">
                            <label class="form-label" for="contactRole">Job Role <span class="required">*</span></label>
                            <input type="text" class="form-input" id="contactRole" name="contactRole" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contactEmail">Email Address <span class="required">*</span></label>
                            <input type="text" class="form-input" id="contactEmail" name="contactEmail" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contactTel">Mobile Number <span class="required">*</span></label>
                            <input type="text" class="form-input" id="contactTel" name="contactTel" required>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Additional Details -->
                <div class="form-section" data-section="3">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h2 class="section-title">Finance Contact Details</h2>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="financePOC">Who will be your POC for finance? <span class="required">*</span></label>
                            <select class="form-select" id="financePOC" name="financePOC" required>
                                <option value="">Please Select</option>
                                <option value="1">Me</option>
                                <option value="2">Someone Else</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid grid-2 financeSection" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="financeFirstName">Contact First Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="financeFirstName" name="financeFirstName">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="financeLastName">Contact Last Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="financeLastName" name="financeLastName">
                        </div>
                    </div>

                    <div class="form-grid grid-2 financeSection" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="financeEmail">Contact Email Address <span class="required">*</span></label>
                            <input type="text" class="form-input" id="financeEmail" name="financeEmail">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="financeTel">Contact Mobile Number <span class="required">*</span></label>
                            <input type="text" class="form-input" id="financeTel" name="financeTel">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Additional Details -->
                <div class="form-section" data-section="4">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-thumbs-up"></i>
                        </div>
                        <h2 class="section-title">Thank You!</h2>
                    </div>

                    <p>Thank you for your application. We will reach out to you shortly with your login details to the Magn8 Portal. Once you are logged in, all your apprenticeship related information will all be in one place:</p>
                    <ul style="margin-top: 1rem;">
                        <li>Add your apprentices.</li>
                        <li>Track their progress in real time.</li>
                        <li>Complete reviews.</li>
                        <li>Sign documents.</li>
                        <li>Chat with tutors.</li>
                    </ul>
                </div>
            </div>

            <!-- Navigation -->
            <div class="form-navigation">
                <div>
                    <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeSection(-1)" style="display: none;">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                </div>
                <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeSection(1)">
                    Next <i class="fas fa-arrow-right"></i>
                </button>
                <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                    Submit Application <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Include required libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    let currentSection = 1;
    const totalSections = 3;

    $(document).on("change", "#financePOC", function ()
    {
        let status = $(this).val() == "2";
        let display = $(this).val() == "2" ? "grid" : "none";
        
        $(".financeSection").css("display", display);
        $("#financeFirstName").attr("required", status);
        $("#financeLastName").attr("required", status);
        $("#financeEmailName").attr("required", status);
        $("#financeTelName").attr("required", status);
    });

    // Initialize form
    $(document).ready(function() {
        loadSavedData();
        initializeValidation();
    });

    function saveFormData() {
        const formData = $('#apprenticeshipForm').serializeArray();
        const dataObject = {};

        formData.forEach(function(item) {
            if (dataObject[item.name]) {
                if (!Array.isArray(dataObject[item.name])) {
                    dataObject[item.name] = [dataObject[item.name]];
                }
                dataObject[item.name].push(item.value);
            } else {
                dataObject[item.name] = item.value;
            }
        });

        localStorage.setItem('apprenticeship_form_data', JSON.stringify(dataObject));

        // Show auto-save indicator
        showAutoSaveIndicator();
    }

    function loadSavedData() {
        const savedData = localStorage.getItem('apprenticeship_form_data');
        if (savedData) {
            try {
                const dataObject = JSON.parse(savedData);

                Object.keys(dataObject).forEach(function(key) {
                    const $field = $(`[name="${key}"]`);

                    if ($field.attr('type') === 'radio') {
                        $field.filter(`[value="${dataObject[key]}"]`).prop('checked', true).closest(
                            '.radio-option').addClass('selected');
                    } else if ($field.is('select') || $field.is('input') || $field.is('textarea')) {
                        $field.val(dataObject[key]);
                    }
                });
            } catch (e) {
                console.log('Error loading saved data:', e);
            }
        }
    }

    function showAutoSaveIndicator() {
        const $indicator = $('<div>').css({
            'position': 'fixed',
            'top': '20px',
            'right': '20px',
            'background': '#10b981',
            'color': 'white',
            'padding': '0.5rem 1rem',
            'border-radius': '6px',
            'z-index': '10000',
            'font-size': '0.875rem'
        }).html('<i class="fas fa-check"></i> Auto-saved');

        $('body').append($indicator);

        setTimeout(function() {
            $indicator.remove();
        }, 2000);
    }

    function saveAsDraft() {
        saveFormData();
        alert('Application saved as draft. You can return to complete it later.');
    }

    function clearSavedData() {
        localStorage.removeItem('apprenticeship_form_data');
    }

    function changeSection(direction) {
        if (direction === 1 && currentSection) {
            if (validateCurrentSection()) {
                saveFormData(); // Auto-save when moving between sections
                hideSection(currentSection);
                currentSection++;
                showSection(currentSection);
                updateProgress();
                scrollToTop();
            }
        } else if (direction === -1 && currentSection > 1) {
            hideSection(currentSection);
            currentSection--;
            showSection(currentSection);
            updateProgress();
            scrollToTop();
        }
    }

    function scrollToTop() {
        $('html, body').animate({
            scrollTop: $('.form-content').offset().top - 100
        }, 300);
    }

    function showSection(section) {
        $(`.form-section[data-section="${section}"]`).addClass('active');
        updateNavigationButtons();
    }

    function hideSection(section) {
        $(`.form-section[data-section="${section}"]`).removeClass('active');
    }

    function updateProgress() {
        $('.progress-step').each(function(index) {
            const stepNum = index + 1;
            const $circle = $(this).find('.step-circle');
            const $title = $(this).find('.step-title');

            if (stepNum < currentSection) {
                $circle.removeClass('active').addClass('completed');
                $title.removeClass('active');
            } else if (stepNum === currentSection) {
                $circle.removeClass('completed').addClass('active');
                $title.addClass('active');
            } else {
                $circle.removeClass('active completed');
                $title.removeClass('active');
            }
        });
    }

    function updateNavigationButtons() {
        $('#prevBtn').toggle(currentSection > 1 && currentSection != 4);
        $('#nextBtn').toggle(currentSection < totalSections);
        $('#submitBtn').toggle(currentSection === totalSections);
    }

    function validateCurrentSection() {
        const $currentSection = $(`.form-section[data-section="${currentSection}"]`);
        const $requiredFields = $currentSection.find('[required]');
        let isValid = true;

        $requiredFields.removeClass('error');
        $('.radio-option').removeClass('error');

        $requiredFields.each(function() {
            const $field = $(this);

            if ($field.attr('type') === 'radio') {
                const $radioGroup = $currentSection.find(`[name="${$field.attr('name')}"]`);
                const isChecked = $radioGroup.is(':checked');

                if (!isChecked) {
                    isValid = false;
                    $radioGroup.each(function() {
                        $(this).closest('.radio-option').addClass('error');
                    });
                }
            } else if (!$field.val().trim()) {
                isValid = false;
                $field.addClass('error');
            }
        });

        // Special validation for specific fields
        if (currentSection === 1) {
            // Date of birth validation
            const dob = $('#date_of_birth').val();
            if (dob && !isValidDate(dob)) {
                isValid = false;
                $('#date_of_birth').addClass('error');
            }

            // NI Number validation
            const niNumber = $('#ni_number').val();
            if (niNumber && !isValidNINumber(niNumber)) {
                isValid = false;
                $('#ni_number').addClass('error');
            }
        }

        if (currentSection === 5) {
            // Start date validation
            const startDate = $('#start_date').val();
            if (startDate && !isValidDate(startDate)) {
                isValid = false;
                $('#start_date').addClass('error');
            }
        }

        if (!isValid) {
            $('html, body').animate({
                scrollTop: $currentSection.find('.error').first().offset().top - 100
            }, 300);

            showValidationError('Please complete all required fields correctly before proceeding.');
        }

        return isValid;
    }

    function isValidDate(dateString) {
        const regex = /^(\d{2})\/(\d{2})\/(\d{4})$/;
        const match = dateString.match(regex);

        if (!match) return false;

        const day = parseInt(match[1], 10);
        const month = parseInt(match[2], 10);
        const year = parseInt(match[3], 10);

        const date = new Date(year, month - 1, day);

        return date.getFullYear() === year &&
            date.getMonth() === month - 1 &&
            date.getDate() === day &&
            year >= 1900 &&
            year <= new Date().getFullYear() + 10;
    }

    function showValidationError(message) {
        const $errorDiv = $('<div>').css({
            'position': 'fixed',
            'top': '20px',
            'right': '20px',
            'background': '#dc2626',
            'color': 'white',
            'padding': '1rem 1.5rem',
            'border-radius': '10px',
            'box-shadow': '0 4px 12px rgba(220, 38, 38, 0.3)',
            'z-index': '10000',
            'font-weight': '500',
            'max-width': '400px'
        }).html(`<i class="fas fa-exclamation-circle"></i> ${message}`);

        $('body').append($errorDiv);

        setTimeout(function() {
            $errorDiv.remove();
        }, 5000);
    }

    function initializeValidation() {
        // Remove error styling when fields are corrected
        $('.form-input, .form-select, .form-textarea').on('input change', function() {
            $(this).removeClass('error');
        });

        $('input[type="radio"]').on('change', function() {
            const $radioGroup = $(`[name="${$(this).attr('name')}"]`);
            $radioGroup.each(function() {
                $(this).closest('.radio-option').removeClass('error');
            });
        });

        // Form submission
        $('#apprenticeshipForm').on('submit', function(e) {
            e.preventDefault();

            if (!validateCurrentSection()) 
            {
                return;
            }

            const $submitBtn = $('#submitBtn');
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Submitting...').prop('disabled', true);

            $.ajax(
            {
                type: "POST",
                url: "submit-employer.php",
                dataType: "json",
                data:
                {
                    employer: $("#employer").val(),
                    orgType: $("#orgType").val(),
                    website: $("#website").val(),
                    employees: $("#employees").val(),
                    address1: $("#address1").val(),
                    address2: $("#address2").val(),
                    postcode: $("#postcode").val(),
                    contactFirstName: $("#contactFirstName").val(),
                    contactLastName: $("#contactLastName").val(),
                    contactRole: $("#contactRole").val(),
                    contactEmail: $("#contactEmail").val(),
                    contactTel: $("#contactTel").val(),
                    financePOC: $("#financePOC").val(),
                    financeFirstName: $("#financeFirstName").val(),
                    financeLastName: $("#financeLastName").val(),
                    financeEmail: $("#financeEmail").val(),
                    financeTel: $("#financeTel").val()
                },
                success: function(response) 
                {
                    if (response == "Complete")
                    {
                        clearSavedData();
                        alert('Application submitted successfully! You will receive a confirmation email shortly.');
                        $submitBtn.html('Submit Application <i class="fas fa-paper-plane"></i>').prop('disabled', false);
                        changeSection(1);
                    }
                },
                error: function(xhr, status, error) 
                {
                    console.error('Export failed:', error);
                }
            });
        });
    }

    // Print functionality
    function printForm() {
        // Show all sections before printing
        $('.form-section').addClass('active');

        setTimeout(function() {
            window.print();

            // Restore normal section display after printing
            setTimeout(function() {
                $('.form-section').removeClass('active');
                $(`.form-section[data-section="${currentSection}"]`).addClass('active');
            }, 100);
        }, 100);
    }

    // Keyboard navigation
    $(document).on('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch (e.key) {
                case 's':
                    e.preventDefault();
                    saveAsDraft();
                    break;
                case 'p':
                    e.preventDefault();
                    printForm();
                    break;
            }
        }
    });

    // Add visual feedback for progress
    $('.progress-step').on('click', function() {
        const targetSection = $(this).index() + 1;

        if (targetSection < currentSection || validateCurrentSection()) {
            hideSection(currentSection);
            currentSection = targetSection;
            showSection(currentSection);
            updateProgress();
            scrollToTop();
        }
    });
    </script>
</body>

</html>