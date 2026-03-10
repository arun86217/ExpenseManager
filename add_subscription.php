<h3>Add Subscription / EMI</h3>

<form id="subform">

<input name="name" placeholder="Name">

<select name="type">
<option>subscription</option>
<option>emi</option>
<option>credit</option>
</select>

<input name="amount" placeholder="Amount">

<select name="frequency">
<option>monthly</option>
<option>yearly</option>
</select>

<input type="date" name="start_date">

<input name="cycles" placeholder="Total Months">

<button>Add</button>

</form>

<script>

$("#subform").submit(function(e){

e.preventDefault();

$.post("Master.php?a=add_recurring",
$(this).serialize(),
function(){
location.reload();
});

});

</script>
