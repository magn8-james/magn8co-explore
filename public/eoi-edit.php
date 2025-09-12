<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
get_header_top();

// Get form ID and type from URL parameters
$eoiId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$formType = isset($_GET['type']) ? strtolower($_GET['type']) : 'standard';

// Validate ID
if ($eoiId <= 0) {
    echo '<script>window.location.href = "eoi-builder.php";</script>';
    exit;
}

// Fetch EOI form data
$eoiData = $scdb->get_row("SELECT * FROM eoi WHERE ID = $eoiId AND active = 1");
if (!$eoiData) {
    echo '<script>window.location.href = "eoi-builder.php";</script>';
    exit;
}

// Get form sections and fields if needed
$sections = $scdb->get_results("SELECT * FROM eoi_sections WHERE eoi_id = $eoiId ORDER BY display_order ASC");
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/form-builder.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .field-container {
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
        background-color: #fff;
    }

    .section-container {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
        background-color: #f9f9f9;
    }

    .field-actions {
        position: absolute;
        right: 10px;
        top: 10px;
    }

    .drag-handle {
        cursor: move;
        color: #aaa;
        margin-right: 10px;
    }

    .required-marker {
        color: #dc3545;
        margin-left: 5px;
    }

    .preview-area {
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 25px;
        margin-top: 20px;
        background-color: #fff;
    }

    .theme-option {
        cursor: pointer;
        padding: 10px;
        border-radius: 4px;
        text-align: center;
        transition: all 0.3s;
    }

    .theme-option:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .theme-option.active {
        border: 2px solid #007bff;
    }

    .theme-preview {
        height: 100px;
        margin-bottom: 10px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    .field-option {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        margin-bottom: 10px;
        transition: all 0.3s;
        background-color: #fff;
    }

    .field-option:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }

    .tab-pane {
        padding: 20px 0;
    }

    #formSettingsPanel {
        position: sticky;
        top: 70px;
    }
