<?php
// index.php
include 'load.php';
get_header_top();
?>
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<!-- CodeMirror CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/monokai.min.css" rel="stylesheet">


<body class="horizontal-nav skin-megna fixed-layout">


    <audio id="matrix-sound" preload="auto">
        <source src="sounds/the_matrix.mp3" type="audio/mpeg">
    </audio>


    <div id="matrix-overlay" style="display: none;">
        <canvas id="matrix-canvas"></canvas>
    </div>
    <div id="loading-overlay" style="display: none;">
        <div class="loading-content">
            <i class="fa fa-spinner fa-spin"></i>
            <p>Loading Louie Mode...</p>
        </div>
    </div>

    <?php get_header_end(); ?>
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <!-- Categories View -->
                <div id="categoriesContainer" class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
                                    <i class="fa fa-moon"></i>
                                </button>
                                <h4 class="card-title" style="color: black">Paperwork Categories</h4>
                                <div class="row" id="categoriesGrid">
                                    <!-- Categories will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fields View -->
                <div id="fieldsContainer" class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <button type="button" class="btn btn-secondary" id="backToCategories">
                                            <i class="fa fa-arrow-left"></i> Back
                                        </button>
                                        <h4 class="card-title d-inline-block ml-3" id="categoryTitle"></h4>
                                    </div>
                                    <div>

                                        <button type="button" class="btn btn-info" id="testQueries">
                                            <i class="fa fa-vial"></i>Test Queries
                                        </button>
                                        <button type="button" class="btn btn-info" id="addNewField">
                                            <i class="fa fa-plus"></i> Add New Field
                                        </button>

                                    </div>

                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="fieldsTable" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Field Name</th>
                                                <th>Query Function</th>
                                                <th>Field Type</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="fieldsTableBody">
                                            <!-- Fields will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Field Modal -->
    <div class="modal fade" id="fieldModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fieldModalTitle">Add New Field</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="fieldForm">
                        <input type="hidden" id="fieldId">
                        <input type="hidden" id="categoryId">
                        <div class="form-group">
                            <label>Field Name</label>
                            <input type="text" class="form-control" id="fieldName" required>
                        </div>
                        <div class="form-group">
                            <label>Field Description</label>
                            <textarea class="form-control" id="fieldDescription" rows="2" placeholder="Brief description of this field's purpose"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Query Function</label>
                            <textarea class="form-control" id="queryFunction" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Field Type</label>
                            <select class="form-control" id="fieldType" required>
                                <!-- Field types will be loaded here -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveField">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Your existing script imports -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- CodeMirror Core -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>

    <!-- Dependencies needed by PHP mode -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/clike/clike.min.js"></script>

    <!-- Finally, load the PHP mode -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/php/php.min.js"></script>


    <style>
        /* Base Variables */
        :root {
            --transition-speed: 0.3s;
            --matrix-green: #00ff00;
            --matrix-dark: #001a00;
            --matrix-glow: 0 0 10px rgba(0, 255, 0, 0.5);
            --primaryColour: #48b0f7;
            --secondaryColour: #36a3ea;
            --textColour: #333333;
            --backgroundColor: #ffffff;
            --topbarColour: #2196f3;
            --darkPrimary: #001a00;
            --darkSecondary: #003300;
            --darkTextColour: #00ff00;
            --darkBackgroundColor: #000000;
            --darkCardBackground: #001a00;
            --mutedText: rgba(0, 255, 0, 0.7);
            --hoverEffect: rgba(0, 0, 0, 0.1);
        }

        /* Base Styles */
        body {
            background-color: var(--backgroundColor);
            transition: background-color var(--transition-speed);
            color: var(--textColour);
        }

        body.dark-mode {
            background-color: var(--darkBackgroundColor);
            color: var(--darkTextColour);
        }

        /* Card Styles */
        .category-card {
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            background: var(--cardBackground);
            border: 1px solid rgba(0, 0, 0, 0.1);
            min-height: 120px;
            position: relative;
            margin-bottom: 20px;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 8px var(--hoverEffect);
        }

        .category-card .card-body {
            padding: 20px;
            color: var(--textColour);
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px var(--hoverEffect);
        }

        .category-card .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--textColour);
        }

        .category-description {
            color: var(--textColour);
            opacity: 0.8;
        }

        body.dark-mode .category-card {
            background: var(--darkCardBackground);
            border: 1px solid var(--matrix-green);
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.2);
        }

        body.dark-mode .category-card:hover {
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.4);
        }

        body.dark-mode .category-card .card-title,
        body.dark-mode .category-card .category-description {
            color: var(--matrix-green);
            text-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
        }

        /* Category Count Badge */
        .category-count {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primaryColour);
            color: #ffffff;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        body.dark-mode .category-count {
            background: var(--darkPrimary);
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.3);
        }

        /* Container Styles */
        #fieldsContainer {
            display: none;
        }

        /* Table Styles */
        .table {
            border-radius: 8px;
            overflow: hidden;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 1rem;
            background-color: var(--backgroundColor);
            color: var(--textColour);
        }

        body.dark-mode .table {
            background-color: var(--darkCardBackground);
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            box-shadow: var(--matrix-glow);
        }

        .table th {
            background-color: var(--primaryColour);
            color: #fff;
            font-weight: 600;
            padding: 1rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        body.dark-mode .table th {
            background-color: var(--darkPrimary);
            color: var(--matrix-green);
            border-bottom: 1px solid var(--matrix-green);
            text-shadow: 0 0 5px var(--matrix-green);
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        body.dark-mode .table td {
            border-color: rgba(0, 255, 0, 0.2);
            color: var(--matrix-green);
        }

        /* Pre and Code Blocks */
        body.dark-mode pre,
        body.dark-mode code {
            background-color: #001a00 !important;
            color: var(--matrix-green) !important;
            border: 1px solid rgba(0, 255, 0, 0.2);
            box-shadow: inset 0 0 10px rgba(0, 255, 0, 0.1);
            text-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
        }

        /* Button Styles */
        .btn {
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
        }

        .btn-info {
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            border: none;
            color: #fff;
        }

        .btn-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        body.dark-mode .btn-info {
            background: var(--darkPrimary);
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.2);
        }

        body.dark-mode .btn-info:hover {
            background: var(--darkSecondary);
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.4);
        }

        /* Form Controls */
        .form-control {
            border-radius: 6px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 0.75rem;
            background-color: var(--backgroundColor);
            color: var(--textColour);
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 0.2rem rgba(72, 176, 247, 0.25);
        }

        body.dark-mode .form-control {
            background-color: var(--darkCardBackground);
            color: var(--matrix-green);
            border: 1px solid var(--matrix-green);
            box-shadow: inset 0 0 5px rgba(0, 255, 0, 0.2);
        }

        body.dark-mode .form-control:focus {
            border-color: var(--matrix-green);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.3);
        }

        /* CodeMirror Styles */
        .CodeMirror {
            height: auto;
            min-height: 100px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
            padding: 1rem;
            font-family: 'Fira Code', monospace;
        }

        .editing-row .CodeMirror {
            height: 200px;
        }

        .CodeMirror-focused {
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 0.2rem rgba(72, 176, 247, 0.25);
        }

        body.dark-mode .CodeMirror {
            background-color: #001a00 !important;
            color: var(--matrix-green) !important;
            border: 1px solid var(--matrix-green);
            box-shadow: var(--matrix-glow);
        }

        body.dark-mode .CodeMirror-gutters {
            background-color: var(--darkPrimary) !important;
            border-right: 1px solid var(--matrix-green);
        }

        body.dark-mode .CodeMirror-linenumber {
            color: var(--matrix-green) !important;
        }

        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1000;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primaryColour);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed);
            cursor: pointer;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
            background: var(--secondaryColour);
        }

        body.dark-mode .theme-toggle {
            background: var(--darkPrimary);
            border: 1px solid var(--matrix-green);
            color: var(--matrix-green);
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.3);
        }

        /* Editing Row Styles */
        .editing-row {
            background-color: rgba(72, 176, 247, 0.1);
        }

        body.dark-mode .editing-row {
            background-color: rgba(0, 255, 0, 0.1);
        }

        .editing-row td {
            padding: 15px !important;
        }

        /* DataTables Dark Mode */
        body.dark-mode .dataTables_wrapper .dataTables_length,
        body.dark-mode .dataTables_wrapper .dataTables_filter,
        body.dark-mode .dataTables_wrapper .dataTables_info,
        body.dark-mode .dataTables_wrapper .dataTables_processing,
        body.dark-mode .dataTables_wrapper .dataTables_paginate {
            color: var(--matrix-green) !important;
        }

        body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--matrix-green) !important;
        }

        body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--darkPrimary) !important;
            border: 1px solid var(--matrix-green) !important;
            color: var(--matrix-green) !important;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .category-card {
                height: auto;
                min-height: 140px;
            }

            .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .table td,
            .table th {
                padding: 0.75rem;
            }
        }


        /* Matrix Animation Overlay */
        #matrix-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9998;
            background: black;
            display: none;
        }

        #matrix-canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        /* Loading Overlay */
        #loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #000;
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .loading-content {
            text-align: center;
            color: var(--matrix-green);
            text-shadow: 0 0 10px var(--matrix-green);
        }

        .loading-content i {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .loading-content p {
            font-size: 24px;
            font-family: 'Courier New', monospace;
        }

        .swal-error-container {
            max-height: 70vh;
            overflow-y: auto;
        }

        .swal-error-container .text-left {
            text-align: left;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 8px;
            background-color: #f8d7da;
        }

        .swal-error-container .text-danger {
            color: #721c24;
            font-family: monospace;
            font-size: 0.9em;
            white-space: pre-wrap;
        }
    </style>


    <script>
        let editors = []; //array to store CodeMirror instances
        let currentCategoryId = null;


        $(document).ready(function() {
            // Theme configurations
            const themes = {
                light: {
                    primaryColour: '#48b0f7',
                    secondaryColour: '#36a3ea',
                    textColour: '#333333',
                    backgroundColor: '#ffffff',
                    cardBackground: '#ffffff',
                    topbarColour: '#2196f3'
                },
                dark: {
                    primaryColour: '#1e272e',
                    secondaryColour: '#2C3A47',
                    textColour: '#ffffff',
                    backgroundColor: '#121212',
                    cardBackground: '#1e272e',
                    topbarColour: '#2C3A47'
                }
            };

            // Matrix animation setup
            function setupMatrixAnimation() {
                const canvas = document.getElementById('matrix-canvas');
                const ctx = canvas.getContext('2d');

                // Setting the width and height of the canvas
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;

                // Setting up the letters
                const letters = 'ABCDEFGHIJKLMNOPQRSTUVXYZABCDEFGHIJKLMNOPQRSTUVXYZ';
                const lettersArray = letters.split('');

                // Setting up the columns
                const fontSize = 10;
                const columns = canvas.width / fontSize;

                // Setting up the drops
                const drops = new Array(Math.floor(columns)).fill(1);

                // Setting up the draw function
                function draw() {
                    ctx.fillStyle = 'rgba(0, 0, 0, .1)';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);

                    ctx.fillStyle = '#0f0';
                    ctx.font = fontSize + 'px monospace';

                    for (let i = 0; i < drops.length; i++) {
                        const text = lettersArray[Math.floor(Math.random() * lettersArray.length)];
                        ctx.fillText(text, i * fontSize, drops[i] * fontSize);
                        drops[i]++;
                        if (drops[i] * fontSize > canvas.height && Math.random() > .95) {
                            drops[i] = 0;
                        }
                    }
                }

                return {
                    draw,
                    canvas
                };
            }

            // Update your toggleTheme function
            window.toggleTheme = function() {
                const isDark = !$('body').hasClass('dark-mode');
                if (isDark) {
                    // Get audio element
                    const matrixSound = document.getElementById('matrix-sound');

                    // Show matrix animation
                    const matrixOverlay = $('#matrix-overlay');
                    matrixOverlay.show();

                    // Play the sound
                    matrixSound.currentTime = 0; // Reset to start
                    matrixSound.play();

                    // Setup and start matrix animation
                    const matrix = setupMatrixAnimation();
                    const animation = setInterval(matrix.draw, 33);

                    // After 5 seconds, show loading screen
                    setTimeout(() => {
                        clearInterval(animation);
                        matrixOverlay.hide();
                        $('#loading-overlay').css('display', 'flex');

                        // Stop the sound
                        matrixSound.pause();

                        // After 2 seconds, apply dark theme and hide loading
                        setTimeout(() => {
                            $('#loading-overlay').hide();
                            setTheme(true);
                        }, 2000);
                    }, 5000);
                } else {
                    setTheme(false);
                }
            };

            // Function to set theme
            function setTheme(isDark) {
                if (isDark) {
                    $('body').addClass('dark-mode');
                    $('.theme-toggle i').removeClass('fa-moon').addClass('fa-sun');
                } else {
                    $('body').removeClass('dark-mode');
                    $('.theme-toggle i').removeClass('fa-sun').addClass('fa-moon');
                }

                const theme = isDark ? themes.dark : themes.light;
                Object.entries(theme).forEach(([key, value]) => {
                    document.documentElement.style.setProperty(`--${key}`, value);
                });
                localStorage.setItem('darkMode', isDark);
            }

            // Initialize theme on page load
            const isDark = localStorage.getItem('darkMode') === 'true';
            setTheme(isDark);


            $(window).on('resize', function() {
                if ($('#matrix-canvas').is(':visible')) {
                    const matrix = setupMatrixAnimation();
                }
            });
        });

        function escapeHTML(str) {
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        //load field types from server
        function loadFieldTypes() {
            $.ajax({
                url: 'ajax/PaperworkManager/get-field-types.php',
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let html = '<option value="">Select Field Type</option>';
                        response.data.forEach(type => {
                            html += `<option value="${type.ID}">${type.fieldTypeName}</option>`;
                        });
                        $('.editing-row select[name="fieldType"]').html(html);
                    }
                }
            });
        }

        //initialize on document ready
        $(document).ready(function() {
            // Hide fields on load
            $('#fieldsContainer').hide();
            $('#categoriesContainer').show();

            //load initial categories
            loadCategories();

            //event handlers
            $('#backToCategories').click(function(e) {
                e.preventDefault();
                showCategoriesView();
            });

            $('#addNewField').click(function() {
                addNewRow();
            });

            //event handlers for dynamic elements
            $(document).on('click', '.save-row', handleSaveRow);
            $(document).on('click', '.cancel-row', handleCancelRow);
        });

        function addNewRow() {
            //generate a unique temporary ID for the new row
            const tempId = 'new-' + Date.now();

            const newRow = `
        <tr class="editing-row" data-temp-id="${tempId}" data-is-new="true">
            <td>
                <input type="text" class="form-control" name="fieldName" required>
                <textarea class="form-control mt-2" name="fieldDescription" rows="2" placeholder="Brief description of this field's purpose"></textarea>
            </td>
            <td><textarea class="form-control queryFunction" name="queryFunction" required>&lt;?php\n\n?&gt;</textarea></td>
            <td>
                <select class="form-control" name="fieldType" required>
                    <option value="">Select Field Type</option>
                </select>
            </td>
            <td>
                <button class="btn btn-success btn-sm mr-2 save-row">
                    <i class="fa fa-save"></i> Save
                </button>
                <button class="btn btn-danger btn-sm cancel-row">
                    <i class="fa fa-times"></i> Cancel
                </button>
            </td>
        </tr>
         `;

            $('#fieldsTableBody').prepend(newRow);

            // Initialize CodeMirror for the new row
            const textarea = $(`#fieldsTableBody tr[data-temp-id="${tempId}"] textarea.queryFunction`)[0];
            const editor = CodeMirror.fromTextArea(textarea, {
                mode: 'php',
                theme: 'monokai',
                lineNumbers: true,
                indentUnit: 4,
                autoCloseBrackets: true,
                extraKeys: {
                    "Ctrl-Space": "autocomplete"
                }
            });

            // Store the editor instance in the dictionary
            editors[tempId] = editor;

            // Optionally, load field types, etc.
            loadFieldTypes();
        }

        // -- SAVE ROW --
        // Handle save row function
        function handleSaveRow() {
            const row = $(this).closest('tr');
            const fieldId = row.data('field-id') || row.data('temp-id');
            const editor = editors[fieldId];

            if (!editor) {
                console.error('No editor found for this row:', fieldId);
                return;
            }

            // Gather form data from the row
            const fieldName = row.find('input[name="fieldName"]').val();
            const fieldDescription = row.find('textarea[name="fieldDescription"]').val() || '';
            const queryFunction = editor.getValue();
            const fieldTypeID = row.find('select[name="fieldType"]').val();
            const isNew = row.data('is-new') === true;

            console.log('Saving field with data:', {
                fieldName,
                fieldDescription,
                fieldTypeID,
                categoryID: currentCategoryId,
                isNew,
                fieldId
            });

            if (!fieldName || !queryFunction || !fieldTypeID || !currentCategoryId) {
                Swal.fire('Error', 'All fields are required', 'error');
                return;
            }

            // Show loading state
            const saveButton = row.find('.save-row');
            const originalText = saveButton.html();
            saveButton.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: 'ajax/PaperworkManager/save-field.php',
                type: 'POST',
                data: {
                    id: isNew ? null : fieldId,
                    fieldName: fieldName,
                    fieldDescription: fieldDescription,
                    queryFunction: queryFunction,
                    fieldTypeID: fieldTypeID,
                    categoryID: currentCategoryId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Save response:', response);
                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Field saved successfully',
                            icon: 'success'
                        });
                        loadFields(currentCategoryId);
                    } else {
                        Swal.fire('Error', response.message || 'Failed to save field', 'error');
                        saveButton.prop('disabled', false).html(originalText);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Save error:', {
                        xhr,
                        status,
                        error
                    });
                    console.error('Response text:', xhr.responseText);
                    Swal.fire('Error', 'Failed to save field: ' + error, 'error');
                    saveButton.prop('disabled', false).html(originalText);
                }
            });
        }

        // -- CANCEL ROW --
        function handleCancelRow() {
            const row = $(this).closest('tr');
            const fieldId = row.data('field-id') || row.data('temp-id');

            // Remove the CodeMirror instance from our dictionary
            delete editors[fieldId];

            // If it’s an existing row, revert it by reloading everything
            if (row.data('field-id')) {
                loadFields(currentCategoryId);
            }
            // If it’s a brand new row, just remove the row from the DOM
            else if (row.data('is-new')) {
                row.remove();
            }
        }

        // Load categories
        function loadCategories() {
            $.ajax({
                url: 'ajax/PaperworkManager/get-categories.php',
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(category => {
                                html += `
                            <div class="col-md-4 mb-4">
                                <div class="card category-card" onclick="loadFields(${category.ID}, '${category.categoryName}')">
                                    <div class="card-body">
                                        <h5 class="card-title">${category.categoryName}</h5>
                                        <p class="category-description">Manage fields for ${category.categoryName}</p>
                                        <span class="category-count">
                                            <i class="fa fa-layer-group mr-1"></i>
                                            ${category.fieldCount || 0} fields
                                        </span>
                                    </div>
                                </div>
                            </div>
                        `;
                            });
                        } else {
                            html = `
                        <div class="col-12">
                            <div class="alert alert-info" style="background-color: var(--primaryColour); color: var(--textColour); border: none;">
                                No categories found.
                            </div>
                        </div>`;
                        }
                        $('#categoriesGrid').html(html);
                    }
                }
            });
        }

        // Load fields for a category
        function loadFields(categoryId, categoryName) {
            console.log(`Loading fields for category:`, categoryId);
            currentCategoryId = categoryId;
            $('#categoryTitle').text(categoryName);

            $('#categoriesContainer').fadeOut(300, function() {
                $('#fieldsContainer').fadeIn(300);
            });

            //clear existing table data before loading new fields
            if ($.fn.DataTable.isDataTable('#fieldsTable')) {
                $('#fieldsTable').DataTable().destroy();
                $('#fieldsTableBody').empty();
            }

            $.ajax({
                url: `ajax/PaperworkManager/fetch-all-fields.php?categoryId=${categoryId}`,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {

                        let html = '';
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(field => {
                                // Create a description display that shows if description exists
                                const descriptionDisplay = field.fieldDescription ?
                                    `<small class="text-muted d-block mt-1"><i class="fa fa-info-circle"></i> ${field.fieldDescription}</small>` : '';

                                html += `
                        <tr data-field-id="${field.ID}" 
                          data-query-func="${encodeURIComponent(field.queryFunction)}"
                          data-description="${encodeURIComponent(field.fieldDescription || '')}">
                        <td>
                            ${field.fieldName}
                            ${descriptionDisplay}
                        </td>
                        <td>
                          <pre class="m-0">
                            <code>${escapeHTML(field.queryFunction)}</code>
                          </pre>
                        </td>
                        <td>${field.fieldTypeName}</td>
                        <td>
                            <button class="btn btn-info btn-sm mr-2" onclick="editField(${field.ID})" data-field-type-id="${field.fieldTypeID}">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(${field.ID})">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                `;
                            });
                        } else {
                            html = '<tr><td colspan="4" class="text-center">No fields found for this category</td></tr>';
                        }
                        $('#fieldsTableBody').html(html);

                        if ($.fn.DataTable.isDataTable('#fieldsTable')) {
                            $('#fieldsTable').DataTable().destroy();
                        }
                        $('#fieldsTable').DataTable({
                            responsive: true,
                            pageLength: 25
                        });
                    }
                }
            });
        }

        // View management
        function showCategoriesView() {
            const editors = {};
            $('#fieldsContainer').fadeOut(300, function() {
                $('#categoriesContainer').fadeIn(300, function() {
                    //load the categories after animation
                    loadCategories();
                });
                currentCategoryId = null;
            });
        }

        function editField(fieldId) {
            const row = $(`tr[data-field-id="${fieldId}"]`);
            const fieldName = row.find('td:eq(0)').text().trim();
            const fieldDescription = row.attr('data-description') || '';
            const queryFunction = decodeURIComponent(row.attr('data-query-func'));

            // Create editing row HTML
            const editingRow = `
    <tr class="editing-row" data-field-id="${fieldId}">
        <td>
            <input type="text" class="form-control" name="fieldName" value="${fieldName}" required>
            <textarea class="form-control mt-2" name="fieldDescription" rows="2" placeholder="Brief description of this field's purpose">${fieldDescription}</textarea>
        </td>
        <td><textarea class="form-control queryFunction" name="queryFunction" required>${queryFunction}</textarea></td>
        <td>
            <select class="form-control" name="fieldType" required>
                <option value="">Select Field Type</option>
            </select>
        </td>
        <td>
            <button class="btn btn-success btn-sm mr-2 save-row">
                <i class="fa fa-save"></i> Save
            </button>
            <button class="btn btn-danger btn-sm cancel-row">
                <i class="fa fa-times"></i> Cancel
            </button>
        </td>
    </tr>
`;

            row.replaceWith(editingRow);

            // Initialize CodeMirror
            const textarea = $(`tr[data-field-id="${fieldId}"] textarea.queryFunction`)[0];
            const editor = CodeMirror.fromTextArea(textarea, {
                mode: 'php',
                theme: 'monokai',
                lineNumbers: true,
                indentUnit: 4,
                autoCloseBrackets: true,
                extraKeys: {
                    "Ctrl-Space": "autocomplete"
                }
            });

            editors[fieldId] = editor;

            //load field types and set the current value
            $.ajax({
                url: 'ajax/PaperworkManager/get-field-types.php',
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        let html = '<option value="">Select Field Type</option>';
                        response.data.forEach(type => {
                            html += `<option value="${type.ID}">${type.fieldTypeName}</option>`;
                        });

                        const fieldTypeSelect = $(`tr[data-field-id="${fieldId}"] select[name="fieldType"]`);
                        fieldTypeSelect.html(html);

                        // Now fetch the current field's data to set the correct field type
                        $.ajax({
                            url: `ajax/PaperworkManager/fetch-all-fields.php?fieldId=${fieldId}`,
                            type: 'GET',
                            success: function(fieldResponse) {
                                if (fieldResponse.success && fieldResponse.data && fieldResponse.data.length > 0) {
                                    const field = fieldResponse.data[0];
                                    fieldTypeSelect.val(field.fieldTypeID);
                                }
                            }
                        });
                    }
                }
            });
        }

        // Delete field
        function confirmDelete(fieldId) {
            console.log(fieldId);
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                console.log(result);
                if (result.value == true) {
                    console.log("hello");
                    deleteField(fieldId);
                }
            });
        }

        // Delete field function
        function deleteField(fieldId) {
            // Show loading state
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Log the request
            console.log('Attempting to delete field:', fieldId);

            $.ajax({
                url: 'ajax/PaperworkManager/delete-field.php',
                type: 'POST',
                data: {
                    id: fieldId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Raw delete response:', response);
                    if (response.success) {
                        // Close loading state and show success message
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Field has been deleted.',
                            icon: 'success'
                        }).then(() => {
                            // After the success message is closed, reload the fields
                            loadFields(currentCategoryId, $('#categoryTitle').text());
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to delete field', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Delete error:', {
                        xhr,
                        status,
                        error
                    });
                    Swal.fire('Error', 'Failed to delete field: ' + error, 'error');
                },
                complete: function() {
                    // Force a refresh of the DataTable
                    if ($.fn.DataTable.isDataTable('#fieldsTable')) {
                        $('#fieldsTable').DataTable().destroy();
                        loadFields(currentCategoryId, $('#categoryTitle').text());
                    }
                }
            });
        }


        // Test Queries Function
        $('#testQueries').click(function() {
            Swal.fire({
                title: 'Enter Lead ID',
                input: 'number',
                inputLabel: 'Please enter the Lead ID to test queries against',
                inputPlaceholder: 'Enter Lead ID',
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value || value <= 0) {
                        return 'Please enter a valid Lead ID'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    Swal.fire({
                        title: 'Processing...',
                        html: 'Testing queries and generating results...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    // Make AJAX call to test queries
                    $.ajax({
                        url: 'ajax/PaperworkManager/test-queries.php',
                        type: 'POST',
                        data: {
                            leadID: result.value,
                            categoryId: currentCategoryId
                        },
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function(response) {
                            const categoryName = $('#categoryTitle').text();
                            const blob = new Blob([response], {
                                type: 'text/plain'
                            });
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = `${categoryName}_simulation_${result.value}.txt`;
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            document.body.removeChild(a);

                            Swal.fire({
                                title: 'Success!',
                                text: 'Results have been downloaded',
                                icon: 'success'
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', {
                                xhr,
                                status,
                                error
                            });

                            // Create a text blob with the error information
                            let errorContent = 'QUERY TEST RESULTS\n';
                            errorContent += '===========================================\n\n';
                            errorContent += `Date: ${new Date().toLocaleString()}\n`;
                            errorContent += `Category: ${$('#categoryTitle').text()}\n`;
                            errorContent += '===========================================\n\n';

                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.errors) {
                                    errorContent += 'ERRORS DETECTED:\n';
                                    errorContent += '-------------------------------------------\n';
                                    response.errors.forEach(err => {
                                        errorContent += `❌ Field: ${err.field}\n`;
                                        errorContent += `   Error Type: ${err.type}\n`;
                                        errorContent += `   Details: ${err.error}\n\n`;
                                    });
                                } else {
                                    errorContent += `Error: ${response.message || 'Unknown error occurred'}\n`;
                                }
                            } catch (e) {
                                errorContent += 'Error Details:\n';
                                errorContent += '-------------------------------------------\n';
                                errorContent += `${xhr.responseText || error}\n`;
                            }

                            // Create and trigger download of error report
                            const blob = new Blob([errorContent], {
                                type: 'text/plain'
                            });
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = `${$('#categoryTitle').text()}_simulation_error_report.txt`;
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            document.body.removeChild(a);

                            // Show error alert
                            Swal.fire({
                                title: 'Errors Detected',
                                text: 'The test completed with errors. Please check the downloaded report for details.',
                                icon: 'warning'
                            });
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>