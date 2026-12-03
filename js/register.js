
registerBtn = $('#register-btn')
messageBox = $('#message')
messageBox.hide()

registerBtn.click(function(){
    
    firstnameValue = $('#firstname').val()
    secondnameValue = $('#secondname').val()
    phoneValue = $('#userphone').val()
    emailValue = $('#useremail').val()
    passwordValue = $('#userpassword').val()

    if (firstnameValue == '' || firstnameValue == null) {
        messageBox.show()
        messageBox.addClass('alert-danger')
        messageBox.html('Please Enter Valid Details')
    }else{
        // messageBox.show()
        // messageBox.addClass('alert-success')
        // messageBox.html('Successfully Registered. Please Login Now')
        $.ajax({
            url: 'connections/register-verify.php',
            method: 'POST',
            data: { firstname: firstnameValue, secondname: secondnameValue, phone: phoneValue, email: emailValue, userpassword: passwordValue},
            success: function(data){
                messageBox.show()
                // messageBox.removeClass('alert-danger')
                // messageBox.addClass('alert-success')
                messageBox.html(data)
            }
        })
    }
})