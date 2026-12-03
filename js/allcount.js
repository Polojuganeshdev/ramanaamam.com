

function allCount(){
    $.ajax({
        url: 'connections/index-rama.php',
        method: 'GET',
        success: function(data){
            $("#allCount").html(data);
        }
        
    })
}

ramaBtn = document.getElementById("rama-btn");

ramaBtn.addEventListener("click", allCount)

allCount();

setInterval(allCount, 10000);
// console.log("Hello")