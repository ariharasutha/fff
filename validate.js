$(document).ready(function(){

    $("#registerForm").submit(function(e){

        e.preventDefault();

        let name = $("#name").val().trim();
        let age = $("#age").val();
        let mobile = $("#mobileno").val().trim();
        let email = $("#email").val().trim();
        let password = $("#password").val();
        let confirmPassword = $("#confirm_password").val();

        if(name === ""){
            $("#show").html("Name is required");
            return;
        }

        if(!/^[a-zA-Z ]+$/.test(name)){
            $("#show").html("Name should contain only letters");
            return;
        }

        if(age < 18){
            $("#show").html("18 years old or Above");
            return;
        }

        if(!/^[0-9]{10}$/.test(mobile)){
            $("#show").html("Please enter a valid 10-digit mobile number");
            return;
        }

        if(!/^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(email)){
            $("#show").html("Only Gmail addresses are allowed");
            return;
        }

        if(password.length < 6){
            $("#show").html("Password must be at least 6 characters");
            return;
        }

        if(!/[^A-Za-z0-9]/.test(password)){
            $("#show").html("Password must contain at least one special character");
            return;
        }

        if(password !== confirmPassword){
            $("#show").html("Passwords do not match");
            return;
        }

        $.ajax({
            url:"validate.php",
            type:"POST",
            data:{
                submit:true,
                name:name,
                age:age,
                mobileno:mobile,
                email:email,
                password:password,
                confirm_password:confirmPassword
            },
            success:function(response){

                response = response.trim();

                if(response === "success"){
                    window.location.href = "welcome.php";
                }else{
                    $("#show").html(response);
                }
            }
        });

    });

});