function showInput(){
        var gpaperc = document.getElementById("gpaperc").value;
        document.getElementById("output").innerHTML=gpaperc;

        if (gpaperc>=70){
            document.write("gpa more than 70");
        }
}