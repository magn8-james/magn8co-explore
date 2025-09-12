let id = $(this).val();
let name = $(this).parent().parent().children().first().children().first().text();
let date = $("#template").find("#templateDate").val();

let existingIDs = $(`input[name="learnerIDs[]"]`).map(function() 
{
    return $(this).val();
}).get();

$("#noLearners").next().addClass("hidden");
$("#noLearners").addClass("hidden");
$("#someLearners").next().removeClass("hidden");
$("#someLearners").removeClass("hidden");

if (existingIDs.includes(id))
{
    return true;
}

let cohorts = $("<select name='cohorts[]' class='form-control' required></select>");
cohorts.append($("<option value=''>--- Cohort ---</option>"));
$(".templateCohorts").each(function() 
{
    let value = $(this).val();
    let text = $(this).text();
    
    cohorts.append($("<option></option>").val(value).text(text));
});

let tutors = $("<select name='tutors[]' class='form-control' required></select>");
tutors.append($("<option value=''>--- Skills Coach ---</option>"));
$(".templateTutors").each(function() 
{
    let value = $(this).val();
    let text = $(this).text();
    
    tutors.append($("<option></option>").val(value).text(text));
});

let row = $(`
    <div class="row py-2">
        <div class="col-3 d-flex align-items-center">
            <strong>${name}</strong>
            <input type="hidden" name="learnerIDs[]" class="hidden" value="${id}">
        </div>
        <div class="col-3">
            <input type="date" name="startDates[]" class="form-control mt-2" value="${date}" required>
        </div>
        <div class="col-3">
            <input type="date" name="endDates[]" class="form-control mt-2" required>
        </div>
        <div class="col-3">
            <input type="number" name="otjHours[]" min="0" max="10000" step="1" class="form-control" placeholder="OTJ Hours" required>
            <button type="button" class="btn btn-block btn-danger cancelLearner mt-2">Cancel</button>
        </div>
    </div>
    <hr class="my-0">
`);

row.find(".col-3").eq(1).prepend(cohorts);
row.find(".col-3").eq(2).prepend(tutors);

$("#enrollingLearners").append(row);