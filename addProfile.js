function validateForm()
{
    const mobno=document.getElementById("mobno").value;
    const age=document.getElementById("age").value;
    const gender=document.getElementById("gender").value;
    const religion=document.getElementById("religion").value;
    const caste=document.getElementById("caste").value;
    const trade=document.getElementById("trade").value;
    const year=document.getElementById("year").value;

    if(mobno.length!=10)
    {
        alert("mobile no should be 10 digits");
        return false;
    }
    alert("submitted sucessfully");
    return true;
    
    
}