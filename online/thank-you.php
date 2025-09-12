<?php
include '../load_api.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();
$sid = $_SESSION['sid'];
$st = $_SESSION['st'];

?>
<!DOCTYPE html>

<head>
    <html lang="en">
    <?php
    include "../templates/global/online-form-header.php";
    include "../templates/global/online-form-topbar.php"
    ?>

<body>
    <section id="eoi-hero">
        <h1>Thank you for your application</h1>

        <div class="text-center">
            <h2><strong>What happens next?</strong></h2>
            <p>Thank you for your application. A member of the <?php echo company_name(); ?> team will contact you shortly to discuss your next steps.</p>
            <p>Thank you for trusting <?php echo company_name(); ?>.</p>
            <div class="mt-4">
                <!-- You can place additional content or a button here -->
            </div>
        </div>
    </section>

    <footer>
        <?php get_eoi_footer(); ?>
    </footer>

    <script>
        AOS.init();
    </script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<style>
    /* Apply to body and html to ensure full height is utilized */
    html,
    body {
        height: 100%;
        margin: 0;
        font-family: 'Arial', sans-serif;
    }

    /* Make the section take up the full height and center the content */
    #eoi-hero {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100%;
        background-color: #f0f0f5;
        /* Light background for contrast */
        padding: 20px;
    }

    /* Style the thank you message */
    #eoi-hero h1 {
        font-size: 3rem;
        font-weight: bold;
        color: #961b1e;
        margin-bottom: 1.5rem;
    }

    /* Style the 'What happens next' text */
    #eoi-hero h2 {
        font-size: 2rem;
        color: #333;
        margin-bottom: 1rem;
    }

    #eoi-hero p {
        font-size: 1.2rem;
        line-height: 1.6;
        color: #555;
        max-width: 700px;
        text-align: center;
    }

    /* Add spacing between the text and button area */
    #eoi-hero .mt-4 {
        margin-top: 3rem;
    }

    footer {
        background-color: #951b1e;
        color: #fff;
        padding: 1rem;
        text-align: center;
    }
</style>


<footer> <?php get_eoi_footer(); ?></footer>


</html>