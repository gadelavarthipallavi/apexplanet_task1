function showAlert(){

    alert("Welcome to Student Management System");
}



/* DARK MODE */

const darkBtn = document.getElementById("darkBtn");

darkBtn.addEventListener("click", function(){

    document.body.classList.toggle("dark");
});



/* TYPING EFFECT */

const text = "Full Stack Web Development Project";

let index = 0;

function typing(){

    if(index < text.length){

        document.getElementById("typing").innerHTML += text.charAt(index);

        index++;

        setTimeout(typing,100);
    }
}

typing();