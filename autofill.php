<!-- autofill_include.php -->
<button id="autofillButton">AutoFill Form</button>
<style>
#autofillButton {
    background-color: #4CAF50;
    border: none;
    border-bottom: 4px solid #367c39;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 10px 2px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    outline: none;
    border-radius: 4px;
}

#autofillButton:hover,
#autofillButton:focus {
    background-color: #3e8e41;
    border-bottom: 2px solid #2c6c31;
    top: 2px;
}
</style>
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#autofillButton').click(function(event) {
        event.preventDefault(); //prevent form submission which refreshes the page

        //helper functions
        function randomEmail() {
            var names = ["Alex", "Sam", "Jordan", "Taylor", "Morgan", "Jamie", "Casey", "George",
                "Luke", "Dan", "Gary", "Samantha", "Kate", "Rachel"
            ];
            var domains = ["example.com", "test.com", "demo.com", "sample.com"];
            return names[Math.floor(Math.random() * names.length)] + '@' + domains[Math.floor(Math
                .random() * domains.length)];
        }

        function randomDate(start, end) {
            var date = new Date(start.getTime() + Math.random() * (end.getTime() - start.getTime()));
            return date.toISOString().split('T')[0]; //Returns YYYY-MM-DD format
        }

        function shouldBeNumeric($input) {
            //Convert attributes to lowercase and check for substrings
            var id = $input.attr('id')?.toLowerCase() || "";
            var className = $input.attr('class')?.toLowerCase() || "";
            var name = $input.attr('name')?.toLowerCase() || "";

            //return whether it should be a number 
            return id.includes('id') || id.includes('number') ||
                className.includes('id') || className.includes('number') ||
                name.includes('id') || name.includes('number');
        }


        function randomInteger() {
            return '' + Math.floor(Math.random() * 10000);
        }

        var today = new Date(); //today
        var tomorrow = new Date(today.getTime() + (24 * 60 * 60 * 1000)); //tomorrow

        //Input handling
        $('input').each(function() {
            var $input = $(this);
            //if top search bar ignore
            if (!$input.hasClass('topbar-input')) {
                if ($input.attr('type') === "text" && shouldBeNumeric($input)) {
                    $input.val(randomInteger());
                } else {
                    switch ($input.attr('type')) {
                        case "text":
                            $input.val('Test String');
                            break;
                        case "email":
                            $input.val(randomEmail());
                            break;
                        case "date":
                            handleDateInput($input, today, tomorrow);
                            break;
                    }
                }
            }
        });

        //Handle date input 
        function handleDateInput($input, today, tomorrow) {
            if ($input.attr('id')?.includes('start') || $input.attr('class')?.includes('start')) {
                $input.val(today.toISOString().split('T')[0]); //Start date as todays date
            } else if ($input.attr('id')?.includes('end') || $input.attr('class')?.includes('end')) {
                $input.val(tomorrow.toISOString().split('T')[0]); //End date as tomorrows date
            } else {
                $input.val(tomorrow.toISOString().split('T')[0]); //Default to tomorrow's date
            }
        }

        //Select handling
        $('select').each(function() {
            var $select = $(this);
            var options = $select.find('option');
            var randomIndex = Math.floor(Math.random() * options.length);
            options.eq(randomIndex).prop('selected', true);
        });

        //checkbox and radio handling
        $('input[type="checkbox"], input[type="radio"]').each(function() {
            $(this).prop('checked', Math.random() < 0.5);
        });

        //txtarea handling
        $('textarea').val('Test for text area');
    });
});
</script>