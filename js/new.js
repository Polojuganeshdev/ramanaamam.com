
loginBtn = $('#login-btn')
messageBox = $('#message')
messageBox.hide()

loginBtn.click(function(){
    
    emailValue = $('#useremail').val()
    passwordValue = $('#userpassword').val()

    /*if (nameValue == '' || nameValue == null) {
        messageBox.show()
        messageBox.addClass('alert-danger')
        messageBox.html('Please Enter Valid Details')
    }else{
        // messageBox.show()
        // messageBox.addClass('alert-success')
        // messageBox.html('Successfully Registered. Please Login Now')
        $.ajax({
            url: 'php/insert-register.php',
            method: 'POST',
            data: { fullname: nameValue, phone: phoneValue, email: emailValue, userpassword: passwordValue},
            success: function(data){
                messageBox.show()
                messageBox.removeClass('alert-danger')
                messageBox.addClass('alert-success')
                messageBox.html(data)
            }
        })
    }*/
    
    messageBox = $('#message')
    $.ajax({
        url: 'php/new-insert.php',
        method: 'POST',
        data: { email: emailValue, userpassword: passwordValue},
        success: function(data){
            messageBox.show()
            messageBox.removeClass('alert-danger')
            messageBox.addClass('alert-success')
            messageBox.html(data)
        }
    })
})