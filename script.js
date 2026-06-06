function filterReports() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("table tr");

    rows.forEach((row, index) => {
        if (index === 0) return;
        let student = row.children[0].innerText.toLowerCase();
        row.style.display = student.includes(input) ? "" : "none";
    });
}