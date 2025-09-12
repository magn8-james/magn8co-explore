<div class="row mt-4">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">
                    <strong><?php echo $oc['companyName']; ?></strong>
                    <a href="edit-other-contact.php?ocid=<?php echo $ocid; ?>" class="float-right text-white">
                        <i class="fas fa-pencil-alt"></i>
                    </a>
                </h4>

                <p class="mt-3">
                    <i class="fas fa-phone mr-3"></i> +<?php echo $oc['companyTel']; ?><br>
                    <i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $oc['companyEmail']; ?>"><?php echo $oc['companyEmail']; ?></a><br>
                    <i class="fas fa-globe mr-3"></i> <?php echo $oc['website']; ?>
                </p>
                <p class="mt-3">
                    <?php
                    $location = $scdb->get_row("SELECT location FROM locations WHERE ID = " . $oc['location'] . ";")->location;
                    ?>
                    <i class="fas fa-map mr-3"></i> <?php echo $location; ?>
                </p>
                <p class="mt-3">
                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                    <?php
                    if ($oc['address2'] != '') {
                        $add2 = ',<br>' . $oc['address2'];
                    } else {
                        $add2 = '';
                    }
                    if ($oc['address3'] != '') {
                        $add3 = ',<br>' . $oc['address3'];
                    } else {
                        $add3 = '';
                    }
                    if ($oc['postcode'] != '') {
                        $postcode = ',<br>' . $oc['postcode'];
                    } else {
                        $postcode = '';
                    }
                    echo $oc['address1'] . $add2 . $add3 . $postcode; ?>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact</h4>
                <?php

                $contacts = $scdb->get_results("SELECT * FROM other_contacts_contacts WHERE contactCompany = " . $ocid . " ORDER BY contactName ASC");
                foreach ($contacts as $contact) {
                ?>
                    <h4 class="mt-3"><strong><?php echo $contact->contactName . " - " . $contact->contactRole; ?></strong></h4>

                    <p class="mt-3">
                        <i class="fas fa-phone mr-3"></i> <?php echo $contact->contactTel; ?> <br>
                        <i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $contact->contactEmail; ?>"><?php echo $contact->contactEmail; ?></a>
                    </p>
                <?php } ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-user mr-3"></i> Internal Owner</h4>
                <?php $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $oc['intID'] . "'", ARRAY_A)[0]; ?>
                <h4 class="mt-3"><strong><?php echo $user['firstName'] . " " . $user['lastName']; ?></strong></h4>
            </div>
        </div>

    </div>

</div>