</style>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">EOI Builder</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">

                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Expression of Interest Form");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="card-title">Edit EOI Form: <?php echo htmlspecialchars($eoiData->name); ?></h4>
                                    <div>
                                        <button type="button" class="btn btn-secondary waves-effect mr-2" id="previewForm">
                                            <i class="fa fa-eye mr-1"></i> Preview Form
                                        </button>
                                        <button type="button" class="btn btn-success waves-effect waves-light" id="saveForm">
                                            <i class="fa fa-save mr-1"></i> Save Changes
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Left column - Form Builder -->
                                    <div class="col-md-9">
                                        <!-- Form Settings Panel -->
                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <h5 class="card-title">Form Settings</h5>

                                                <div class="form-group row">
                                                    <label for="formName" class="col-sm-2 col-form-label">Form Name</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" id="formName" value="<?php echo htmlspecialchars($eoiData->name); ?>" placeholder="Enter form name">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="formDetails" class="col-sm-2 col-form-label">Description</label>
                                                    <div class="col-sm-10">
                                                        <textarea class="form-control" id="formDetails" rows="3" placeholder="Enter form description"><?php echo htmlspecialchars($eoiData->details); ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Form Type</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" value="<?php echo ucfirst($formType); ?>" readonly>
                                                        <input type="hidden" id="formType" value="<?php echo $formType; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="formTheme" class="col-sm-2 col-form-label">Form Theme</label>
                                                    <div class="col-sm-10">
                                                        <select class="form-control" id="formTheme">
                                                            <option value="default" <?php echo ($eoiData->form_theme == 'default') ? 'selected' : ''; ?>>Default Theme</option>
                                                            <option value="modern" <?php echo ($eoiData->form_theme == 'modern') ? 'selected' : ''; ?>>Modern Theme</option>
                                                            <option value="classic" <?php echo ($eoiData->form_theme == 'classic') ? 'selected' : ''; ?>>Classic Theme</option>
                                                            <option value="dark" <?php echo ($eoiData->form_theme == 'dark') ? 'selected' : ''; ?>>Dark Theme</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Form Structure Panel -->
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h5 class="card-title">Form Structure</h5>
                                                    <button type="button" class="btn btn-info btn-sm" id="addSection">
                                                        <i class="fa fa-plus-circle mr-1"></i> Add Section
                                                    </button>
                                                </div>

                                                <div id="formStructure">
                                                    <!-- Form sections will be loaded here via JavaScript -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right column - Field Types -->
                                    <div class="col-md-3">
                                        <div class="card" id="formSettingsPanel">
                                            <div class="card-body">
                                                <h5 class="card-title">Field Types</h5>
                                                <p class="text-muted">Drag and drop fields to add to your form</p>

                                                <div class="field-types">
                                                    <div class="field-option" data-type="text">
                                                        <i class="fas fa-font mr-2"></i> Text Field
                                                    </div>
                                                    <div class="field-option" data-type="textarea">
                                                        <i class="fas fa-paragraph mr-2"></i> Text Area
                                                    </div>
                                                    <div class="field-option" data-type="email">
                                                        <i class="fas fa-envelope mr-2"></i> Email Field
                                                    </div>
                                                    <div class="field-option" data-type="phone">
                                                        <i class="fas fa-phone mr-2"></i> Phone Field
                                                    </div>
                                                    <div class="field-option" data-type="number">
                                                        <i class="fas fa-hashtag mr-2"></i> Number Field
                                                    </div>
                                                    <div class="field-option" data-type="date">
                                                        <i class="far fa-calendar-alt mr-2"></i> Date Field
                                                    </div>
                                                    <div class="field-option" data-type="select">
                                                        <i class="fas fa-caret-square-down mr-2"></i> Dropdown
                                                    </div>
                                                    <div class="field-option" data-type="radio">
                                                        <i class="far fa-dot-circle mr-2"></i> Radio Buttons
                                                    </div>
                                                    <div class="field-option" data-type="checkbox">
                                                        <i class="far fa-check-square mr-2"></i> Checkboxes
                                                    </div>
                                                    <div class="field-option" data-type="file">
                                                        <i class="fas fa-file-upload mr-2"></i> File Upload
                                                    </div>
                                                    <div class="field-option" data-type="html">
                                                        <i class="fas fa-code mr-2"></i> HTML Content
                                                    </div>
                                                    <div class="field-option" data-type="header">
                                                        <i class="fas fa-heading mr-2"></i> Heading
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- Field Settings Modal -->
    <div class="modal fade" id="fieldSettingsModal" tabindex="-1" role="dialog" aria-labelledby="fieldSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="fieldSettingsModalLabel">Field Settings</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="fieldSettingsForm">
                        <input type="hidden" id="fieldId">
                        <input type="hidden" id="sectionId">
                        <input type="hidden" id="fieldType">

                        <div class="form-group">
                            <label for="fieldLabel">Field Label</label>
                            <input type="text" class="form-control" id="fieldLabel" placeholder="Enter field label">
                        </div>

                        <div class="form-group">
                            <label for="fieldPlaceholder">Placeholder Text</label>
                            <input type="text" class="form-control" id="fieldPlaceholder" placeholder="Enter placeholder text">
                        </div>

                        <div class="form-group">
                            <label for="fieldHelpText">Help Text</label>
                            <input type="text" class="form-control" id="fieldHelpText" placeholder="Enter help text">
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="fieldRequired">
                            <label class="form-check-label" for="fieldRequired">Required Field</label>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="fieldFullWidth">
                            <label class="form-check-label" for="fieldFullWidth">Full Width</label>
                        </div>

                        <div id="optionsContainer" style="display: none;">
                            <hr>
                            <h6>Field Options</h6>
                            <p class="text-muted">Add options for dropdown, radio buttons, or checkboxes</p>

                            <div id="optionsList">
                                <!-- Options will be added here dynamically -->
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-info mt-2" id="addOption">
                                <i class="fa fa-plus-circle"></i> Add Option
                            </button>
                        </div>

                        <div id="htmlContentContainer" style="display: none;">
                            <hr>
                            <div class="form-group">
                                <label for="htmlContent">HTML Content</label>
                                <textarea class="form-control" id="htmlContent" rows="5" placeholder="Enter HTML content"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveFieldSettings">Save Settings</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Settings Modal -->
    <div class="modal fade" id="sectionSettingsModal" tabindex="-1" role="dialog" aria-labelledby="sectionSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="sectionSettingsModalLabel">Section Settings</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="sectionSettingsForm">
                        <input type="hidden" id="currentSectionId">

                        <div class="form-group">
                            <label for="sectionTitle">Section Title</label>
                            <input type="text" class="form-control" id="sectionTitle" placeholder="Enter section title">
                        </div>

                        <div class="form-group">
                            <label for="sectionDescription">Section Description</label>
                            <textarea class="form-control" id="sectionDescription" rows="3" placeholder="Enter section description"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveSectionSettings">Save Settings</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="previewModalLabel">Form Preview</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="formPreviewContainer">
                        <!-- Form preview will be rendered here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Store form data
            let formData = {
                id: <?php echo $eoiId; ?>,
                sections: []
            };

            // Load initial form data from database
            let initialFormData = <?php echo !empty($eoiData->form_data) ? $eoiData->form_data : '{}'; ?>;

            if (initialFormData && typeof initialFormData === 'string') {
                try {
                    initialFormData = JSON.parse(initialFormData);
                } catch (e) {
                    initialFormData = {};
                }
            }

            if (initialFormData && initialFormData.sections && initialFormData.sections.length > 0) {
                formData = initialFormData;
                renderFormStructure();
            } else {
                // If no sections, add default section for standard forms
                if ($('#formType').val() === 'standard') {
                    addDefaultSection();
                } else {
                    // Add empty section for custom forms
                    addNewSection();
                }
            }

            // Add default section for standard template
            function addDefaultSection() {
                const contactSection = {
                    id: generateUniqueId(),
                    title: "Contact Information",
                    description: "Please provide your contact details",
                    order: 0,
                    fields: [{
                            id: generateUniqueId(),
                            type: "text",
                            label: "First Name",
                            placeholder: "Enter your first name",
                            required: true,
                            fullWidth: false,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "text",
                            label: "Last Name",
                            placeholder: "Enter your last name",
                            required: true,
                            fullWidth: false,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "email",
                            label: "Email Address",
                            placeholder: "Enter your email address",
                            required: true,
                            fullWidth: true,
                            helpText: "We'll never share your email with anyone else"
                        },
                        {
                            id: generateUniqueId(),
                            type: "phone",
                            label: "Phone Number",
                            placeholder: "Enter your phone number",
                            required: false,
                            fullWidth: true,
                            helpText: ""
                        }
                    ]
                };

                const addressSection = {
                    id: generateUniqueId(),
                    title: "Address Information",
                    description: "Please provide your address details",
                    order: 1,
                    fields: [{
                            id: generateUniqueId(),
                            type: "text",
                            label: "Address Line 1",
                            placeholder: "Enter your street address",
                            required: true,
                            fullWidth: true,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "text",
                            label: "Address Line 2",
                            placeholder: "Apartment, suite, unit, etc. (optional)",
                            required: false,
                            fullWidth: true,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "text",
                            label: "City",
                            placeholder: "Enter city",
                            required: true,
                            fullWidth: false,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "text",
                            label: "State/Province",
                            placeholder: "Enter state or province",
                            required: true,
                            fullWidth: false,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "text",
                            label: "Postal/Zip Code",
                            placeholder: "Enter postal or zip code",
                            required: true,
                            fullWidth: false,
                            helpText: ""
                        },
                        {
                            id: generateUniqueId(),
                            type: "select",
                            label: "Country",
                            placeholder: "Select your country",
                            required: true,
                            fullWidth: false,
                            helpText: "",
                            options: [{
                                    text: "Australia",
                                    value: "australia"
                                },
                                {
                                    text: "United States",
                                    value: "usa"
                                },
                                {
                                    text: "United Kingdom",
                                    value: "uk"
                                },
                                {
                                    text: "Canada",
                                    value: "canada"
                                },
                                {
                                    text: "New Zealand",
                                    value: "nz"
                                }
                            ]
                        }
                    ]
                };

                formData.sections.push(contactSection);
                formData.sections.push(addressSection);

                renderFormStructure();
            }

            // Add new section
            function addNewSection() {
                const newSection = {
                    id: generateUniqueId(),
                    title: "New Section",
                    description: "Section description goes here",
                    order: formData.sections.length,
                    fields: []
                };

                formData.sections.push(newSection);
                renderFormStructure();
            }

            // Generate unique ID
            function generateUniqueId() {
                return 'id_' + Math.random().toString(36).substr(2, 9);
            }

            // Render form structure
            function renderFormStructure() {
                const container = $('#formStructure');
                container.empty();

                // Sort sections by order
                formData.sections.sort((a, b) => a.order - b.order);

                // Render each section
                formData.sections.forEach((section, sectionIndex) => {
                    const sectionHtml = `
                        <div class="section-container" data-section-id="${section.id}" data-section-index="${sectionIndex}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas fa-grip-vertical drag-handle mr-2"></i>
                                    <h5 class="d-inline">${section.title}</h5>
                                </div>
                                <div class="section-actions">
                                    <button type="button" class="btn btn-sm btn-outline-info edit-section" data-section-id="${section.id}">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-section" data-section-id="${section.id}">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                            <p class="text-muted">${section.description}</p>
                            
                            <div class="fields-container" data-section-id="${section.id}">
                                ${renderFields(section.fields, section.id)}
                            </div>
                            
                            <div class="mt-3 text-center">
                                <button type="button" class="btn btn-sm btn-outline-info add-field" data-section-id="${section.id}">
                                    <i class="fa fa-plus-circle"></i> Add Field
                                </button>
                            </div>
                        </div>
                    `;

                    container.append(sectionHtml);
                });

                initSortable();
            }

            // Render fields
            function renderFields(fields, sectionId) {
                let fieldsHtml = '';

                // Sort fields if needed

                fields.forEach((field, index) => {
                    const requiredMark = field.required ? '<span class="required-marker">*</span>' : '';
                    const colClass = field.fullWidth ? 'col-md-12' : 'col-md-6';

                    fieldsHtml += `
                        <div class="field-container ${colClass}" data-field-id="${field.id}" data-section-id="${sectionId}" data-field-index="${index}">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-grip-vertical drag-handle"></i>
                                <span class="ml-2"><strong>${field.label}</strong>${requiredMark}</span>
                                <div class="field-actions">
                                    <button type="button" class="btn btn-sm btn-outline-info edit-field" data-field-id="${field.id}" data-section-id="${sectionId}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-field" data-field-id="${field.id}" data-section-id="${sectionId}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Type: ${capitalizeFirstLetter(field.type)}</small>
                                ${field.helpText ? `<p class="text-muted mt-1"><small>${field.helpText}</small></p>` : ''}
                            </div>
                        </div>
                    `;
                });

                return `<div class="row">${fieldsHtml}</div>`;
            }

            // Capitalize first letter
            function capitalizeFirstLetter(string) {
                return string.charAt(0).toUpperCase() + string.slice(1);
            }

            // Initialize Sortable
            function initSortable() {
                // Make sections sortable
                const sectionsContainer = document.getElementById('formStructure');
                Sortable.create(sectionsContainer, {
                    handle: '.drag-handle',
                    animation: 150,
                    onEnd: function(evt) {
                        updateSectionOrder();
                    }
                });

                // Make fields sortable within each section
                document.querySelectorAll('.fields-container .row').forEach(el => {
                    Sortable.create(el, {
                        handle: '.drag-handle',
                        animation: 150,
                        onEnd: function(evt) {
                            const sectionId = $(evt.item).data('section-id');
                            updateFieldOrder(sectionId);
                        }
                    });
                });
            }

            // Update section order
            function updateSectionOrder() {
                $('.section-container').each(function(index) {
                    const sectionId = $(this).data('section-id');
                    const section = formData.sections.find(s => s.id === sectionId);
                    if (section) {
                        section.order = index;
                    }
                });
            }

            // Update field order
            function updateFieldOrder(sectionId) {
                const section = formData.sections.find(s => s.id === sectionId);
                if (!section) return;

                const newFieldsOrder = [];
                $(`.field-container[data-section-id="${sectionId}"]`).each(function() {
                    const fieldId = $(this).data('field-id');
                    const field = section.fields.find(f => f.id === fieldId);
                    if (field) {
                        newFieldsOrder.push(field);

                        newFieldsOrder.push(field);
                    }
                });

                section.fields = newFieldsOrder;
            }

            // Add section button click
            $('#addSection').click(function() {
                addNewSection();
            });

            // Edit section button click
            $(document).on('click', '.edit-section', function() {
                const sectionId = $(this).data('section-id');
                const section = formData.sections.find(s => s.id === sectionId);

                if (section) {
                    $('#currentSectionId').val(sectionId);
                    $('#sectionTitle').val(section.title);
                    $('#sectionDescription').val(section.description);
                    $('#sectionSettingsModal').modal('show');
                }
            });

            // Save section settings
            $('#saveSectionSettings').click(function() {
                const sectionId = $('#currentSectionId').val();
                const section = formData.sections.find(s => s.id === sectionId);

                if (section) {
                    section.title = $('#sectionTitle').val();
                    section.description = $('#sectionDescription').val();

                    renderFormStructure();
                    $('#sectionSettingsModal').modal('hide');
                }
            });

            // Delete section button click
            $(document).on('click', '.delete-section', function() {
                const sectionId = $(this).data('section-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to delete this section and all its fields. This cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Remove section from formData
                        formData.sections = formData.sections.filter(s => s.id !== sectionId);
                        renderFormStructure();

                        Swal.fire(
                            'Deleted!',
                            'Section has been deleted.',
                            'success'
                        );
                    }
                });
            });

            // Add field button click
            $(document).on('click', '.add-field', function() {
                const sectionId = $(this).data('section-id');

                // Show field type selection dialog
                Swal.fire({
                    title: 'Select Field Type',
                    html: `
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="text">
                                            <i class="fas fa-font fa-2x mb-2"></i>
                                            <p>Text Field</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="textarea">
                                            <i class="fas fa-paragraph fa-2x mb-2"></i>
                                            <p>Text Area</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="email">
                                            <i class="fas fa-envelope fa-2x mb-2"></i>
                                            <p>Email Field</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="phone">
                                            <i class="fas fa-phone fa-2x mb-2"></i>
                                            <p>Phone Field</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="select">
                                            <i class="fas fa-caret-square-down fa-2x mb-2"></i>
                                            <p>Dropdown</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="radio">
                                            <i class="far fa-dot-circle fa-2x mb-2"></i>
                                            <p>Radio Buttons</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="checkbox">
                                            <i class="far fa-check-square fa-2x mb-2"></i>
                                            <p>Checkboxes</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="file">
                                            <i class="fas fa-file-upload fa-2x mb-2"></i>
                                            <p>File Upload</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="field-select" data-type="html">
                                            <i class="fas fa-code fa-2x mb-2"></i>
                                            <p>HTML Content</p>
                                        </div>
                                    </div>
                                </div>
                            `,
                    showCancelButton: true,
                    showConfirmButton: false,
                    cancelButtonText: 'Close',
                    customClass: {
                        container: 'field-type-selector'
                    },
                    didOpen: () => {
                        $('.field-select').css({
                            'cursor': 'pointer',
                            'border': '1px solid #ddd',
                            'border-radius': '4px',
                            'padding': '15px',
                            'text-align': 'center',
                            'transition': 'all 0.3s'
                        });

                        $('.field-select').hover(function() {
                            $(this).css({
                                'background-color': '#f9f9f9',
                                'transform': 'translateY(-5px)',
                                'box-shadow': '0 5px 15px rgba(0,0,0,0.1)'
                            });
                        }, function() {
                            $(this).css({
                                'background-color': '',
                                'transform': 'translateY(0)',
                                'box-shadow': 'none'
                            });
                        });

                        $('.field-select').click(function() {
                            const fieldType = $(this).data('type');
                            addFieldToSection(sectionId, fieldType);
                            Swal.close();
                        });
                    }
                });
            });

            // Add field to section
            function addFieldToSection(sectionId, fieldType) {
                const section = formData.sections.find(s => s.id === sectionId);
                if (!section) return;

                const newField = {
                    id: generateUniqueId(),
                    type: fieldType,
                    label: getDefaultLabelForType(fieldType),
                    placeholder: getDefaultPlaceholderForType(fieldType),
                    required: false,
                    fullWidth: fieldType === 'textarea' || fieldType === 'html',
                    helpText: ""
                };

                // Add options for select, radio, or checkbox
                if (['select', 'radio', 'checkbox'].includes(fieldType)) {
                    newField.options = [{
                            text: "Option 1",
                            value: "option1"
                        },
                        {
                            text: "Option 2",
                            value: "option2"
                        },
                        {
                            text: "Option 3",
                            value: "option3"
                        }
                    ];
                }

                // HTML content for HTML type
                if (fieldType === 'html') {
                    newField.htmlContent = "<p>Add your custom HTML here...</p>";
                }

                section.fields.push(newField);
                renderFormStructure();

                // Open field settings modal
                openFieldSettings(newField.id, sectionId);
            }

            // Get default label for field type
            function getDefaultLabelForType(type) {
                const labels = {
                    'text': 'Text Field',
                    'textarea': 'Text Area',
                    'email': 'Email Address',
                    'phone': 'Phone Number',
                    'number': 'Number Field',
                    'date': 'Date Field',
                    'select': 'Dropdown Field',
                    'radio': 'Radio Buttons',
                    'checkbox': 'Checkbox Field',
                    'file': 'File Upload',
                    'html': 'HTML Content',
                    'header': 'Section Heading'
                };

                return labels[type] || 'New Field';
            }

            // Get default placeholder for field type
            function getDefaultPlaceholderForType(type) {
                const placeholders = {
                    'text': 'Enter text',
                    'textarea': 'Enter details here',
                    'email': 'Enter email address',
                    'phone': 'Enter phone number',
                    'number': 'Enter number',
                    'date': 'Select date',
                    'select': 'Select an option',
                    'file': 'Choose file'
                };

                return placeholders[type] || '';
            }

            // Edit field button click
            $(document).on('click', '.edit-field', function() {
                const fieldId = $(this).data('field-id');
                const sectionId = $(this).data('section-id');
                openFieldSettings(fieldId, sectionId);
            });

            // Open field settings modal
            function openFieldSettings(fieldId, sectionId) {
                const section = formData.sections.find(s => s.id === sectionId);
                if (!section) return;

                const field = section.fields.find(f => f.id === fieldId);
                if (!field) return;

                // Fill modal fields
                $('#fieldId').val(fieldId);
                $('#sectionId').val(sectionId);
                $('#fieldType').val(field.type);
                $('#fieldLabel').val(field.label);
                $('#fieldPlaceholder').val(field.placeholder || '');
                $('#fieldHelpText').val(field.helpText || '');
                $('#fieldRequired').prop('checked', field.required || false);
                $('#fieldFullWidth').prop('checked', field.fullWidth || false);

                // Handle options for select, radio, or checkbox
                if (['select', 'radio', 'checkbox'].includes(field.type)) {
                    $('#optionsContainer').show();
                    $('#optionsList').empty();

                    if (field.options && field.options.length) {
                        field.options.forEach((option, index) => {
                            addOptionToList(option.text, option.value);
                        });
                    } else {
                        // Add default options
                        addOptionToList('Option 1', 'option1');
                        addOptionToList('Option 2', 'option2');
                    }
                } else {
                    $('#optionsContainer').hide();
                }

                // Handle HTML content
                if (field.type === 'html') {
                    $('#htmlContentContainer').show();
                    $('#htmlContent').val(field.htmlContent || '');
                } else {
                    $('#htmlContentContainer').hide();
                }

                // Show modal
                $('#fieldSettingsModal').modal('show');
            }

            // Add option to the list
            function addOptionToList(text, value) {
                const optionHtml = `
                            <div class="option-item mb-2 row">
                                <div class="col-5">
                                    <input type="text" class="form-control option-text" placeholder="Option Text" value="${text || ''}">
                                </div>
                                <div class="col-5">
                                    <input type="text" class="form-control option-value" placeholder="Option Value" value="${value || ''}">
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-sm btn-danger remove-option">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `;

                $('#optionsList').append(optionHtml);
            }

            // Add option button click
            $('#addOption').click(function() {
                addOptionToList('', '');
            });

            // Remove option button click
            $(document).on('click', '.remove-option', function() {
                $(this).closest('.option-item').remove();
            });

            // Save field settings
            $('#saveFieldSettings').click(function() {
                const fieldId = $('#fieldId').val();
                const sectionId = $('#sectionId').val();
                const fieldType = $('#fieldType').val();

                const section = formData.sections.find(s => s.id === sectionId);
                if (!section) return;

                const field = section.fields.find(f => f.id === fieldId);
                if (!field) return;

                // Update field properties
                field.label = $('#fieldLabel').val();
                field.placeholder = $('#fieldPlaceholder').val();
                field.helpText = $('#fieldHelpText').val();
                field.required = $('#fieldRequired').is(':checked');
                field.fullWidth = $('#fieldFullWidth').is(':checked');

                // Update options for select, radio, or checkbox
                if (['select', 'radio', 'checkbox'].includes(fieldType)) {
                    field.options = [];
                    $('.option-item').each(function() {
                        const text = $(this).find('.option-text').val();
                        const value = $(this).find('.option-value').val();

                        if (text && value) {
                            field.options.push({
                                text,
                                value
                            });
                        }
                    });
                }

                // Update HTML content
                if (fieldType === 'html') {
                    field.htmlContent = $('#htmlContent').val();
                }

                // Close modal and refresh
                $('#fieldSettingsModal').modal('hide');
                renderFormStructure();
            });

            // Delete field button click
            $(document).on('click', '.delete-field', function() {
                const fieldId = $(this).data('field-id');
                const sectionId = $(this).data('section-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to delete this field. This cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteField(fieldId, sectionId);
                    }
                });
            });

            // Delete field
            function deleteField(fieldId, sectionId) {
                const section = formData.sections.find(s => s.id === sectionId);
                if (!section) return;

                section.fields = section.fields.filter(f => f.id !== fieldId);
                renderFormStructure();
            }

            // Preview form button click
            $('#previewForm').click(function() {
                renderFormPreview();
                $('#previewModal').modal('show');
            });

            // Render form preview
            function renderFormPreview() {
                const formName = $('#formName').val();
                const formTheme = $('#formTheme').val();

                let previewHtml = `
                            <div class="form-preview theme-${formTheme}">
                                <h3>${formName}</h3>
                                <hr>
                        `;

                formData.sections.forEach(section => {
                    previewHtml += `
                                <div class="section-preview mb-4">
                                    <h4>${section.title}</h4>
                                    ${section.description ? `<p class="text-muted">${section.description}</p>` : ''}
                                    <div class="row">
                            `;

                    section.fields.forEach(field => {
                        const requiredMark = field.required ? '<span class="text-danger">*</span>' : '';
                        const colClass = field.fullWidth ? 'col-md-12' : 'col-md-6';

                        previewHtml += `<div class="${colClass} mb-3">`;

                        // Render different field types
                        if (field.type === 'html') {
                            previewHtml += field.htmlContent;
                        } else if (field.type === 'header') {
                            previewHtml += `<h5>${field.label}</h5>`;
                        } else {
                            previewHtml += `<label>${field.label} ${requiredMark}</label>`;

                            if (field.type === 'textarea') {
                                previewHtml += `<textarea class="form-control" placeholder="${field.placeholder || ''}" ${field.required ? 'required' : ''} disabled></textarea>`;
                            } else if (field.type === 'select') {
                                previewHtml += `
                                            <select class="form-control" ${field.required ? 'required' : ''} disabled>
                                                <option value="">${field.placeholder || 'Select an option'}</option>
                                                ${field.options.map(option => `<option value="${option.value}">${option.text}</option>`).join('')}
                                            </select>
                                        `;
                            } else if (field.type === 'radio') {
                                field.options.forEach(option => {
                                    previewHtml += `
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" disabled>
                                                    <label class="form-check-label">${option.text}</label>
                                                </div>
                                            `;
                                });
                            } else if (field.type === 'checkbox') {
                                field.options.forEach(option => {
                                    previewHtml += `
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" disabled>
                                                    <label class="form-check-label">${option.text}</label>
                                                </div>
                                            `;
                                });
                            } else if (field.type === 'file') {
                                previewHtml += `<input type="file" class="form-control-file" ${field.required ? 'required' : ''} disabled>`;
                            } else {
                                previewHtml += `<input type="${field.type}" class="form-control" placeholder="${field.placeholder || ''}" ${field.required ? 'required' : ''} disabled>`;
                            }

                            if (field.helpText) {
                                previewHtml += `<small class="form-text text-muted">${field.helpText}</small>`;
                            }
                        }

                        previewHtml += `</div>`;
                    });

                    previewHtml += `
                                    </div>
                                </div>
                            `;
                });

                previewHtml += `
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-primary" disabled>Submit Form</button>
                                </div>
                            </div>
                        `;

                $('#formPreviewContainer').html(previewHtml);
            }

            // Save form button click
            $('#saveForm').click(function() {
                saveForm();
            });

            // Save form function
            function saveForm() {
                // Get form settings
                const formName = $('#formName').val();
                const formDetails = $('#formDetails').val();
                const formTheme = $('#formTheme').val();

                // Validate form name
                if (!formName.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Form name required',
                        text: 'Please enter a name for your EOI form'
                    });
                    return;
                }

                // Validate sections
                if (formData.sections.length === 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'No sections found',
                        text: 'Please add at least one section to your form'
                    });
                    return;
                }

                // Check if sections have fields
                let hasEmptySection = false;
                formData.sections.forEach(section => {
                    if (section.fields.length === 0) {
                        hasEmptySection = true;
                    }
                });

                if (hasEmptySection) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Empty section detected',
                        text: 'One or more sections do not have any fields. Do you want to continue?',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, save anyway',
                        cancelButtonText: 'No, I\'ll add fields'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            processSaveForm(formName, formDetails, formTheme);
                        }
                    });
                } else {
                    processSaveForm(formName, formDetails, formTheme);
                }
            }

            // Process save form
            function processSaveForm(formName, formDetails, formTheme) {
                // Show loading
                Swal.fire({
                    title: 'Saving...',
                    html: 'Please wait while we save your form',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Prepare data for saving
                const formType = $('#formType').val();
                const formHtml = $('#formPreviewContainer').html() || '';

                const postData = {
                    id: <?php echo $eoiId; ?>,
                    name: formName,
                    details: formDetails,
                    form_type: formType,
                    form_theme: formTheme,
                    form_data: JSON.stringify(formData),
                    form_html: formHtml
                };

                // Send AJAX request
                $.ajax({
                    url: 'ajax/EOI-Builder/eoi-update.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(postData),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Form Saved!',
                                text: response.message,
                                confirmButtonText: 'Done'
                            }).then(() => {
                                window.location.href = 'eoi-builder.php';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'An error occurred while saving the form'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'An error occurred while communicating with the server'
                        });
                    }
                });
            }
        });
    </script>
</body>

</html>