
function totalCount(){
    $.ajax({
        url: 'connections/index-rama.php',
        method: 'GET',
        success: function(data){
            $("#totalRama").html(data);
        }
        
    })
}

$("#rama-btn").click(
    function(){
        $.ajax({
            url: 'connections/insert-rama.php',
            method: 'POST',
            success: function(data){
                $("#error").html(data);
            }
        })
        totalCount()
    }
)

totalCount();

setInterval(totalCount, 10000);
console.log("Hello")