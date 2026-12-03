
$('#message').hide()
$('#login-form').submit(myFunction)

function myFunction(){
    event.preventDefault()

    message = $('#message');

    emailValue = $('#useremail').val();
    passwordValue = $('#userpassword').val();
    console.log('Hello')

    /*if (emailValue == '' || passwordValue == null) {
        message.show()
        message.addClass('alert-danger')
        message.html('Please Enter Valid Details')
    }else{
        // message.show()
        // message.addClass('alert-success')
        // message.html('Successfully Registered. Please Login Now')
        $.ajax({
            url: 'php/login_verify.php',
            method: 'POST',
            data: { useremail: emailValue, userpassword: passwordValue},
            success: function(data){
                message.show()
                message.removeClass('alert-danger')
                message.addClass('alert-success')
                message.html(data)
            }
        })
    }*/

    $.ajax({
        url: 'php/login_verify.php',
        method: 'POST',
        data: { emailValue: emailValue, passwordValue: passwordValue},
        success: function(data){
            message.show()
            message.removeClass('alert-danger')
            message.addClass('alert-success')
            message.html(data)
            console.log(emailValue)
        }
    })
}