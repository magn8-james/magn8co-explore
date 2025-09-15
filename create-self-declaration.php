<?php include 'load.php';
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Build a Self Declaration</p>
    </div>
</div>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();
    ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row page-titles">
                <!--- BREADCUMBS --->
                <div class="col-md-5 align-self-center">
                    <h2 class="text-themecolor w600">Build a Self Declaration</h2>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="our-courses.php">All Courses</a></li>
                            <li class="breadcrumb-item active">Build a Course</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">

                    <form class="form-horizontal p-t-20" method="post" action="generate-self-declaration.php">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Reasons why the participant does not have any preferred or alternative evidence available.</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="NO_EVIDENCE_REASON" class="form-control" rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Document how you have attempted to collect the required evidence (please supply additional evidence where appropriate)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="EVIDENCE_COLLECTION" class="form-control" rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Explain how and why you are satisfied that the reasons provided by the participant are credible/plausible.</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="EVIDENCE_SATISFICATION" class="form-control" rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" class="btn btn-info btn-lg waves-effect waves-light">Create</button>
                            </div>
                        </div>

                        <input type="hidden" name="leadID" value="<?php echo $_GET['id'];?>">
                    </form>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h4 class="card-title section_title">Information</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<!-- Bootstrap popper Core JavaScript -->
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="dist/js/custom.min.js"></script>
<script src="dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
</body>

</html>