

// $(document).ready(function(){
//     viewContacts();
// })


$("#failed-message").hide();
//$("#success-message").hide();
$("#message").hide();

$("#save-btn").click(function(){
    nameValue = $('#contactname').val()
    phoneValue = $('#contactphone').val()
    emailValue = $('#contactemail').val()

    if(nameValue == "" || phoneValue == "" || emailValue == ""){
        $("#failed-message").show();
        $("#message").hide();
    }else{
        $.ajax({
            url: 'php/contact_insert.php',
            method: 'POST',
            data: { contactname: nameValue , contactphone: phoneValue, contactemail: emailValue },
            success: function(data){
                $("#message").show();
                $("#failed-message").hide();
                $("#message").html(data)
                $('#contactname').val('')
                $('#contactphone').val('')
                $('#contactemail').val('')
            }
        })
    }
})

/*$('#save-btn').click(
    function viewContacts(){
        $.ajax({
            url: 'php/view.php',
            method: 'post',
            success: function(data){
                // data = $.getJSON(data);
                // if(data.status == 'success'){
                //     console.log(data)
                //     $('dataDiv').html('Hello')
                // }
                $('#dataDiv').html(data)
            }
        })
    }
)*/