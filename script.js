function validateForm() {
    let t1 = document.getElementById("team1").value;
    let t2 = document.getElementById("team2").value;
    let win = document.getElementById("winner").value;

    if (t1 === "" || t2 === "" || win === "") {
        alert("Please fill all fields");
        return false;
    }
    return true;
}