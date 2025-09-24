var s;
var emailtester=true;
var usernametester1=true,usernametester2=true;
var passtester1=true,passtester2=true;
var counter1=0,counter2=0;
var error="";
var result;
function handlefocus(x){
    s=document.getElementById(x).style;
    document.getElementById(x).style.outline="solid 2px red";
}
function handleblur(x){
    document.getElementById(x).style=s;
}

function looks_like_email(str) { 
    emailtester=true;
    
    const email = str.value;
    
    const emailTester = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    const isValid = emailTester.test(email);
    
    if (!isValid) {
        emailtester=false;
    } else {
        emailtester=true;
    }
}
function username_func(x){
    usernametester1=true;
    usernametester2=true
    const usr=x.value;
    var length=usr.length;
    if(length<8){
        usernametester1=false;
    }
    for(let i=0; i<length; i++){
        const char=usr.charAt(i);

    if(!((char>='a' && char<='z')||(char>='A' && char<='Z') || (char>=0 && char<=9) || (char=='_'))){
        usernametester2=false;
        break; 
    }
}
}

function pass_func(x){
    passtester1=true;
    passtester2=true;
    const pass=x.value;
    counter1=0;
    counter2=0;
    //ΤΟΥΛΑΧΙΣΤΟΝ 8 ΧΑΡΑΚΤΗΡΕΣ ΑΓΓΛΙΚΟΥ ΑΛΦΑΒΗΤΟΥ ΜΕ ΤΟΥΛΑΧΙΣΤΟΝ 1 ΚΕΦΑΛΑΙΟ ΚΑΙ 1 ΑΡΙΘΜΟ !!
    if(pass.length<10){
        passtester1=false;
    }
    for(let i=0; i<pass.length; i++){
        const char=pass.charAt(i);
        if(!((char>='a'&&char<='z')||(char>='A'&&char<='Z')||!isNaN(char)||char=='@'||char=='-'||char=='_'||char=='!')){
            passtester2=false;
            break;
        }
        if(char>='A'&&char<='Z'){
            counter1++;
        }
        if(!(isNaN(char))){
            counter2++;
        }
    }

    if(counter1<1||counter2<1){
        passtester2=false;
    }
}
function validatecap_form() {
    const recaptchaResponse = grecaptcha.getResponse(); // Retrieve the reCAPTCHA response token
    if (recaptchaResponse.length === 0) {
        alert("You must verify the reCAPTCHA before submitting the form."); // Show alert if not verified
        return false; // Validation failed
    }
    return true; // Validation succeeded
}


function validate_form(){
    result=true;
    var temp=document.getElementById("username");
    username_func(temp);
    if(!usernametester1){
        error+="\nThe username must have length at least 8 characters\n";
        result=false;
    }
    if(!usernametester2){
        error+="\nThe username must contain only Latin characters, numbers and (!,-,@,_).\n";;
        result=false;
    }
    var temp2=document.getElementById("password");
    pass_func(temp2);
    if(!passtester1){
        error+="\nPlease ensure that your code length is strong enough\n";
        result=false;
    }
    if(!passtester2){
        error+="\nThe password you entered is invalid. Please make sure your password meets the security criteria.\n";
        result=false;
    }
    var temp3=document.getElementById("email");
    looks_like_email(temp3);
    if(!emailtester){
        error+="\nNot acceptable Email\n";
        result=false;
    }
    if (!validatecap_form()) {
        result = false;
    }


    if(error!=''){
        alert(error);
        error='';
    }
    return result;
}